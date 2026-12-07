@extends('layouts.app')

@section('title', 'Home - Niger Delta University Law Journal')

@push('styles')
<style>
    .line-clamp-2 {
        display: -webkit-box;
        -webkit-line-clamp: 2;
        -webkit-box-orient: vertical;
        overflow: hidden;
    }
    
    .line-clamp-3 {
        display: -webkit-box;
        -webkit-line-clamp: 3;
        -webkit-box-orient: vertical;
        overflow: hidden;
    }
</style>
@endpush

@section('content')
<!-- Hero Section -->
<div data-hero-bg class="relative bg-blue-950 text-white rounded-3xl overflow-hidden mb-12" style="background-image: url('/back1.jpg'); background-size: cover; background-position: center;">
    <div class="absolute inset-0 bg-gradient-to-r from-blue-950/50 via-blue-950/25 to-transparent"></div>
    <div class="absolute inset-0 opacity-10">
        <div class="absolute top-10 left-10 w-32 h-32 bg-white rounded-full blur-3xl"></div>
        <div class="absolute bottom-10 right-10 w-40 h-40 bg-white rounded-full blur-3xl"></div>
    </div>
    
    <div class="relative grid md:grid-cols-2 gap-8 p-12 lg:p-16">
        <div class="flex flex-col justify-center">
            <h1 class="hero-in text-4xl lg:text-5xl font-bold mb-4 leading-tight drop-shadow" style="--hero-delay: 80ms">
                Advancing Legal Scholarship in the Niger Delta & Beyond
            </h1>
            <p class="hero-in text-lg text-blue-50 mb-8 leading-relaxed drop-shadow-sm" style="--hero-delay: 200ms">
                The official peer-reviewed journal of the Faculty of Law, Niger Delta University. Promoting rigorous academic discourse on contemporary legal issues.
            </p>
            <div class="hero-in flex flex-wrap gap-4" style="--hero-delay: 320ms">
                <a href="/current-issue" class="inline-flex items-center px-6 py-3 bg-white text-blue-600 font-semibold rounded-full hover:bg-blue-50 transition shadow-lg">
                    Read Current Issue
                    <svg class="w-5 h-5 ml-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7"></path>
                    </svg>
                </a>
                <a href="/page/submission-guidelines" class="px-6 py-3 border-2 border-white text-white font-semibold rounded-full hover:bg-white hover:text-blue-600 transition">
                    Submit Manuscript
                </a>
            </div>
        </div>
        
        {{-- <div class="hidden md:flex items-center justify-center">
            <div class="relative">
                <div class="w-64 h-80 bg-white bg-opacity-20 backdrop-blur-sm rounded-2xl border-2 border-white border-opacity-30 p-6 transform rotate-6 hover:rotate-3 transition-transform shadow-2xl">
                    <div class="space-y-4">
                        <div class="h-4 bg-white bg-opacity-40 rounded w-3/4"></div>
                        <div class="h-3 bg-white bg-opacity-30 rounded w-full"></div>
                        <div class="h-3 bg-white bg-opacity-30 rounded w-5/6"></div>
                        <div class="mt-8 space-y-2">
                            <div class="h-3 bg-white bg-opacity-30 rounded w-full"></div>
                            <div class="h-3 bg-white bg-opacity-30 rounded w-4/5"></div>
                        </div>
                        <div class="absolute bottom-6 right-6 w-12 h-12 bg-white rounded-full flex items-center justify-center shadow-lg">
                            <svg class="w-6 h-6 text-blue-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15.232 5.232l3.536 3.536m-2.036-5.036a2.5 2.5 0 113.536 3.536L6.5 21.036H3v-3.572L16.732 3.732z"></path>
                            </svg>
                        </div>
                    </div>
                </div>
            </div>
        </div> --}}
    </div>
</div>

