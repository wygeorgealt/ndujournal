<?php

namespace App\Filament\Widgets;

use App\Models\Download;
use Filament\Widgets\TableWidget as BaseWidget;
use Illuminate\Database\Eloquent\Builder;

class LatestDownloads extends BaseWidget
{
    protected static ?int $sort = 2;

    protected int | string | array $columnSpan = 'full';

    public static function canView(): bool
    {
        return true;
    }

    protected function getTableQuery(): Builder
    {
        return Download::with(['article', 'user'])
            ->orderBy('downloaded_at', 'desc')
            ->limit(10);
    }

    protected function getTableColumns(): array
    {
        return [
            \Filament\Tables\Columns\TextColumn::make('article.title')
                ->label('Article')
                ->searchable()
                ->limit(50),
            \Filament\Tables\Columns\TextColumn::make('user.name')
                ->label('Downloaded by')
                ->default('Guest'),
            \Filament\Tables\Columns\TextColumn::make('ip_address')
                ->label('IP Address'),
            \Filament\Tables\Columns\TextColumn::make('downloaded_at')
                ->label('Date')
                ->dateTime('M d, Y H:i'),
        ];
    }
}
