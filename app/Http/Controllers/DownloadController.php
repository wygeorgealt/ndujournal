<?php

namespace App\Http\Controllers;

use App\Models\Article;
use App\Services\DownloadService;
use Illuminate\Http\Response;
use Symfony\Component\HttpFoundation\BinaryFileResponse;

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
        // Check download permission
        $permission = $this->downloadService->canDownload($article);

        if (!$permission['allowed']) {
            return redirect()->back()->with('error', $permission['message']);
        }

        // Record download
        $this->downloadService->recordDownload($article);

        // Try public disk first, then local
        $path = $article->pdf_path;
        $disk = \Illuminate\Support\Facades\Storage::disk('public')->exists($path) ? 'public' : 'local';

        if (!\Illuminate\Support\Facades\Storage::disk($disk)->exists($path)) {
            abort(404, 'File not found');
        }

        $fullPath = \Illuminate\Support\Facades\Storage::disk($disk)->path($path);

        return response()->download($fullPath, basename($fullPath), [
            'Content-Type' => 'application/pdf',
            'Content-Disposition' => 'attachment; filename="' . basename($fullPath) . '"',
        ]);
    }

    /**
     * Check download permission without downloading
     */
    public function checkPermission(Article $article)
    {
        $permission = $this->downloadService->canDownload($article);

        return response()->json($permission);
    }
}
