<?php

namespace App\Actions\Library;

use App\Models\LibraryItem;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Process;
use Illuminate\Support\Facades\Storage;

class ListMediaTracks
{
    public function execute(LibraryItem $item, string $relativePath): array
    {
        $disk = Storage::disk($item->disk_id);

        if (! $disk->exists($relativePath)) {
            return ['audio' => [], 'subtitles' => []];
        }

        $fullPath = $this->resolvedPath($disk->path($relativePath), $disk->path(''));

        if ($fullPath === null) {
            return ['audio' => [], 'subtitles' => []];
        }

        $result = Process::run([
            'ffprobe', '-v', 'quiet', '-print_format', 'json', '-show_streams', $fullPath,
        ]);

        if (! $result->successful() || empty(trim($result->output()))) {
            Log::warning('ffprobe failed for path: ' . $fullPath, ['error' => $result->errorOutput()]);

            return ['audio' => [], 'subtitles' => []];
        }

        $data = json_decode($result->output(), true);
        $streams = $data['streams'] ?? [];

        $audio = [];
        $subtitles = [];
        $audioIndex = 0;
        $subtitleIndex = 0;

        foreach ($streams as $stream) {
            $type = $stream['codec_type'] ?? '';
            $language = $stream['tags']['language'] ?? null;
            $title = $stream['tags']['title'] ?? null;
            $codec = strtoupper($stream['codec_name'] ?? 'unknown');

            if ($type === 'audio') {
                $audio[] = [
                    'index'    => $audioIndex++,
                    'codec'    => $codec,
                    'language' => $language,
                    'title'    => $title,
                ];
            } elseif ($type === 'subtitle') {
                $subtitles[] = [
                    'index'    => $subtitleIndex++,
                    'codec'    => strtolower($stream['codec_name'] ?? ''),
                    'language' => $language,
                    'title'    => $title,
                ];
            }
        }

        return ['audio' => $audio, 'subtitles' => $subtitles];
    }

    private function resolvedPath(string $fullPath, string $diskRoot): ?string
    {
        $realPath = realpath($fullPath);
        $realRoot = realpath($diskRoot);

        if (! $realPath || ! $realRoot || ! str_starts_with($realPath, $realRoot)) {
            return null;
        }

        return $realPath;
    }
}
