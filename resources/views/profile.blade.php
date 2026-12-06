@extends('layouts.app')

@section('title', 'My Profile - NDU Law Journal')

@section('content')
<div class="grid grid-cols-1 lg:grid-cols-3 gap-8">
    <!-- Profile Info -->
    <div class="lg:col-span-1">
        <div class="bg-white rounded-lg shadow-md p-6">
            <div class="text-center mb-6">
                <div class="w-16 h-16 bg-blue-900 rounded-full mx-auto flex items-center justify-center text-white text-2xl font-bold mb-4">
                    {{ substr(Auth::user()->name, 0, 1) }}
                </div>
                <h2 class="text-2xl font-bold text-gray-900">{{ Auth::user()->name }}</h2>
                <p class="text-gray-600">{{ Auth::user()->email }}</p>
                @if(Auth::user()->institution)
                    <p class="text-sm text-gray-600 mt-2">{{ Auth::user()->institution }}</p>
                @endif
            </div>

            <form method="POST" action="{{ route('logout') }}" class="w-full">
                @csrf
                <button type="submit" class="w-full px-4 py-2 bg-red-600 text-white rounded hover:bg-red-700 transition font-semibold">
                    Logout
                </button>
            </form>

            <a href="{{ route('profile.edit') }}" class="block w-full mt-2 px-4 py-2 bg-blue-900 text-white rounded hover:bg-blue-800 transition font-semibold text-center">
                Edit Profile
            </a>
        </div>

        <!-- Stats -->
        <div class="bg-white rounded-lg shadow-md p-6 mt-6">
            <h3 class="font-bold text-gray-900 mb-4">My Statistics</h3>
            <dl class="space-y-4">
                <div class="flex justify-between items-center">
                    <dt class="text-gray-600">Total Downloads</dt>
                    <dd class="text-2xl font-bold text-blue-900">{{ $totalDownloads }}</dd>
                </div>
                <div class="flex justify-between items-center">
                    <dt class="text-gray-600">Articles Downloaded</dt>
                    <dd class="text-2xl font-bold text-blue-900">{{ $uniqueArticles }}</dd>
                </div>
            </dl>
        </div>
    </div>

    <!-- Download History -->
    <div class="lg:col-span-2">
        <div class="bg-white rounded-lg shadow-md p-6">
            <h3 class="text-2xl font-bold text-gray-900 mb-6">Download History</h3>

            @if($downloads->count())
                <div class="overflow-x-auto">
                    <table class="w-full">
                        <thead class="border-b-2 border-gray-300">
                            <tr>
                                <th class="text-left py-3 px-4 font-semibold text-gray-900">Article</th>
                                <th class="text-left py-3 px-4 font-semibold text-gray-900">Volume/Issue</th>
                                <th class="text-left py-3 px-4 font-semibold text-gray-900">Downloaded</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach($downloads as $download)
                                <tr class="border-b border-gray-200 hover:bg-gray-50">
                                    <td class="py-3 px-4">
                                        @if($download->article)
                                            <a href="/articles/{{ $download->article->id }}" class="text-blue-900 hover:text-blue-700 font-semibold">
                                                {{ $download->article->title }}
                                            </a>
                                        @else
                                            <span class="text-gray-500 italic">Article no longer available</span>
                                        @endif
                                    </td>
                                    <td class="py-3 px-4 text-sm text-gray-600">
                                        @if($download->article && $download->article->issue)
                                            Vol {{ $download->article->issue->volume->volume_number }},
                                            Issue {{ $download->article->issue->issue_number }}
                                        @else
                                            —
                                        @endif
                                    </td>
                                    <td class="py-3 px-4 text-sm text-gray-600">
                                        {{ $download->downloaded_at->format('M d, Y H:i') }}
                                    </td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>

                <!-- Pagination -->
                <div class="mt-6">
                    {{ $downloads->links() }}
                </div>
            @else
                <div class="bg-blue-50 border border-blue-200 rounded-lg p-6 text-center">
                    <p class="text-blue-900 font-semibold">No downloads yet.</p>
                    <p class="text-gray-600 text-sm mt-2">
                        Visit the <a href="/archives" class="text-blue-900 font-semibold hover:text-blue-700">archives</a> to start downloading articles.
                    </p>
                </div>
            @endif
        </div>
    </div>
</div>
@endsection
