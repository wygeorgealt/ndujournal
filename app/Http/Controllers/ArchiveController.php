<?php

namespace App\Http\Controllers;

use App\Models\Volume;

class ArchiveController extends Controller
{
    public function index()
    {
        $volumes = Volume::with(['issues' => function($query) {
            $query->with(['publishedArticles']);
        }])
        ->orderBy('year', 'desc')
        ->orderBy('volume_number', 'desc')
        ->get();

        // Filter by year if provided
        if (request('year')) {
            $volumes = $volumes->filter(function($volume) {
                return $volume->year == request('year');
            });
        }

        $years = Volume::distinct()
            ->orderBy('year', 'desc')
            ->pluck('year')
            ->toArray();

        $totalVolumes = Volume::count();
        $totalIssues = \App\Models\Issue::count();
        $totalArticles = \App\Models\Article::whereRaw('is_published IS TRUE')->count();

        return view('archives', compact('volumes', 'years', 'totalVolumes', 'totalIssues', 'totalArticles'));
    }
}
