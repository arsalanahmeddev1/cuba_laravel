<?php

namespace App\Services\Cms;

use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;

class PageMediaService
{
    /**
     * Store an upload and return a host-agnostic public URL (/storage/...).
     */
    public function store(UploadedFile $file, string $pageSlug, string $sectionSlug): string
    {
        $extension = strtolower($file->getClientOriginalExtension() ?: $file->extension() ?: 'bin');
        $filename = Str::slug(pathinfo($file->getClientOriginalName(), PATHINFO_FILENAME)).'-'.Str::random(8).'.'.$extension;
        $directory = "cms/pages/{$pageSlug}/{$sectionSlug}";

        $path = $file->storeAs($directory, $filename, 'public');

        return $this->publicUrl($path);
    }

    /**
     * Build a relative public URL that works on any host/port (localhost:8000, XAMPP, production).
     */
    public function publicUrl(string $storageRelativePath): string
    {
        return '/storage/'.ltrim($storageRelativePath, '/');
    }

    /**
     * Normalize stored media values to a relative /storage/... or site path.
     * Fixes legacy absolute APP_URL links that break when the app runs on another host/port.
     */
    public function normalizeUrl(?string $url): ?string
    {
        if (! filled($url)) {
            return null;
        }

        $url = trim($url);

        if ($relative = $this->relativeStoragePath($url)) {
            return $this->publicUrl($relative);
        }

        // Packaged public assets (/logo/..., /images/...)
        if (str_starts_with($url, '/')) {
            return $url;
        }

        return $url;
    }

    public function delete(?string $url): void
    {
        $relative = $this->relativeStoragePath($url);
        if ($relative !== null && $relative !== '') {
            Storage::disk('public')->delete($relative);
        }
    }

    /**
     * Extract disk-relative path from /storage/... or http(s)://host/storage/...
     */
    public function relativeStoragePath(?string $url): ?string
    {
        if (! filled($url)) {
            return null;
        }

        $url = trim($url);

        if (str_starts_with($url, '/storage/')) {
            return ltrim(Str::after($url, '/storage/'), '/');
        }

        if (preg_match('#https?://[^/]+/storage/(.+)$#i', $url, $match)) {
            return ltrim($match[1], '/');
        }

        // Bare storage-relative path already on the public disk
        if (str_starts_with($url, 'cms/')) {
            return ltrim($url, '/');
        }

        return null;
    }
}
