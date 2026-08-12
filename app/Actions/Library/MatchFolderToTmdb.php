<?php

namespace App\Actions\Library;

use App\Http\Integrations\Tmdb\Requests\Search\SearchTvByTitleRequest;
use App\Http\Integrations\Tmdb\Requests\Series\GetSeriesDetailsRequest;
use App\Http\Integrations\Tmdb\TmdbConnector;

class MatchFolderToTmdb
{
    // Minimum lead the top candidate must hold over the runner-up. Below this gap the
    // ranking is a coin flip (see Danmachi vs. an unrelated dungeon-isekai anime, where a
    // 0.2pt lead let the wrong show win) so we refuse to auto-bind and leave it for manual review.
    private const MINIMUM_SCORE_GAP = 8.0;

    // The gap check only applies when text similarity is already weak. Two candidates that
    // both match the query title near-perfectly (e.g. a main series and its own rerelease,
    // both literally named "Mob Psycho 100") are legitimately close in score, and popularity
    // is a reliable enough tie-breaker there — it's low-similarity ties (Danmachi) that lie.
    private const MINIMUM_TEXT_CONFIDENCE = 50.0;

    public function __construct(private readonly TmdbConnector $tmdb) {}

    public function execute(string $folderName): array
    {
        $year = $this->extractYear($folderName);
        $query = $this->normalizeTitle($folderName);

        $results = $this->tmdb
            ->send(new SearchTvByTitleRequest($query))
            ->json('results', []);

        if (empty($results)) {
            return $this->emptyMatch();
        }

        $best = null;
        $bestScore = -1;
        $secondBestScore = -1;
        $bestRawPercent = 0;

        foreach ($results as $index => $result) {
            $queryLower = mb_strtolower($query);
            $name = mb_strtolower($result['name'] ?? '');
            $originalName = mb_strtolower($result['original_name'] ?? '');

            similar_text($queryLower, $name, $namePercent);
            similar_text($queryLower, $originalName, $origPercent);

            // similar_text() is a contiguous-character LCS — it has no notion of word
            // boundaries, so a short alias ("Danmachi") can score higher against an unrelated
            // long title purely by incidental character runs. Word overlap catches the far
            // more common case where the folder name is a literal subset of the real title's
            // words (e.g. "One Piece" vs. "One Piece: The Movie").
            $wordOverlapPercent = max(
                $this->wordOverlapPercent($queryLower, $name),
                $this->wordOverlapPercent($queryLower, $originalName),
            );

            $rawPercent = max($namePercent, $origPercent, $wordOverlapPercent);
            $matchedTitle = $namePercent >= $origPercent ? $name : $originalName;

            // Penalize titles much longer than the query — avoids spinoffs/sequels with the
            // same keywords but a longer full title winning over the main series.
            $queryLen = mb_strlen($queryLower);
            $titleLen = mb_strlen($matchedTitle);
            $lengthRatio = $titleLen > 0 ? min($queryLen, $titleLen) / max($queryLen, $titleLen) : 0;

            // TMDB's own relevance rank — meaningful tie-breaker, max ~15 pts.
            $rankBonus = max(0, 10 - $index) * 1.5;

            // Popularity is the strongest signal for distinguishing main series from spinoffs.
            // log10 scale keeps it from overwhelming a perfect title match.
            // Typical values: main series > 100 → +10–15 pts; obscure spinoffs < 10 → +5 pts.
            $popularity = (float) ($result['popularity'] ?? 0);
            $popularityBonus = log10(max(1.0, $popularity)) * 5;

            // If the folder encodes a release year and it matches the TMDB air date, strong bonus.
            $yearBonus = 0;
            if ($year !== null && isset($result['first_air_date'])) {
                $airYear = (int) substr($result['first_air_date'], 0, 4);
                if ($airYear === $year) {
                    $yearBonus = 20;
                }
            }

            // Penalize spinoffs and subseries heavily — they have keyword indicators
            $spinoffPenalty = 0;
            $spinoffKeywords = ['side:', 'gaiden', 'spinoff', 'spin-off', 'extra', 'another', 'alternative', 'ova'];
            foreach ($spinoffKeywords as $keyword) {
                if (str_contains($matchedTitle, $keyword)) {
                    $spinoffPenalty = -30;  // Heavy penalty to prefer main series
                    break;
                }
            }

            $score = ($rawPercent * $lengthRatio) + $rankBonus + $popularityBonus + $yearBonus + $spinoffPenalty;

            if ($score > $bestScore) {
                $secondBestScore = $bestScore;
                $bestScore = $score;
                $best = $result;
                $bestRawPercent = $rawPercent;
            } elseif ($score > $secondBestScore) {
                $secondBestScore = $score;
            }
        }

        $isAmbiguous = count($results) > 1
            && $bestRawPercent < self::MINIMUM_TEXT_CONFIDENCE
            && ($bestScore - $secondBestScore) < self::MINIMUM_SCORE_GAP;

        if ($isAmbiguous) {
            return $this->emptyMatch();
        }

        $detail = $this->tmdb
            ->send(new GetSeriesDetailsRequest($best['id']))
            ->json();

        return [
            'tmdb_id'       => $best['id'],
            'title'         => $detail['name'] ?? $best['name'] ?? null,
            'poster_path'   => $detail['poster_path'] ?? $best['poster_path'] ?? null,
            'backdrop_path' => $detail['backdrop_path'] ?? $best['backdrop_path'] ?? null,
            'overview'      => $detail['overview'] ?? $best['overview'] ?? null,
            'vote_average'  => isset($detail['vote_average']) ? (float) $detail['vote_average'] : null,
            'genre_names'   => collect($detail['genres'] ?? [])->pluck('name')->all(),
            'confidence'    => (int) round($bestRawPercent),
        ];
    }

    private function emptyMatch(): array
    {
        return [
            'tmdb_id'       => null,
            'title'         => null,
            'poster_path'   => null,
            'backdrop_path' => null,
            'overview'      => null,
            'vote_average'  => null,
            'genre_names'   => [],
            'confidence'    => 0,
        ];
    }

    private function wordOverlapPercent(string $query, string $title): float
    {
        $queryWords = array_values(array_filter(preg_split('/[^\p{L}\p{N}]+/u', $query)));
        $titleWords = array_flip(array_filter(preg_split('/[^\p{L}\p{N}]+/u', $title)));

        if (empty($queryWords) || empty($titleWords)) {
            return 0.0;
        }

        $matchedWords = count(array_filter($queryWords, fn (string $word) => isset($titleWords[$word])));

        return ($matchedWords / count($queryWords)) * 100;
    }

    private function normalizeTitle(string $folderName): string
    {
        return trim(preg_replace('/\s*\(\d{4}\)$|\s+\d{4}$/', '', $folderName));
    }

    private function extractYear(string $folderName): ?int
    {
        if (preg_match('/\((\d{4})\)$|(?<!\d)(\d{4})(?!\d)\s*$/', trim($folderName), $matches)) {
            return (int) ($matches[1] ?: $matches[2]);
        }

        return null;
    }
}
