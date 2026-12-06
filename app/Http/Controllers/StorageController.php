<?php

namespace App\Http\Controllers;

use Illuminate\Support\Facades\Storage;

class StorageController extends Controller
{
    /**
     * Serve preliminary assets (cover pages, editorial board, info pages, TOC files).
     */
    public function preliminary(string $path)
    {
        return $this->serveScopedFile($path, 'preliminaries');
    }

    /**
     * Serve safe first-page article previews (images or single-page preview PDFs).
     */
    public function preview(string $path)
    {
        return $this->serveScopedFile($path, 'previews');
    }

    /**
     * Resolve and stream a file strictly constrained to an allowed storage prefix.
     */
    private function serveScopedFile(string $path, string $prefix)
    {
        if (str_contains($path, '..') || str_contains($path, "\0")) {
            abort(403);
        }

        $normalized = ltrim(str_replace('\\', '/', $path), '/');
        if ($normalized === '') {
            abort(404);
        }

        if (! str_starts_with($normalized, $prefix . '/')) {
            $normalized = $prefix . '/' . $normalized;
        }

        foreach (['r2', 'public', 'local'] as $disk) {
            try {
                if (Storage::disk($disk)->exists($normalized)) {
                    return Storage::disk($disk)->response($normalized, null, [
                        'Cache-Control' => 'public, max-age=86400',
                    ]);
                }
            } catch (\Throwable $e) {
                continue;
            }
        }

        abort(404);
    }
}
