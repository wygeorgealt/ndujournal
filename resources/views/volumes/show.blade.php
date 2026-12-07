@extends('layouts.app')

@section('title', 'Volume ' . $volume->volume_number . ' - NDU Law Journal')

@section('content')
<div class="mb-8">
    <a href="/archives" class="text-blue-600 hover:text-blue-700 font-semibold mb-4 inline-block">
        ← Back to Archives
    </a>
    <h1 class="text-4xl font-bold text-gray-900 mb-2">Volume {{ $volume->volume_number }}</h1>
    <p class="text-gray-600">Year: {{ $volume->year }} • {{ $totalIssues }} Issue{{ $totalIssues != 1 ? 's' : '' }} • {{ $totalArticles }} Article{{ $totalArticles != 1 ? 's' : '' }}</p>
</div>

<!-- Volume Cover & Preliminaries -->
<div class="grid grid-cols-1 lg:grid-cols-3 gap-8 mb-12">
    <!-- Cover Page -->
    <div class="lg:col-span-1">
        @if($volume->preliminary && $volume->preliminary->cover_page && isset($volume->preliminary->cover_page['file']))
            <div class="bg-white rounded-lg shadow-md overflow-hidden sticky top-8">
                <img src="{{ route('storage.preliminaries', ['path' => $volume->preliminary->cover_page['file']]) }}" 
                     alt="Volume {{ $volume->volume_number }} Cover" 
                     class="w-full h-auto object-cover rounded-t-lg">
                <div class="p-6">
                    <h3 class="font-bold text-gray-900 mb-4">Volume {{ $volume->volume_number }}, {{ $volume->year }}</h3>
                    <div class="space-y-4">
                        @php($issn = $volume->preliminary->issn ?? [])
                        @if(!empty($issn['number'] ?? $issn['value'] ?? null))
                            <div>
                                <p class="text-xs text-gray-600 uppercase font-semibold">ISSN</p>
                                <p class="text-sm font-mono text-gray-900">{{ $issn['number'] ?? $issn['value'] }}</p>
                            </div>
                        @endif
                        @if(!empty($issn['print']))
                            <div>
                                <p class="text-xs text-gray-600 uppercase font-semibold">Print ISSN</p>
                                <p class="text-sm font-mono text-gray-900">{{ $issn['print'] }}</p>
                            </div>
                        @endif
                        @if(!empty($issn['online']))
                            <div>
                                <p class="text-xs text-gray-600 uppercase font-semibold">Online ISSN</p>
                                <p class="text-sm font-mono text-gray-900">{{ $issn['online'] }}</p>
                            </div>
                        @endif
                    </div>
                </div>
            </div>
        @endif
    </div>

    <!-- Table of Contents & Details -->
    <div class="lg:col-span-2">
        <!-- Table of Contents -->
        @if($volume->preliminary && $volume->preliminary->table_of_contents && isset($volume->preliminary->table_of_contents['items']))
            <div class="bg-white rounded-lg shadow-md p-8 mb-8">
                <h2 class="text-2xl font-bold text-gray-900 mb-6">Table of Contents</h2>
                <div data-reveal-group class="space-y-4">
                    @foreach($volume->preliminary->table_of_contents['items'] as $item)
                        <div class="border-b border-gray-200 pb-4 last:border-b-0">
                            @if(isset($item['article_id']) && $item['article_id'])
                                <a href="/articles/{{ $item['article_id'] }}" class="text-blue-900 font-semibold hover:text-blue-700 transition block">
                                    {{ $item['title'] ?? $item['name'] ?? 'Untitled' }}
                                </a>
                            @else
                                <p class="text-gray-900 font-semibold">
                                    {{ $item['title'] ?? $item['name'] ?? 'Untitled' }}
                                </p>
                            @endif
                            
                            @if(isset($item['authors']))
                                <p class="text-sm text-gray-600 mt-1">
                                    {{ is_array($item['authors']) ? implode(', ', $item['authors']) : $item['authors'] }}
                                </p>
                            @endif
                            
                            @if(isset($item['page_start']) && isset($item['page_end']))
                                <p class="text-xs text-gray-500 mt-1">
                                    pp. {{ $item['page_start'] }}-{{ $item['page_end'] }}
                                </p>
                            @endif
                        </div>
                    @endforeach
                </div>
            </div>
        @endif

        <!-- All Issues in Volume -->
        <div class="bg-white rounded-lg shadow-md p-8">
            <h2 class="text-2xl font-bold text-gray-900 mb-6">Issues</h2>
            <div class="space-y-6">
                @forelse($volume->issues as $issue)
                    <div class="border-b border-gray-200 pb-6 last:border-b-0">
                        <div class="flex justify-between items-start mb-4">
                            <div>
                                <h3 class="text-xl font-bold text-gray-900">
                                    <a href="/issues/{{ $issue->id }}" class="hover:text-blue-600 transition">
                                        Issue {{ $issue->issue_number }}
                                    </a>
                                </h3>
                                <p class="text-gray-600 text-sm mt-1">
                                    Published: {{ $issue->publication_date->format('F d, Y') }}
                                </p>
                            </div>
                            @if($issue->is_current)
                                <span class="bg-green-100 text-green-800 px-3 py-1 rounded-full text-xs font-bold">
                                    CURRENT
                                </span>
                            @endif
                        </div>
                        
                        <p class="text-sm text-gray-600 mb-3">
                            {{ $issue->publishedArticles->count() }} article{{ $issue->publishedArticles->count() != 1 ? 's' : '' }}
                        </p>
                    </div>
                @empty
                    <p class="text-gray-500 italic">No issues published in this volume yet.</p>
                @endforelse
            </div>
        </div>
    </div>
