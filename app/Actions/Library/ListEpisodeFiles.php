<?php

namespace App\Actions\Library;

use App\DataObjects\Library\EpisodeFileData;
use App\Models\LibraryItem;
use Illuminate\Support\Facades\Storage;

class ListEpisodeFiles
{
    private const VIDEO_EXTENSIONS = ['mkv', 'mp4', 'avi', 'm4v'];

    public function execute(LibraryItem $item): array
    {
        $disk = Storage::disk($item->disk_id);

        $files = $this->collectVideoFiles($disk, $item->folder_path);

        usort($files, fn ($a, $b) => $this->naturalCompare($a->episode ?? 0, $b->episode ?? 0, $a->season ?? 0, $b->season ?? 0));

        return $files;
    }

    private function collectVideoFiles($disk, string $basePath): array
    {
        $results = [];

        try {
            $allFiles = $disk->allFiles($basePath);
        } catch (\Throwable) {
            return [];
        }

        foreach ($allFiles as $filePath) {
            $ext = strtolower(pathinfo($filePath, PATHINFO_EXTENSION));

            if (! in_array($ext, self::VIDEO_EXTENSIONS, true)) {
                continue;
            }

            $filename = basename($filePath);
            $subFolder = dirname($filePath);
            $season = $this->inferSeason($subFolder, $basePath);
            $episode = $this->extractEpisodeNumber($filename);

            try {
                $size = $disk->size($filePath);
            } catch (\Throwable) {
                $size = 0;
            }

            $results[] = new EpisodeFileData(
                filename: $filename,
                path: $filePath,
                label: $this->buildLabel($season, $episode, $filename),
                season: $season,
                episode: $episode,
                size: $size,
                extension: $ext,
            );
        }

        return $results;
    }

    private function inferSeason(string $subFolder, string $basePath): ?int
    {
        if ($subFolder === $basePath || $subFolder === '.') {
            return null;
        }

        $folderName = basename($subFolder);

        // "Season 2", "Season2"
        if (preg_match('/\bSeason\s*(\d+)\b/i', $folderName, $matches)) {
            return (int) $matches[1];
        }

        // "S2" or "Title S2" — word boundary on both sides to avoid matching "Solo", "Sword", etc.
        if (preg_match('/\bS(\d{1,2})\b/', $folderName, $matches)) {
            return (int) $matches[1];
        }

        return null;
    }

    private function extractEpisodeNumber(string $filename): ?int
    {
        // Matches: "01.mkv", "E01", "- 01 -", "[01]"
        if (preg_match('/(?:^|[Ee\s\[\-_])(\d{1,4})(?:\s|\.|\]|-|$)/', pathinfo($filename, PATHINFO_FILENAME), $matches)) {
            return (int) $matches[1];
        }

        return null;
    }

    private function buildLabel(?int $season, ?int $episode, string $filename): string
    {
        if ($season !== null && $episode !== null) {
            return sprintf('S%02dE%02d', $season, $episode);
        }

        if ($episode !== null) {
            return sprintf('EP %d', $episode);
        }

        return pathinfo($filename, PATHINFO_FILENAME);
    }

    private function naturalCompare(int $epA, int $epB, int $sA, int $sB): int
    {
        if ($sA !== $sB) {
            return $sA <=> $sB;
        }

        return $epA <=> $epB;
    }
}
