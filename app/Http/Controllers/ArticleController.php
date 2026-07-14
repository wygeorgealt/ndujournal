<?php

namespace App\Http\Controllers;

use App\Models\Article;
use Illuminate\Http\Request;

class ArticleController extends Controller
{
    public function show(Article $article)
    {
        $article->load(['issue.volume', 'downloads']);

        if (!$article->is_published) {
            abort(404);
        }

        $relatedArticles = $article->relatedArticles(5);

        return view('articles.show', compact('article', 'relatedArticles'));
    }

    public function search(Request $request)
    {
        $query = $request->input('q', '');
        $query = trim($query);

        $articles = Article::whereRaw('is_published IS TRUE');

        if ($query) {
            $articles->where(function($q) use ($query) {
                // Title match (highest priority - weighted conceptually)
                $q->where('title', 'ilike', "%{$query}%")
                    // Authors (JSON field) - search by name
                    ->orWhereRaw("authors::text ilike ?", ["%{$query}%"])
                    // Keywords (JSON field) - search by keyword
                    ->orWhereRaw("keywords::text ilike ?", ["%{$query}%"])
                    // Abstract text
                    ->orWhere('abstract', 'ilike', "%{$query}%");
            });
        }

        $articles = $articles->with(['issue.volume'])
            ->orderBy('published_at', 'desc')
            ->paginate(10);

        return view('search', compact('articles'));
    }
}