<!-- Statistics Cards -->
<section data-reveal-group class="grid grid-cols-1 md:grid-cols-3 gap-6 mb-16">
    <div class="bg-white rounded-2xl shadow-sm p-8 border border-gray-100 hover:shadow-md transition">
        <div class="flex items-center mb-4">
            <div class="w-12 h-12 bg-blue-100 rounded-xl flex items-center justify-center">
                <svg class="w-6 h-6 text-blue-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"></path>
                </svg>
            </div>
        </div>
        <div class="text-4xl font-bold text-gray-900 mb-2" data-count="{{ $stats['total_articles'] }}" data-suffix="+">{{ $stats['total_articles'] }}+</div>
        <p class="text-gray-600 text-sm font-medium">ARTICLES PUBLISHED</p>
    </div>
    
    <div class="bg-white rounded-2xl shadow-sm p-8 border border-gray-100 hover:shadow-md transition">
        <div class="flex items-center mb-4">
            <div class="w-12 h-12 bg-blue-100 rounded-xl flex items-center justify-center">
                <svg class="w-6 h-6 text-blue-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4.354a4 4 0 110 5.292M15 21H3v-1a6 6 0 0112 0v1zm0 0h6v-1a6 6 0 00-9-5.197M13 7a4 4 0 11-8 0 4 4 0 018 0z"></path>
                </svg>
            </div>
        </div>
        <div class="text-4xl font-bold text-gray-900 mb-2">1k+</div>
        <p class="text-gray-600 text-sm font-medium">MONTHLY READERS</p>
    </div>
    
    <div class="bg-white rounded-2xl shadow-sm p-8 border border-gray-100 hover:shadow-md transition">
        <div class="flex items-center mb-4">
            <div class="w-12 h-12 bg-blue-100 rounded-xl flex items-center justify-center">
                <svg class="w-6 h-6 text-blue-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 16v1a3 3 0 003 3h10a3 3 0 003-3v-1m-4-4l-4 4m0 0l-4-4m4 4V4"></path>
                </svg>
            </div>
        </div>
        @php($displayDownloads = max(100, (int) $stats['total_downloads']))
        <div class="text-4xl font-bold text-gray-900 mb-2" @if($displayDownloads <= 1000) data-count="{{ $displayDownloads }}" data-suffix="+" @endif>{{ $displayDownloads > 1000 ? number_format($displayDownloads / 1000, 1) . 'k+' : $displayDownloads . '+' }}</div>
        <p class="text-gray-600 text-sm font-medium">TOTAL DOWNLOADS</p>
    </div>
</section>

