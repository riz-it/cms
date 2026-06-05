<?php

namespace App\Services;

use App\Models\Media;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;

class MediaService
{
    public function store(UploadedFile $file, int $userId, string $disk = 's3'): Media
    {
        $checksum = hash_file('sha256', $file->getRealPath());
        $existing = Media::query()
            ->where('user_id', $userId)
            ->where('disk', $disk)
            ->where('checksum', $checksum)
            ->where('original_name', $file->getClientOriginalName())
            ->first();

        if ($existing) {
            return $existing;
        }

        $path = $file->store('media', $disk);
        $url = $this->url($disk, $path);

        return Media::create([
            'user_id' => $userId,
            'disk' => $disk,
            'path' => $path,
            'url' => $url,
            'original_name' => $file->getClientOriginalName(),
            'mime_type' => $file->getMimeType(),
            'size' => $file->getSize() ?: 0,
            'checksum' => $checksum,
        ]);
    }

    public function delete(Media $media): void
    {
        Storage::disk($media->disk)->delete($media->path);
        $media->delete();
    }

    private function url(string $disk, string $path): ?string
    {
        try {
            return Storage::disk($disk)->url($path);
        } catch (\Throwable) {
            return null;
        }
    }
}
