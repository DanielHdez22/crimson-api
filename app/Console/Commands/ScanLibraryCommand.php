<?php

namespace App\Console\Commands;

use App\Actions\Library\ScanLibrary;
use Illuminate\Console\Command;

class ScanLibraryCommand extends Command
{
    protected $signature = 'library:scan';

    protected $description = 'Scan both local SSDs and match anime folders against the manual library registry';

    public function handle(ScanLibrary $scanLibrary): int
    {
        $this->info('Scanning local library...');
        $this->newLine();

        $summary = $scanLibrary->execute();
        $itemsByDisk = collect($summary['items'])->groupBy('disk_id');

        foreach ($summary['disks'] as $diskId => $diskInfo) {
            if (! $diskInfo['scanned']) {
                $this->warn("Skipping {$diskId} — path {$diskInfo['root']} not found.");
                $this->newLine();

                continue;
            }

            $this->info("Scanning {$diskInfo['root']}...");

            foreach ($itemsByDisk->get($diskId, []) as $item) {
                $icon = $item['source'] === 'registry' ? '✓' : '✗';
                $this->line("{$icon} {$item['folder']} ({$diskId})");
            }

            $this->newLine();
        }

        $this->table(
            ['Disk', 'Folder', 'Source', 'TMDB ID', 'Title', 'Confidence'],
            array_map(fn ($item) => [
                $item['disk_id'],
                $item['folder'],
                $item['source'] === 'registry' ? 'Registry' : 'Unmatched',
                $item['tmdb_id'] ?? '—',
                $item['title'] ?? '—',
                $item['confidence'] . '%',
            ], $summary['items'])
        );

        $this->newLine();
        $this->info("Matched: {$summary['matched']} / {$summary['total']}");

        if ($summary['unmatched'] > 0) {
            $this->warn("Unmatched: {$summary['unmatched']} (stored with tmdb_id=0, correct manually)");
        }

        return self::SUCCESS;
    }
}
