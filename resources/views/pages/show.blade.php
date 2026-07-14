@extends('layouts.app')

@section('title', $page->title . ' - NDU Law Journal')

@section('content')
<div class="max-w-3xl mx-auto">
    <h1 class="text-4xl font-bold text-blue-900 mb-8">{{ $page->title }}</h1>
    
    <div class="bg-white rounded-lg shadow-md p-8">
        <div class="prose prose-sm max-w-none text-gray-700">
            {!! $page->content !!}
        </div>
    </div>
</div>
@endsection
