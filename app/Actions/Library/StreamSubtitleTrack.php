<?php

namespace App\Actions\Library;

use App\Models\LibraryItem;
use Illuminate\Http\Response;
use Illuminate\Support\Facades\Storage;
use Symfony\Component\HttpFoundation\StreamedResponse;

class StreamSubtitleTrack
{
    public function execute(LibraryItem $item, string $relativePath, int $subtitleIndex): StreamedResponse|Response
    {
        $disk = Storage::disk($item->disk_id);

        if (! $disk->exists($relativePath)) {
            return response('Not found.', 404);
        }

        $fullPath = $this->resolvedPath($disk->path($relativePath), $disk->path(''));

        if ($fullPath === null) {
            return response('Access denied.', 403);
        }

        $realPath = $fullPath;
        $index = $subtitleIndex;

        return response()->stream(function () use ($realPath, $index) {
            $descriptors = [
                1 => ['pipe', 'w'],
                2 => ['pipe', 'w'],
            ];

            $process = proc_open(
                ['ffmpeg', '-i', $realPath, '-map', "0:s:{$index}", '-f', 'webvtt', 'pipe:1'],
                $descriptors,
                $pipes,
            );

            if (! is_resource($process)) {
                echo "WEBVTT\n\n";

                return;
            }

            fclose($pipes[2]);

            while (! feof($pipes[1])) {
                $chunk = fread($pipes[1], 8192);

                if ($chunk !== false && strlen($chunk) > 0) {
                    echo $chunk;
                    if (ob_get_level() > 0) {
                        ob_flush();
                    }
                    flush();
                }
            }

            fclose($pipes[1]);
            proc_close($process);
        }, 200, [
            'Content-Type'  => 'text/vtt; charset=utf-8',
            'Cache-Control' => 'private, max-age=3600',
        ]);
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
