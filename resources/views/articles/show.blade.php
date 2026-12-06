@extends('layouts.app')

@section('title', $article->title . ' - NDU Law Journal')

@section('content')
<div class="grid grid-cols-1 lg:grid-cols-3 gap-8">
    <!-- Main Content -->
    <div class="lg:col-span-2">
        <!-- Article Header -->
        <div class="bg-white rounded-lg shadow-md p-8 mb-6">
            <div class="mb-6">
                <span class="bg-blue-100 text-blue-900 px-3 py-1 rounded-full text-sm font-semibold">
                    Volume {{ $article->issue->volume->volume_number }}, Issue {{ $article->issue->issue_number }}
                </span>
            </div>

            <h1 class="text-4xl font-bold text-gray-900 mb-4">{{ $article->title }}</h1>

            <div class="prose prose-sm max-w-none mb-6">
                <h3 class="font-semibold text-lg mt-0 mb-3">Authors</h3>
                <p class="text-gray-700 mb-0">
                    @foreach($article->getAuthorsArray() as $author)
                        <span>{{ $author }}</span>
                        @if(!$loop->last)<span>, </span>@endif
                    @endforeach
                </p>
            </div>

            <div class="grid grid-cols-2 gap-4 mb-6 pb-6 border-b">
                <div>
                    <p class="text-sm text-gray-600">Institution</p>
                    <p class="font-semibold text-gray-900">{{ $article->institution }}</p>
                </div>
            </div>

            <!-- Download Button -->
            <form method="POST" action="{{ route('articles.download', $article) }}" class="mb-6">
                @csrf
                <button type="submit" class="w-full px-6 py-3 bg-blue-900 text-white font-semibold rounded-lg hover:bg-blue-800 transition flex items-center justify-center space-x-2">
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 16v2a2 2 0 002 2h12a2 2 0 002-2v-2m-4-4l-4 4m0 0l-4-4m4 4V4"></path>
                    </svg>
                    <span>Download PDF</span>
                </button>
            </form>

            @if(session('error'))
                <div class="bg-red-50 border border-red-200 rounded-lg p-4 mb-6 text-red-700">
                    {{ session('error') }}
                    @if(!Auth::check())
                        <a href="/register" class="block mt-2 text-red-900 font-semibold hover:underline">
                            Register for unlimited downloads →
                        </a>
                    @endif
                </div>
            @endif
        </div>

        <!-- Volume Preliminaries & Page-1 Preview -->
        @php
            $hasCover = $article->issue->volume->preliminary
                && $article->issue->volume->preliminary->cover_page
                && isset($article->issue->volume->preliminary->cover_page['file']);
            $hasPreview = ! empty($article->preview_path);
            $isPdfPreview = $hasPreview && \Illuminate\Support\Str::endsWith(strtolower($article->preview_path), '.pdf');
        @endphp

        @if($hasCover || $hasPreview)
            <div class="bg-white rounded-lg shadow-md mb-6 overflow-hidden">
                <div class="grid grid-cols-1 {{ ($hasCover && $hasPreview) ? 'md:grid-cols-2' : '' }} gap-0">
                    <!-- Cover Page -->
                    @if($hasCover)
                        <div class="flex flex-col bg-gray-100" style="height: 500px;">
                            <img src="{{ route('storage.preliminaries', ['path' => $article->issue->volume->preliminary->cover_page['file']]) }}"
                                 alt="Volume {{ $article->issue->volume->volume_number }} Cover"
                                 class="w-full h-full object-contain">
                        </div>
                    @endif

                    <!-- Safe First-Page Preview (Image or 1-page PDF) -->
                    @if($hasPreview)
                        @if($isPdfPreview)
                            <div class="flex flex-col bg-gray-50" style="height: 600px;">
                                <div id="pdf-container-{{ $article->id }}" class="w-full h-full flex items-center justify-center overflow-hidden">
                                    <canvas id="pdf-canvas-{{ $article->id }}" class="w-full h-auto"></canvas>
                                </div>
                            </div>
                        @else
                            <div class="flex flex-col bg-gray-50" style="height: 500px;">
                                <img src="{{ route('storage.previews', ['path' => $article->preview_path]) }}"
                                     alt="First page preview of {{ $article->title }}"
                                     class="w-full h-full object-contain">
                            </div>
                        @endif
                    @endif
                </div>
            </div>
        @endif
        <div class="bg-white rounded-lg shadow-md p-8 mb-6">
            <h2 class="text-2xl font-bold text-gray-900 mb-4">Abstract</h2>
            <div class="prose prose-sm max-w-none text-gray-700">
                {!! $article->abstract !!}
            </div>
        </div>

        <!-- Keywords -->
        @if($article->getKeywordsArray())
            <div class="bg-white rounded-lg shadow-md p-8 mb-6">
                <h3 class="text-lg font-bold text-gray-900 mb-4">Keywords</h3>
                <div class="flex flex-wrap gap-2">
                    @foreach($article->getKeywordsArray() as $keyword)
                        <a href="/search?q={{ urlencode($keyword) }}" class="px-3 py-1 bg-blue-100 text-blue-900 rounded-full text-sm hover:bg-blue-200 transition">
                            {{ $keyword }}
                        </a>
                    @endforeach
                </div>
            </div>
        @endif

        <!-- Citation -->
        <div class="bg-gray-50 rounded-lg border border-gray-200 p-8 mb-6">
            <h3 class="text-lg font-bold text-gray-900 mb-4">Citation</h3>
            @php
                $authorsArray = $article->getAuthorsArray();
                $authorsCount = count($authorsArray);
                
                if ($authorsCount === 1) {
                    $authors = $authorsArray[0];
                } elseif ($authorsCount === 2) {
                    $authors = $authorsArray[0] . ' & ' . $authorsArray[1];
                } else {
                    $authors = implode(', ', $authorsArray);
                }

                $year = ($article->published_at ?? $article->issue->publication_date ?? $article->created_at)->format('Y');
                $title = "'{$article->title}'";
                $volIssue = $article->issue->volume->volume_number . '(' . $article->issue->issue_number . ')';
                $journalPlain = 'Niger Delta University Law Journal';
                $journalHtml = '<i>Niger Delta University Law Journal</i>';
                $pages = ($article->page_start && $article->page_end) ? $article->page_start . '-' . $article->page_end : '';
                
                $citationPlain = "{$authors}, {$title} [{$year}] {$volIssue} {$journalPlain}" . ($pages ? " {$pages}" : "");
                $citationHtml = "{$authors}, {$title} [{$year}] {$volIssue} {$journalHtml}" . ($pages ? " {$pages}" : "");
            @endphp
            <p class="font-mono text-sm text-gray-700 p-4 bg-white rounded border border-gray-200 overflow-x-auto">
                {!! $citationHtml !!}.
            </p>
            <button onclick="navigator.clipboard.writeText('{{ addslashes($citationPlain) }}.')" class="mt-4 px-4 py-2 bg-blue-900 text-white text-sm font-semibold rounded hover:bg-blue-800 transition">
                Copy Citation
            </button>
        </div>

        <!-- Related Articles -->
        @if($relatedArticles->count())
            <div class="bg-white rounded-lg shadow-md p-8">
                <h3 class="text-lg font-bold text-gray-900 mb-4">Related Articles from This Issue</h3>
                <div class="space-y-4">
                    @foreach($relatedArticles as $related)
                        <div class="border-l-4 border-blue-900 pl-4 pb-4">
                            <a href="/articles/{{ $related->id }}" class="text-blue-900 font-semibold hover:text-blue-700">
                                {{ $related->title }}
                            </a>
                            <p class="text-sm text-gray-600 mt-1">
                                {{ implode(', ', array_slice($related->getAuthorsArray(), 0, 2)) }}
                                @if(count($related->getAuthorsArray()) > 2)
                                    et al.
                                @endif
                            </p>
                        </div>
                    @endforeach
                </div>
            </div>
        @endif
    </div>

    <!-- Sidebar -->
    <div class="lg:col-span-1">
        <!-- Download Stats -->
        <div class="bg-blue-50 border-2 border-blue-900 rounded-lg p-6 mb-6">
            <p class="text-gray-600 text-sm">Total Downloads</p>
            <p class="text-4xl font-bold text-blue-900">{{ $article->download_count }}</p>
        </div>

        <!-- Issue Info -->
        <div class="bg-white rounded-lg shadow-md p-6 mb-6">
            <h4 class="font-bold text-gray-900 mb-4">Issue Information</h4>
            <dl class="space-y-3 text-sm">
                <div>
                    <dt class="text-gray-600">Volume</dt>
                    <dd class="font-semibold text-gray-900">{{ $article->issue->volume->volume_number }}</dd>
                </div>
                <div>
                    <dt class="text-gray-600">Issue</dt>
                    <dd class="font-semibold text-gray-900">{{ $article->issue->issue_number }}</dd>
                </div>
                <div>
                    <dt class="text-gray-600">Year</dt>
                    <dd class="font-semibold text-gray-900">{{ $article->issue->volume->year }}</dd>
                </div>
                <div>
                    <dt class="text-gray-600">Publication Date</dt>
                    <dd class="font-semibold text-gray-900">{{ $article->issue->publication_date->format('F d, Y') }}</dd>
                </div>
            </dl>
            <a href="/archives" class="block mt-4 text-center px-4 py-2 bg-gray-100 text-gray-900 rounded hover:bg-gray-200 transition text-sm font-semibold">
                Browse Issue
            </a>
        </div>
    </div>
