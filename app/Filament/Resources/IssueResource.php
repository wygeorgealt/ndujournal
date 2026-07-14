<?php

namespace App\Filament\Resources;

use App\Filament\Resources\IssueResource\Pages;
use App\Models\Issue;
use Filament\Forms;
use Filament\Forms\Components\DatePicker;
use Filament\Schemas\Components\Grid;
use Filament\Schemas\Components\Section;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\TextInput;
use Filament\Forms\Components\Toggle;
use Filament\Schemas\Schema;
use Filament\Resources\Resource;
use Filament\Tables;
use Filament\Actions\Action;
use Filament\Actions\BulkActionGroup;
use Filament\Actions\DeleteBulkAction;
use Filament\Tables\Columns\IconColumn;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Filters\Filter;
use Filament\Tables\Table;

class IssueResource extends Resource
{
    protected static ?string $model = Issue::class;

    public static function form(Schema $schema): Schema
    {
        return $schema
            ->schema([
                Section::make('Issue Information')
                    ->schema([
                        Grid::make(2)
                            ->schema([
                                Select::make('volume_id')
                                    ->relationship('volume', 'volume_number')
                                    ->getOptionLabelFromRecordUsing(fn($record) => "Volume {$record->volume_number} ({$record->year})")
                                    ->required(),
                                TextInput::make('issue_number')
                                    ->label('Issue Number')
                                    ->numeric()
                                    ->required(),
                                DatePicker::make('publication_date')
                                    ->required(),
                                Toggle::make('is_current')
                                    ->label('Mark as Current Issue')
                                    ->helperText('Only one issue can be current'),
                            ]),
                    ]),
            ]);
    }

    public static function table(Table $table): Table
    {
        return $table
            ->columns([
                TextColumn::make('volume.volume_number')
                    ->label('Volume')
                    ->sortable()
                    ->searchable(),
                TextColumn::make('issue_number')
                    ->label('Issue')
                    ->sortable(),
                TextColumn::make('publication_date')
                    ->date('M d, Y')
                    ->sortable(),
                IconColumn::make('is_current')
                    ->boolean()
                    ->label('Current'),
                TextColumn::make('articles_count')
                    ->label('Articles')
                    ->counts('articles'),
            ])
            ->filters([
                Filter::make('is_current')
                    ->query(fn($query) => $query->whereRaw('is_current IS TRUE')),
            ])
            ->actions([
                Action::make('edit')
                    ->label('Edit')
                    ->icon('heroicon-m-pencil-square')
                    ->url(fn(Issue $record) => IssueResource::getUrl('edit', ['record' => $record])),
                Action::make('delete')
                    ->label('Delete')
                    ->icon('heroicon-m-trash')
                    ->color('danger')
                    ->requiresConfirmation()
                    ->action(fn(Issue $record) => $record->delete()),
            ])
            ->bulkActions([
                BulkActionGroup::make([
                    DeleteBulkAction::make(),
                ]),
            ]);
    }

    public static function getRelations(): array
    {
        return [
            //
        ];
    }

    public static function getPages(): array
    {
        return [
            'index' => Pages\ListIssues::route('/'),
            'create' => Pages\CreateIssue::route('/create'),
            'edit' => Pages\EditIssue::route('/{record}/edit'),
        ];
    }
}
