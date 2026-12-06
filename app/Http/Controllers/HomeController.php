<?php

namespace App\Http\Controllers;

use App\Models\Article;
use App\Models\Issue;
use App\Models\Volume;

class HomeController extends Controller
{
    public function index()
    {
        $currentIssue = Issue::current()
            ->with(['volume.preliminary', 'publishedArticles'])
            ->first();

        $recentArticles = Article::published()
            ->with(['issue.volume'])
            ->orderBy('created_at', 'desc')
            ->take(3)
            ->get();

        $stats = [
            'total_articles' => Article::published()->count(),
            'total_volumes' => Volume::count(),
            'total_downloads' => Article::sum('download_count'),
        ];

        return view('home', compact('currentIssue', 'recentArticles', 'stats'));
    }
}
