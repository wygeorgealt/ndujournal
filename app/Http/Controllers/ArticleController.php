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

        $articles = Article::published();

        if ($query) {
            $isPostgres = $articles->getConnection()->getDriverName() === 'pgsql';
            $articles->where(function ($q) use ($query, $isPostgres) {
                if ($isPostgres) {
                    $q->where('title', 'ilike', "%{$query}%")
                        ->orWhereRaw("authors::text ilike ?", ["%{$query}%"])
                        ->orWhereRaw("keywords::text ilike ?", ["%{$query}%"])
                        ->orWhere('abstract', 'ilike', "%{$query}%");
                } else {
                    $q->where('title', 'like', "%{$query}%")
                        ->orWhere('authors', 'like', "%{$query}%")
                        ->orWhere('keywords', 'like', "%{$query}%")
                        ->orWhere('abstract', 'like', "%{$query}%");
                }
            });
        }

        $articles = $articles->with(['issue.volume'])
            ->orderBy('published_at', 'desc')
            ->paginate(10);

        return view('search', compact('articles'));
    }
}
