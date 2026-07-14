<?php

namespace App\Filament\Widgets;

use App\Models\Article;
use App\Models\Download;
use App\Models\Issue;
use Filament\Widgets\StatsOverviewWidget as BaseWidget;
use Filament\Widgets\StatsOverviewWidget\Stat;

class DashboardOverview extends BaseWidget
{
    protected function getStats(): array
    {
        $currentIssue = Issue::whereRaw('is_current IS TRUE')->first();

        // Safe download count with fallback
        $downloadsToday = 0;
        try {
            $downloadsToday = Download::whereDate('downloaded_at', today())->count();
        } catch (\Exception $e) {
            $downloadsToday = 0;
        }

        return [
            Stat::make('Total Articles', Article::count())
                ->description('Published articles')
                ->descriptionIcon('heroicon-m-document-text')
                ->color('success'),
            Stat::make('Total Downloads', Download::count())
                ->description('All time downloads')
                ->descriptionIcon('heroicon-m-arrow-down-tray')
                ->color('info'),
            Stat::make('Downloads Today', $downloadsToday)
                ->description('Today only')
                ->descriptionIcon('heroicon-m-calendar')
                ->color('warning'),
            Stat::make('Current Issue', $currentIssue ? "Vol {$currentIssue->volume->volume_number}, Issue {$currentIssue->issue_number}" : 'Not set')
                ->description($currentIssue?->publication_date->format('M d, Y') ?? '')
                ->descriptionIcon('heroicon-m-book-open')
                ->color('primary'),
        ];
    }
}