</div>

<!-- Editorial Board (if available) -->
@php($editorialBoard = $volume->preliminary->editorial_board ?? [])
@if($volume->preliminary && (!empty($editorialBoard['content']) || !empty($editorialBoard['file']) || !empty($editorialBoard['members'])))
    <div class="bg-white rounded-lg shadow-md p-8 mb-8">
        <div class="flex flex-wrap items-center justify-between gap-4 mb-6">
            <h2 class="text-2xl font-bold text-gray-900">Editorial Board</h2>
            @if(!empty($editorialBoard['file']))
                <a href="{{ route('storage.preliminaries', ['path' => $editorialBoard['file']]) }}" target="_blank" class="px-4 py-2 bg-blue-900 text-white text-sm font-semibold rounded-lg hover:bg-blue-800 transition">
                    View Editorial Board PDF
                </a>
            @endif
        </div>

        @if(!empty($editorialBoard['content']))
            <div class="prose prose-sm max-w-none text-gray-700">
                {!! $editorialBoard['content'] !!}
            </div>
        @endif

        @if(!empty($editorialBoard['members']))
            <div class="grid grid-cols-1 md:grid-cols-2 gap-6 mt-4">
                @foreach($editorialBoard['members'] as $member)
                    <div class="border-l-4 border-blue-900 pl-4">
                        <p class="font-semibold text-gray-900">{{ $member['name'] ?? $member }}</p>
                        @if(isset($member['title']))
                            <p class="text-sm text-gray-600">{{ $member['title'] }}</p>
                        @endif
                        @if(isset($member['institution']))
                            <p class="text-sm text-gray-600">{{ $member['institution'] }}</p>
                        @endif
                    </div>
                @endforeach
            </div>
        @endif
    </div>
@endif

<!-- Editorial (if available) -->
@php($editorial = $volume->preliminary->editorial ?? [])
@if($volume->preliminary && (!empty($editorial['content']) || !empty($editorial['file'])))
    <div class="bg-white rounded-lg shadow-md p-8 mb-8">
        <div class="flex flex-wrap items-center justify-between gap-4 mb-6">
            <h2 class="text-2xl font-bold text-gray-900">Editorial</h2>
            @if(!empty($editorial['file']))
                <a href="{{ route('storage.preliminaries', ['path' => $editorial['file']]) }}" target="_blank" class="px-4 py-2 bg-blue-900 text-white text-sm font-semibold rounded-lg hover:bg-blue-800 transition">
                    View Editorial PDF
                </a>
            @endif
        </div>
        @if(!empty($editorial['content']))
            <div class="prose prose-sm max-w-none text-gray-700">
                {!! $editorial['content'] !!}
            </div>
        @endif
    </div>
@endif

<!-- Info Page (if available) -->
@php($infoPage = $volume->preliminary->info_page ?? [])
@if($volume->preliminary && (!empty($infoPage['content']) || !empty($infoPage['file'])))
    <div class="bg-white rounded-lg shadow-md p-8 mb-8">
        <div class="flex flex-wrap items-center justify-between gap-4 mb-6">
            <h2 class="text-2xl font-bold text-gray-900">Publication Information</h2>
            @if(!empty($infoPage['file']))
                <a href="{{ route('storage.preliminaries', ['path' => $infoPage['file']]) }}" target="_blank" class="px-4 py-2 bg-blue-900 text-white text-sm font-semibold rounded-lg hover:bg-blue-800 transition">
                    View Info Page PDF
                </a>
            @endif
        </div>
        @if(!empty($infoPage['content']))
            <div class="prose prose-sm max-w-none text-gray-700">
                {!! $infoPage['content'] !!}
            </div>
        @endif
    </div>
@endif
@endsection