<!-- Current Issue -->
<section class="mb-16">
    <div class="flex justify-between items-center mb-8">
        <div>
            <h2 class="text-3xl font-bold text-gray-900 mb-2">Current Issue</h2>
        </div>
    </div>
    
    @if($currentIssue)
        <div class="relative bg-white rounded-3xl shadow-xl border border-gray-100 overflow-hidden group">
            <!-- Decorative Background Element -->
            <div class="absolute top-0 right-0 w-64 h-64 bg-blue-50 rounded-full -mr-32 -mt-32 opacity-50 transition-transform group-hover:scale-110 duration-700"></div>
            
            <div class="relative p-8 md:p-12">
                <div class="flex flex-col md:flex-row md:items-center justify-between gap-6 mb-8 pb-4">
                    <div>
                        <div class="flex items-center gap-3 mb-4">
                            <span class="px-3 py-1 bg-blue-600 text-white text-xs font-bold rounded-full uppercase tracking-wider shadow-sm">Latest Release</span>
                            <span class="text-sm text-gray-500 font-medium">Published {{ $currentIssue->publication_date->format('F Y') }}</span>
                        </div>
                        <h3 class="text-4xl font-extrabold text-gray-900 tracking-tight mb-2">
                            <a href="{{ route('volumes.show', $currentIssue->volume) }}" class="hover:text-blue-600 transition-colors">
                                Volume {{ $currentIssue->volume->volume_number }}
                            </a>
                        </h3>
                    </div>
                    
                    <div class="flex flex-wrap gap-4">
                        <a href="/issues/{{ $currentIssue->id }}" class="inline-flex items-center px-6 py-3 bg-blue-900 text-white font-bold rounded-xl hover:bg-blue-800 transition-all shadow-md hover:shadow-lg hover:-translate-y-0.5 text-sm">
                            Browse Articles
                        </a>
                    </div>
                </div>

                @if($currentIssue->publishedArticles->count() > 0)
                    <div data-reveal-group class="grid md:grid-cols-2 lg:grid-cols-3 gap-8">
                        @foreach($currentIssue->publishedArticles->take(3) as $article)
                            <div class="lift relative p-6 rounded-2xl bg-gray-50 hover:bg-white hover:shadow-md transition-all border border-transparent hover:border-gray-100 group/item">
                                <h4 class="text-lg font-bold text-gray-900 mb-3 line-clamp-2 group-hover/item:text-blue-600 transition-colors">
                                    <a href="/articles/{{ $article->id }}">{{ $article->title }}</a>
                                </h4>
                                <div class="flex items-center justify-between mt-auto pt-4 text-sm text-gray-500 border-t border-gray-200 border-dashed">
                                    <span class="font-medium">pp. {{ $article->page_start }}-{{ $article->page_end }}</span>
                                    <span class="flex items-center text-blue-600 font-semibold opacity-0 group-hover/item:opacity-100 transition-opacity">
                                        Read
                                        <svg class="w-4 h-4 ml-1" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7"></path>
                                        </svg>
                                    </span>
                                </div>
                            </div>
                        @endforeach
                    </div>
                    
                    <div class="mt-8 pt-8 border-t border-gray-100 flex justify-center">
                        <a href="/issues/{{ $currentIssue->id }}" class="text-sm font-bold text-gray-400 hover:text-blue-600 transition-colors uppercase tracking-widest">
                            + View all {{ $currentIssue->publishedArticles->count() }} articles in this issue
                        </a>
                    </div>
                @endif
            </div>
        </div>
    @else
        <div class="bg-yellow-50 border border-yellow-200 rounded-2xl p-8 text-yellow-800">
            No current issue published yet.
        </div>
    @endif
</section>

<!-- Recent Articles -->
<section>
    <div class="flex justify-between items-center mb-8">
        <div>
            <h2 class="text-3xl font-bold text-gray-900 mb-2">Recent Articles</h2>
            <p class="text-gray-600">Explore the latest scholarship from across our volumes</p>
        </div>
        <a href="/archives" class="hidden md:inline-flex items-center px-6 py-3 border-2 border-gray-300 text-gray-700 font-semibold rounded-full hover:border-blue-600 hover:text-blue-600 transition">
            Browse Archive
        </a>
    </div>
    
    <div data-reveal-group class="grid grid-cols-1 md:grid-cols-3 gap-6 mb-6">
        @foreach($recentArticles->take(3) as $article)
            <article class="lift bg-white rounded-2xl shadow-sm border border-gray-100 p-6 hover:shadow-md transition group">
                <div class="mb-4">
                    <span class="inline-block px-3 py-1 bg-blue-50 text-blue-600 text-xs font-semibold rounded-full uppercase tracking-wide">
                        Law Review
                    </span>
                </div>
                
                <h3 class="text-lg font-bold text-gray-900 mb-3 line-clamp-2 group-hover:text-blue-600 transition">
                    <a href="/articles/{{ $article->id }}">{{ $article->title }}</a>
                </h3>
                
                <p class="text-sm text-gray-700 mb-4 line-clamp-3">
                    {{ strip_tags($article->abstract) }}
                </p>
                
                <div class="flex items-center justify-between text-xs text-gray-500 pt-4 border-t border-gray-100">
                    <span>Vol {{ $article->issue->volume->volume_number }}, Issue {{ $article->issue->issue_number }}</span>
                    <span>{{ $article->issue->publication_date->format('M Y') }}</span>
                </div>
            </article>
        @endforeach
    </div>
    
    <div class="text-center md:hidden">
        <a href="/archives" class="inline-flex items-center px-6 py-3 border-2 border-gray-300 text-gray-700 font-semibold rounded-full hover:border-blue-600 hover:text-blue-600 transition">
            Browse Archive
        </a>
    </div>
</section>
@endsection