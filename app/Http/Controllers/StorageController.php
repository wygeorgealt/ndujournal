<?php

namespace App\Http\Controllers;

use Illuminate\Support\Facades\Storage;

class StorageController extends Controller
{
    public function serve($path)
    {
        // Prevent directory traversal attacks
        if (str_contains($path, '..')) {
            abort(403);
        }

        // Try public disk first (newer uploads), then fall back to local/private (older uploads)
        $disk = Storage::disk('public')->exists($path) ? 'public' : 'local';
        
        if (!Storage::disk($disk)->exists($path)) {
            abort(404);
        }

        // Serve PDF inline for iframe embedding
        return response()->file(
            Storage::disk($disk)->path($path),
            ['Content-Type' => 'application/pdf']
        );
    }

    public function image($path)
    {
        // Prevent directory traversal attacks
        if (str_contains($path, '..')) {
            abort(403);
        }

        // Try public disk first (newer uploads), then fall back to local/private (older uploads)
        $disk = Storage::disk('public')->exists($path) ? 'public' : 'local';
        
        if (!Storage::disk($disk)->exists($path)) {
            abort(404);
        }

        return response()->file(Storage::disk($disk)->path($path));
    }
}