</div>

@if(! empty($article->preview_path) && \Illuminate\Support\Str::endsWith(strtolower($article->preview_path), '.pdf'))
<!-- PDF.js: render single-page preview PDF into canvas -->
<script src="https://cdnjs.cloudflare.com/ajax/libs/pdf.js/2.14.305/pdf.min.js"></script>
<script>
    document.addEventListener('DOMContentLoaded', function () {
        if (window.pdfjsLib) {
            pdfjsLib.GlobalWorkerOptions.workerSrc = 'https://cdnjs.cloudflare.com/ajax/libs/pdf.js/2.14.305/pdf.worker.min.js';
        }

        const canvasId = 'pdf-canvas-{{ $article->id }}';
        const containerId = 'pdf-container-{{ $article->id }}';
        const canvas = document.getElementById(canvasId);
        const container = document.getElementById(containerId);
        if (!canvas || !container) return;

        const url = {!! json_encode(route('storage.previews', ['path' => $article->preview_path])) !!};

        let pdfDoc = null;
        let currentRenderTask = null;

        const clearCanvas = (ctx) => {
            try { ctx.setTransform(1, 0, 0, 1, 0, 0); } catch (e) {}
            ctx.clearRect(0, 0, canvas.width, canvas.height);
        };

        const loadPdf = async () => {
            try {
                if (!pdfDoc) {
                    const loadingTask = pdfjsLib.getDocument(url);
                    pdfDoc = await loadingTask.promise;
                }

                const page = await pdfDoc.getPage(1);

                // compute CSS scale to fit container width
                const unscaledViewport = page.getViewport({ scale: 1 });
                const containerWidth = container.clientWidth || container.offsetWidth;
                const cssScale = containerWidth / unscaledViewport.width;

                // Render at a fixed high multiplier (3x) for crisp document-quality output
                const renderMultiplier = 3;
                const finalScale = cssScale * renderMultiplier;
                const renderViewport = page.getViewport({ scale: finalScale });

                const ctx = canvas.getContext('2d');
                try {
                    ctx.imageSmoothingEnabled = false;
                    if ('imageSmoothingQuality' in ctx) ctx.imageSmoothingQuality = 'high';
                } catch (e) { /* ignore if unsupported */ }

                if (currentRenderTask && currentRenderTask.cancel) {
                    try { currentRenderTask.cancel(); } catch (e) { /* ignore */ }
                    currentRenderTask = null;
                }

                canvas.width = Math.round(renderViewport.width);
                canvas.height = Math.round(renderViewport.height);
                canvas.style.width = '100%';
                canvas.style.height = '100%';

                clearCanvas(ctx);
                ctx.setTransform(1, 0, 0, 1, 0, 0);

                const renderContext = {
                    canvasContext: ctx,
                    viewport: renderViewport,
                };

                currentRenderTask = page.render(renderContext);
                await currentRenderTask.promise;
                currentRenderTask = null;
            } catch (err) {
                if (err && (err.name === 'RenderingCancelledException' || String(err).toLowerCase().includes('cancel'))) return;
                console.error('Failed to render PDF preview', err);
            }
        };

        loadPdf();

        window.addEventListener('resize', () => {
            clearTimeout(window.__pdfRenderTimer);
            window.__pdfRenderTimer = setTimeout(loadPdf, 200);
        });
    });
</script>
@endif

@endsection
