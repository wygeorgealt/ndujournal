<?php

namespace App\Observers;

use App\Models\Article;
use App\Models\Preliminary;
use App\Models\Volume;
use Illuminate\Support\Facades\DB;

class ArticleObserver
{
    /**
     * Handle the Article "saved" event.
     * This covers both created and updated events.
     */
    public function saved(Article $article): void
    {
        if ($this->shouldUpdateToc($article)) {
            $this->updateVolumeToc($article);
        }
    }

    /**
     * Handle the Article "deleted" event.
     */
    public function deleted(Article $article): void
    {
        // Even if not published, removing it might affect page counts if we were counting it (but we are only counting published).
        // If it was published, we definitely need to allow update.
        // Since we can't easily check previous state here without fetching, let's just attempt update if we can find the volume.
        // But for deleted, $article->issue might be null if cascade? No, usually available in object.
        $this->updateVolumeToc($article);
    }

    protected function shouldUpdateToc(Article $article): bool
    {
        // Update if it is published.
        // Or if it WAS published and now is not (handled by saved checking current state? No, if it becomes unpublished, we need to remove it from TOC).
        // So effectively, we should run this logic whenever relevant fields change or validity changes.
        // For simplicity, whenever a published article is saved, or an article changes 'is_published' status.
        
        if ($article->wasChanged('is_published')) {
            return true;
        }

        if ($article->is_published) {
            return true;
        }
        
        // If it's not published and didn't change status (e.g. was draft, stayed draft), do nothing.
        // Wait, if it was published and we restricted it to draft? `wasChanged('is_published')` catches that.
        
        return false;
    }

    protected function updateVolumeToc(Article $article): void
    {
        // We need the volume.
        $article->loadMissing('issue.volume');
        $issue = $article->issue;
        
        if (! $issue || ! $issue->volume) {
            return;
        }

        $volume = $issue->volume;

        // Use a lock or transaction if possible, but for now simple execution.
        DB::transaction(function () use ($volume) {
            $this->recalculatePagesAndToc($volume);
        });
    }

    protected function recalculatePagesAndToc(Volume $volume): void
    {
        // 1. Get all published articles for this volume, ordered by Issue then ID (or created_at)
        // We need to order them logically.
        $articles = Article::query()
            ->whereHas('issue', function ($query) use ($volume) {
                $query->where('volume_id', $volume->id);
            })
            ->whereRaw('is_published IS TRUE')
            ->join('issues', 'articles.issue_id', '=', 'issues.id')
            ->orderBy('issues.issue_number') // Assuming issue_number is numeric/sortable
            ->orderBy('articles.id')
            ->select('articles.*') // Make sure to select article columns
            ->get();

        if ($articles->isEmpty()) {
            $this->updatePreliminaryToc($volume, []);
            return;
        }

        // 2. Calculate Pages
        $totalTargetPages = 150;
        $count = $articles->count();
        $pagesPerArticle = floor($totalTargetPages / $count);
        $remainder = $totalTargetPages % $count;

        $currentPage = 1;
        $tocItems = [];

        foreach ($articles as $index => $item) {
            // Distribute remainder one by one
            $length = $pagesPerArticle + ($index < $remainder ? 1 : 0);
            
            $start = $currentPage;
            $end = $start + $length - 1; // e.g. start 1, len 20 -> end 20. Next start 21.

            // 3. Update Article if changed
            if ($item->page_start !== $start || $item->page_end !== $end) {
                // Use quiet save to avoid infinite loop
                $item->page_start = $start;
                $item->page_end = $end;
                $item->saveQuietly();
            }

            // 4. Build TOC Data
            $tocItems[] = [
                'title' => $item->title,
                'authors' => is_array($item->authors) ? implode(', ', $item->authors) : $item->authors,
                'page_start' => $start,
                'page_end' => $end,
                'article_id' => $item->id,
            ];

            $currentPage = $end + 1;
        }

        $this->updatePreliminaryToc($volume, $tocItems);
    }

    protected function updatePreliminaryToc(Volume $volume, array $tocItems): void
    {
        $preliminary = Preliminary::firstOrCreate(
            ['volume_id' => $volume->id],
            ['table_of_contents' => ['items' => []]]
        );

        // Preserve existing file/other fields in 'table_of_contents' json if it has structure?
        // Looking at PreliminaryResource:
        // Repeater::make('table_of_contents.items')
        // FileUpload::make('table_of_contents.file')
        // So `table_of_contents` is a JSON object with keys 'items' and 'file'.
        
        $currentToc = $preliminary->table_of_contents ?? [];
        if (! is_array($currentToc)) {
            $currentToc = [];
        }

        // Update items only
        $currentToc['items'] = $tocItems;

        $preliminary->table_of_contents = $currentToc;
        $preliminary->save();
    }
}
