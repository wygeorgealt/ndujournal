@extends('layouts.app')

@section('title', 'Search Results - NDU Law Journal')

@section('content')
<div class="mb-8">
    <h1 class="text-4xl font-bold text-blue-900 mb-4">Search Articles</h1>
    
    <!-- Search Form -->
    <form method="GET" action="/search" class="mb-8">
        <div class="flex gap-2">
            <input 
                type="text" 
                name="q" 
                value="{{ request('q') }}" 
                placeholder="Search by title, author, keywords, or abstract content..." 
                class="flex-1 px-4 py-3 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-blue-900"
                autocomplete="off"
            >
            <button type="submit" class="px-6 py-3 bg-blue-900 text-white font-semibold rounded-lg hover:bg-blue-800 transition">
                Search
            </button>
        </div>
    </form>

    @if(request('q'))
        <p class="text-gray-600 mb-6">
            Found <strong>{{ $articles->total() }}</strong> result{{ $articles->total() != 1 ? 's' : '' }} for "<strong class="text-blue-900">{{ request('q') }}</strong>"
        </p>
    @endif
</div>

<!-- Results -->
@if($articles->count())
    <div class="space-y-6 mb-8">
        @foreach($articles as $article)
            <article class="bg-white rounded-lg shadow-md p-6 hover:shadow-lg transition">
                <div class="flex justify-between items-start mb-3">
                    <div class="flex-1">
                        <h3 class="text-2xl font-bold text-blue-900 mb-2">
                            <a href="/articles/{{ $article->id }}" class="hover:text-blue-700 transition">
                                {{ $article->title }}
                            </a>
                        </h3>
                        <p class="text-sm text-gray-600 mb-2">
                            <strong>Authors:</strong> {{ implode(', ', array_slice($article->getAuthorsArray(), 0, 3)) }}
                            @if(count($article->getAuthorsArray()) > 3)
                                et al.
                            @endif
                        </p>
                        <p class="text-sm text-gray-600 mb-3">
                            <strong>Volume:</strong> {{ $article->issue->volume->volume_number }}, 
                            <strong>Issue:</strong> {{ $article->issue->issue_number }}, 
                            <strong>Pages:</strong> {{ $article->page_start }}-{{ $article->page_end }}
                        </p>
                    </div>
                    <div class="text-right">
                        <div class="text-3xl font-bold text-blue-900">{{ $article->download_count }}</div>
                        <p class="text-sm text-gray-600">downloads</p>
                    </div>
                </div>

                <p class="text-gray-700 mb-4 line-clamp-3">
                    {{ strip_tags($article->abstract) }}
                </p>

                <div class="flex justify-between items-center">
                    <div class="flex flex-wrap gap-2">
                        @foreach(array_slice($article->getKeywordsArray(), 0, 3) as $keyword)
                            <a href="/search?q={{ urlencode($keyword) }}" class="text-xs px-2 py-1 bg-blue-100 text-blue-900 rounded hover:bg-blue-200 transition">
                                {{ $keyword }}
                            </a>
                        @endforeach
                    </div>
                    <a href="/articles/{{ $article->id }}" class="text-blue-900 font-semibold hover:text-blue-700 transition">
                        Read More →
                    </a>
                </div>
            </article>
        @endforeach
    </div>

    <!-- Pagination -->
    <div class="mt-8">
        {{ $articles->links() }}
    </div>
@else
    <div class="bg-blue-50 border border-blue-200 rounded-lg p-8 text-center">
        <svg class="w-16 h-16 mx-auto text-blue-200 mb-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"></path>
        </svg>
        <p class="text-blue-900 font-semibold mb-2">
            @if(request('q'))
                No articles found matching your search.
            @else
                Start searching to find articles.
            @endif
        </p>
        @if(request('q'))
            <p class="text-gray-600 text-sm mb-4">Try different keywords, or browse the <a href="/archives" class="text-blue-900 font-semibold hover:text-blue-700">archives</a> to explore articles by volume.</p>
        @else
            <p class="text-gray-600 text-sm">Search by title, author name, keywords, or words from abstracts.</p>
        @endif
    </div>
@endif
@endsection
