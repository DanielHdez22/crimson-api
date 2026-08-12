<?php

namespace App\Actions\Library;

class MatchFolderToRegistry
{
    public function execute(string $folderName): ?array
    {
        $registry = config('library-registry', []);

        foreach ($registry as $entries) {
            if (isset($entries[$folderName])) {
                $entry = $entries[$folderName];

                return [
                    'tmdb_id'    => $entry['tmdb_id'],
                    'title'      => $entry['title'],
                    'media_type' => $entry['media_type'],
                ];
            }
        }

        return null;
    }
}
