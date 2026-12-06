<?php

namespace App\Http\Controllers;

use App\Models\Article;
use App\Services\DownloadService;
use Illuminate\Support\Facades\Storage;

class DownloadController extends Controller
{
    public function __construct(private DownloadService $downloadService)
    {
    }

    /**
     * Download an article PDF
     */
    public function download(Article $article)
    {
        if (! $article->is_published) {
            abort(404);
        }

        // Check download permission
        $permission = $this->downloadService->canDownload($article);

        if (! $permission['allowed']) {
            return redirect()->back()->with('error', $permission['message']);
        }

        $path = $article->pdf_path;
        if (empty($path)) {
            abort(404, 'File not found');
        }

        $disk = $this->resolveDisk($path);
        if (! $disk) {
            abort(404, 'File not found');
        }

        // Record download only after confirming the file exists
        $this->downloadService->recordDownload($article);

        return Storage::disk($disk)->download($path, basename($path), [
            'Content-Type' => 'application/pdf',
        ]);
    }

    /**
     * Check download permission without downloading
     */
    public function checkPermission(Article $article)
    {
        if (! $article->is_published) {
            abort(404);
        }

        $permission = $this->downloadService->canDownload($article);

        return response()->json($permission);
    }

    /**
     * Locate the storage disk containing the given file path.
     */
    private function resolveDisk(string $path): ?string
    {
        foreach (['r2', 'public', 'local'] as $disk) {
            try {
                if (Storage::disk($disk)->exists($path)) {
                    return $disk;
                }
            } catch (\Throwable $e) {
                // Continue checking fallback disks if a disk (e.g. unconfigured R2) fails
                continue;
            }
        }

        return null;
    }
}
