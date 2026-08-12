<?php

namespace App\Actions\Library;

use App\Models\LibraryItem;
use Illuminate\Http\Response;
use Illuminate\Support\Facades\Storage;
use Symfony\Component\HttpFoundation\StreamedResponse;

class StreamAudioTrack
{
    public function execute(LibraryItem $item, string $relativePath, int $audioIndex, float $startSeconds = 0): StreamedResponse|Response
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
        $index = $audioIndex;
        $start = $startSeconds;

        return response()->stream(function () use ($realPath, $index, $start) {
            $command = ['ffmpeg', '-hide_banner', '-loglevel', 'error'];

            if ($start > 0) {
                $command[] = '-ss';
                $command[] = (string) round($start, 3);
            }

            array_push($command,
                '-i', $realPath,
                '-map', "0:a:{$index}",
                '-vn',
                '-c:a', 'aac',
                '-b:a', '128k',
                '-f', 'adts',
                'pipe:1',
            );

            $descriptors = [
                1 => ['pipe', 'w'],
                2 => ['pipe', 'w'],
            ];

            $process = proc_open($command, $descriptors, $pipes);

            if (! is_resource($process)) {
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
            'Content-Type'      => 'audio/aac',
            'Cache-Control'     => 'no-cache',
            'X-Accel-Buffering' => 'no',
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
