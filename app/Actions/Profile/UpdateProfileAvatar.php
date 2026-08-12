<?php

namespace App\Actions\Profile;

use App\Models\Profile;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;

class UpdateProfileAvatar
{
    public function execute(Profile $profile, UploadedFile $file): Profile
    {
        $path = $file->store('avatars', 'public');
        $url = url(Storage::url($path));

        $profile->update(['avatar_path' => $url]);

        return $profile->fresh();
    }
}
