@extends('layouts.app')

@section('title', 'Archives - NDU Law Journal')

@section('content')
<div class="mb-8">
    <h1 class="text-4xl font-bold text-blue-900 mb-4">Journal Archives</h1>
    <p class="text-gray-600">Browse all published volumes and issues</p>
</div>

<!-- Year Filter -->
<div class="mb-6 flex flex-wrap gap-2">
    <a href="/archives" class="px-4 py-2 rounded-lg transition {{ !request('year') ? 'bg-blue-900 text-white' : 'bg-gray-200 text-gray-900 hover:bg-gray-300' }}">
        All Years
    </a>
    @foreach($years as $year)
        <a href="/archives?year={{ $year }}" class="px-4 py-2 rounded-lg transition {{ request('year') == $year ? 'bg-blue-900 text-white' : 'bg-gray-200 text-gray-900 hover:bg-gray-300' }}">
            {{ $year }}
        </a>
    @endforeach
</div>

<!-- Volumes -->
<div class="space-y-8">
    @forelse($volumes as $volume)
        <div class="bg-white rounded-lg shadow-md overflow-hidden">
            <!-- Volume Header -->
            <div class="bg-gradient-to-r from-blue-900 to-blue-800 text-white p-6">
                <a href="/volumes/{{ $volume->id }}" class="text-3xl font-bold hover:text-blue-100 transition inline-block">
                    Volume {{ $volume->volume_number }}
                </a>
                <p class="text-blue-100 mt-2">Year: {{ $volume->year }} • {{ $volume->issues->count() }} Issue{{ $volume->issues->count() != 1 ? 's' : '' }} • {{ $volume->articles()->whereRaw('is_published IS TRUE')->count() }} Article{{ $volume->articles()->whereRaw('is_published IS TRUE')->count() != 1 ? 's' : '' }}</p>
            </div>

            <!-- Issues -->
            <div class="divide-y">
                <div class="p-6">
                    <p class="text-gray-600">
                        This volume contains {{ $volume->issues->count() }} issue{{ $volume->issues->count() != 1 ? 's' : '' }} with {{ $volume->articles()->whereRaw('is_published IS TRUE')->count() }} published article{{ $volume->articles()->whereRaw('is_published IS TRUE')->count() != 1 ? 's' : '' }}.
                    </p>
                    <a href="/volumes/{{ $volume->id }}" class="inline-block mt-4 text-blue-900 font-semibold hover:text-blue-700 transition">
                        View Volume Details →
                    </a>
                </div>
            </div>
        </div>
    @empty
        <div class="bg-yellow-50 border border-yellow-200 rounded-lg p-8 text-center">
            <p class="text-yellow-800 font-semibold">No volumes or issues found.</p>
        </div>
    @endforelse
</div>

<!-- Statistics -->
<div class="grid grid-cols-1 md:grid-cols-3 gap-6 mt-12">
    <div class="bg-white rounded-lg shadow-md p-6 text-center">
        <div class="text-4xl font-bold text-blue-900 mb-2">{{ $totalVolumes }}</div>
        <p class="text-gray-600">Total Volumes</p>
    </div>
    <div class="bg-white rounded-lg shadow-md p-6 text-center">
        <div class="text-4xl font-bold text-blue-900 mb-2">{{ $totalIssues }}</div>
        <p class="text-gray-600">Total Issues</p>
    </div>
    <div class="bg-white rounded-lg shadow-md p-6 text-center">
        <div class="text-4xl font-bold text-blue-900 mb-2">{{ $totalArticles }}</div>
        <p class="text-gray-600">Total Articles</p>
    </div>
</div>
@endsection
