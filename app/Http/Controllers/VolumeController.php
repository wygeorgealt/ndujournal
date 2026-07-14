<?php

namespace App\Http\Controllers;

use App\Models\Volume;

class VolumeController extends Controller
{
    public function show(Volume $volume)
    {
        $volume->load(['preliminary', 'issues' => function($query) {
            $query->with(['publishedArticles']);
        }]);

        $totalArticles = $volume->articles()->whereRaw('is_published IS TRUE')->count();
        $totalIssues = $volume->issues->count();

        return view('volumes.show', compact('volume', 'totalArticles', 'totalIssues'));
    }
}
