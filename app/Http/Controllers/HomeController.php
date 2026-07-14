<?php

namespace App\Http\Controllers;

use App\Models\Article;
use App\Models\Issue;
use App\Models\Volume;

class HomeController extends Controller
{
    public function index()
    {
        $currentIssue = Issue::whereRaw('is_current IS TRUE')
            ->with(['volume.preliminary', 'articles' => function($query) {
                $query->whereRaw('is_published IS TRUE');
            }])
            ->first();

        $recentArticles = Article::whereRaw('is_published IS TRUE')
            ->with(['issue.volume'])
            ->orderBy('created_at', 'desc')
            ->take(3)
            ->get();

        $stats = [
            'total_articles' => Article::whereRaw('is_published IS TRUE')->count(),
            'total_volumes' => Volume::count(),
            'total_downloads' => Article::sum('download_count'),
        ];

        return view('home', compact('currentIssue', 'recentArticles', 'stats'));
    }
}
