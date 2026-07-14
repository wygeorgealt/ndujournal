<?php

namespace App\Http\Controllers;

use Illuminate\Support\Facades\Auth;

class ProfileController extends Controller
{
    public function show()
    {
        $user = Auth::user();
        $downloads = $user->downloads()
            ->with('article')
            ->orderBy('downloaded_at', 'desc')
            ->paginate(15);

        $totalDownloads = $user->downloads()->count();
        $uniqueArticles = $user->downloads()->distinct('article_id')->count();

        return view('profile', compact('downloads', 'totalDownloads', 'uniqueArticles'));
    }
}
