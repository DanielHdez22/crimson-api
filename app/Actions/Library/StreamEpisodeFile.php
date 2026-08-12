<?php

namespace App\Actions\Library;

use App\Models\LibraryItem;
use Illuminate\Support\Facades\Storage;
use Symfony\Component\HttpFoundation\StreamedResponse;

class StreamEpisodeFile
{
    private const CHUNK_SIZE = 65536; // 64 KB

    private const MIME_TYPES = [
        'mkv' => 'video/x-matroska',
        'mp4' => 'video/mp4',
        'avi' => 'video/x-msvideo',
        'm4v' => 'video/x-m4v',
    ];

    public function execute(LibraryItem $item, string $relativePath, ?string $rangeHeader = null): StreamedResponse
    {
        $this->preventPathTraversal($item->disk_id, $item->folder_path, $relativePath);

        $disk = Storage::disk($item->disk_id);

        abort_unless($disk->exists($relativePath), 404, 'Episode file not found.');

        $size = $disk->size($relativePath);
        $extension = strtolower(pathinfo($relativePath, PATHINFO_EXTENSION));
        $mimeType = self::MIME_TYPES[$extension] ?? 'application/octet-stream';

        [$start, $end] = $this->parseRangeHeader($rangeHeader, $size);

        $headers = [
            'Content-Type'   => $mimeType,
            'Accept-Ranges'  => 'bytes',
            'Content-Range'  => "bytes {$start}-{$end}/{$size}",
            'Content-Length' => $end - $start + 1,
        ];

        return response()->stream(function () use ($disk, $relativePath, $start, $end) {
            $stream = $disk->readStream($relativePath);
            fseek($stream, $start);

            $remaining = $end - $start + 1;

            while (! feof($stream) && $remaining > 0) {
                $chunk = min(self::CHUNK_SIZE, $remaining);
                echo fread($stream, $chunk);
                $remaining -= $chunk;
                flush();
            }

            fclose($stream);
        }, 206, $headers);
    }

    private function parseRangeHeader(?string $rangeHeader, int $size): array
    {
        if (! $rangeHeader || ! preg_match('/bytes=(\d*)-(\d*)/', $rangeHeader, $matches)) {
            return [0, $size - 1];
        }

        $start = $matches[1] !== '' ? (int) $matches[1] : 0;
        $end = $matches[2] !== '' ? (int) $matches[2] : $size - 1;

        $end = min($end, $size - 1);

        return [$start, $end];
    }

    private function preventPathTraversal(string $diskId, string $folderPath, string $relativePath): void
    {
        $diskRoot = rtrim((string) config("filesystems.disks.{$diskId}.root"), '/') . '/';

        $resolved = realpath($diskRoot . ltrim($relativePath, '/')) ?: '';
        $base = realpath($diskRoot . ltrim($folderPath, '/')) ?: '';

        abort_if(
            $base === '' || ! str_starts_with($resolved, $base),
            403,
            'Access denied.'
        );
    }
}
