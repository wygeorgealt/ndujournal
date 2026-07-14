@extends('layouts.app')

@section('title', 'Current Issue - NDU Law Journal')

@section('content')
<div class="grid grid-cols-1 lg:grid-cols-3 gap-8">
    <!-- Main Content -->
    <div class="lg:col-span-2">
        @if($issue)
            <!-- Issue Header -->
            <div class="bg-white rounded-lg shadow-md p-8 mb-6">
                <div class="mb-6">
                    <span class="bg-blue-100 text-blue-900 px-3 py-1 rounded-full text-sm font-semibold">
                        Volume {{ $issue->volume->volume_number }} Issue {{ $issue->issue_number }}
                    </span>
                </div>

                <h1 class="text-4xl font-bold text-gray-900 mb-4">Current Issue</h1>

                <div class="grid grid-cols-2 gap-4 mb-6 pb-6 border-b">
                    <div>
                        <p class="text-sm text-gray-600">Volume</p>
                        <p class="font-semibold text-gray-900">{{ $issue->volume->volume_number }}</p>
                    </div>
                    <div>
                        <p class="text-sm text-gray-600">Issue</p>
                        <p class="font-semibold text-gray-900">{{ $issue->issue_number }}</p>
                    </div>
                    <div>
                        <p class="text-sm text-gray-600">Year</p>
                        <p class="font-semibold text-gray-900">{{ $issue->volume->year }}</p>
                    </div>
                    <div>
                        <p class="text-sm text-gray-600">Publication Date</p>
                        <p class="font-semibold text-gray-900">{{ $issue->publication_date->format('F d, Y') }}</p>
                    </div>
                </div>
            </div>

            <!-- Articles in Issue -->
            <div class="bg-white rounded-lg shadow-md p-8">
                <h2 class="text-2xl font-bold text-gray-900 mb-6">Articles</h2>

                @if($issue->publishedArticles->count() > 0)
                    <div class="space-y-6">
                        @foreach($issue->publishedArticles as $article)
                            <div class="pb-6 border-b last:border-b-0">
                                <a href="{{ route('articles.show', $article) }}" class="hover:text-blue-900 transition">
                                    <h3 class="text-xl font-bold text-gray-900 mb-3 hover:text-blue-900">
                                        {{ $article->title }}
                                    </h3>
                                </a>

                                <p class="text-gray-700 mb-3">
                                    <span class="font-semibold">Authors:</span>
                                    @foreach($article->getAuthorsArray() as $author)
                                        <span>{{ $author }}</span>
                                        @if(!$loop->last)<span>, </span>@endif
                                    @endforeach
                                </p>

                                <p class="text-gray-600 mb-3">
                                    <span class="font-semibold">Pages:</span> {{ $article->page_start }}-{{ $article->page_end }}
                                </p>

                                <p class="text-gray-700 mb-4 line-clamp-3">
                                    {!! $article->abstract !!}
                                </p>

                                <a href="{{ route('articles.show', $article) }}" class="inline-block text-blue-900 font-semibold hover:text-blue-700 transition">
                                    Read More →
                                </a>
                            </div>
                        @endforeach
                    </div>
                @else
                    <div class="text-center py-12">
                        <p class="text-gray-600">No articles published in this issue yet.</p>
                    </div>
                @endif
            </div>
        @else
            <!-- No Current Issue -->
            <div class="bg-white rounded-lg shadow-md p-12">
                <div class="text-center">
                    <svg class="w-16 h-16 text-gray-400 mx-auto mb-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 6v6m0 0v6m0-6h6m-6 0H6"></path>
                    </svg>
                    <h2 class="text-2xl font-bold text-gray-900 mb-2">No Current Issue</h2>
                    <p class="text-gray-600 mb-6">There is no current issue available at this time.</p>
                    <a href="{{ route('archives') }}" class="inline-block px-6 py-3 bg-blue-900 text-white font-semibold rounded-lg hover:bg-blue-800 transition">
                        View Archives
                    </a>
                </div>
            </div>
        @endif
    </div>

    <!-- Sidebar -->
    <div class="lg:col-span-1">
        @if($issue)
            <!-- Issue Navigation -->
            <div class="bg-white rounded-lg shadow-md p-6 sticky top-6">
                <h3 class="text-lg font-bold text-gray-900 mb-4">Issue Information</h3>

                <div class="space-y-4">
                    <div>
                        <p class="text-sm text-gray-600">Volume</p>
                        <a href="{{ route('archives') }}?year={{ $issue->volume->year }}" class="font-semibold text-blue-900 hover:text-blue-700">
                            Volume {{ $issue->volume->volume_number }} ({{ $issue->volume->year }})
                        </a>
                    </div>

                    <div>
                        <p class="text-sm text-gray-600">Total Articles</p>
                        <p class="font-semibold text-gray-900">{{ $issue->publishedArticles->count() }}</p>
                    </div>

                    <div>
                        <p class="text-sm text-gray-600">Published</p>
                        <p class="font-semibold text-gray-900">{{ $issue->publication_date->format('F d, Y') }}</p>
                    </div>
                </div>
            </div>
        @else
            <!-- Quick Links -->
            <div class="bg-white rounded-lg shadow-md p-6 sticky top-6">
                <h3 class="text-lg font-bold text-gray-900 mb-4">Quick Links</h3>

                <div class="space-y-3">
                    <a href="{{ route('archives') }}" class="block text-blue-900 font-semibold hover:text-blue-700 transition">
                        → Browse All Archives
                    </a>
                    <a href="{{ route('home') }}" class="block text-blue-900 font-semibold hover:text-blue-700 transition">
                        → Go to Home
                    </a>
                </div>
            </div>
        @endif
    </div>
</div>
@endsection
