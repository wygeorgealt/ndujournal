<?php

namespace App\Filament\Resources;

use App\Filament\Resources\ArticleResource\Pages;
use App\Models\Article;
use Filament\Forms;
use Filament\Forms\Components\FileUpload;
use Filament\Schemas\Components\Grid;
use Filament\Forms\Components\RichEditor;
use Filament\Schemas\Components\Section;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\TagsInput;
use Filament\Forms\Components\TextInput;
use Filament\Forms\Components\Toggle;
use Filament\Schemas\Schema;
use Filament\Resources\Resource;
use Filament\Tables;
use Filament\Actions\Action;
use Filament\Actions\BulkActionGroup;
use Filament\Actions\DeleteBulkAction;
use Filament\Actions\BulkAction;
use Filament\Tables\Columns\IconColumn;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Filters\Filter;
use Filament\Tables\Filters\SelectFilter;
use Filament\Tables\Table;

class ArticleResource extends Resource
{
    protected static ?string $model = Article::class;

    public static function form(Schema $schema): Schema
    {
        return $schema
            ->schema([
                Section::make('Basic Information')
                    ->schema([
                        TextInput::make('title')
                            ->required()
                            ->maxLength(255),
                        TextInput::make('institution')
                            ->required()
                            ->maxLength(255),
                        TextInput::make('author_email')
                            ->label('Author Email')
                            ->email()
                            ->maxLength(255),
                    ]),

                Section::make('Authors & Keywords')
                    ->schema([
                        TagsInput::make('authors')
                            ->label('Authors')
                            ->required(),
                        TagsInput::make('keywords')
                            ->label('Keywords'),
                    ]),

                Section::make('Article Content')
                    ->schema([
                        RichEditor::make('abstract')
                            ->required()
                            ->columnSpanFull(),
                    ]),

                Section::make('Publication')
                    ->schema([
                        Select::make('issue_id')
                            ->relationship('issue', 'issue_number')
                            ->getOptionLabelFromRecordUsing(fn($record) => "Vol {$record->volume->volume_number} - Issue {$record->issue_number} ({$record->publication_date->format('M Y')})")
                            ->required(),
                        Grid::make(2)
                            ->schema([
                                TextInput::make('page_start')
                                    ->label('Start Page')
                                    ->numeric(),
                                TextInput::make('page_end')
                                    ->label('End Page')
                                    ->numeric(),
                            ]),
                        Toggle::make('is_published')
                            ->label('Published')
                            ->default(false),
                    ]),

                Section::make('PDF & Preview Files')
                    ->schema([
                        FileUpload::make('pdf_path')
                            ->disk('r2')
                            ->visibility('private')
                            ->directory('articles')
                            ->acceptedFileTypes(['application/pdf'])
                            ->maxSize(20480) // 20MB
                            ->label('Full Article PDF (Max 20MB)'),
                        FileUpload::make('preview_path')
                            ->disk('r2')
                            ->visibility('private')
                            ->directory('previews')
                            ->acceptedFileTypes(['image/png', 'image/jpeg', 'image/webp', 'application/pdf'])
                            ->maxSize(5120) // 5MB
                            ->label('Page-1 Preview (Image or 1-page PDF, Max 5MB)'),
                    ]),

            ]);
    }

    public static function table(Table $table): Table
    {
        return $table
            ->columns([
                TextColumn::make('title')
                    ->searchable()
                    ->limit(50),
                TextColumn::make('issue.volume.volume_number')
                    ->label('Volume'),
                TextColumn::make('issue.issue_number')
                    ->label('Issue'),
                TextColumn::make('authors')
                    ->label('Authors')
                    ->formatStateUsing(function ($state) {
                        if (is_array($state)) {
                            $authors = $state;
                        } else {
                            $decoded = json_decode((string) $state, true);
                            $authors = is_array($decoded)
                                ? $decoded
                                : array_filter(array_map('trim', explode(',', (string) $state)));
                        }
                        return implode(', ', array_slice($authors, 0, 2)) . (count($authors) > 2 ? '...' : '');
                    })
                    ->limit(40),
                TextColumn::make('download_count')
                    ->label('Downloads')
                    ->sortable(),
                IconColumn::make('is_published')
                    ->boolean()
                    ->label('Published'),
            ])
            ->filters([
                SelectFilter::make('issue_id')
                    ->relationship('issue', 'issue_number')
                    ->label('Issue'),
                Filter::make('is_published')
                    ->query(fn($query) => $query->published())
                    ->label('Published Only'),
            ])
            ->actions([
                Action::make('edit')
                    ->label('Edit')
                    ->icon('heroicon-m-pencil-square')
                    ->url(fn(Article $record) => ArticleResource::getUrl('edit', ['record' => $record])),
                Action::make('delete')
                    ->label('Delete')
                    ->icon('heroicon-m-trash')
                    ->color('danger')
                    ->requiresConfirmation()
                    ->action(fn(Article $record) => $record->delete()),
                Action::make('publish')
                    ->label('Publish')
                    ->icon('heroicon-m-check')
                    ->hidden(fn(Article $record) => $record->is_published)
                    ->action(fn(Article $record) => $record->update([
                        'is_published' => true,
                        'published_at' => now(),
                    ]))
                    ->requiresConfirmation(),
                Action::make('unpublish')
                    ->label('Unpublish')
                    ->icon('heroicon-m-x-mark')
                    ->hidden(fn(Article $record) => !$record->is_published)
                    ->action(fn(Article $record) => $record->update([
                        'is_published' => false,
                        'published_at' => null,
                    ]))
                    ->requiresConfirmation(),
            ])
            ->bulkActions([
                BulkActionGroup::make([
                    BulkAction::make('publish')
                        ->label('Publish Selected')
                        ->icon('heroicon-m-check')
                        ->action(fn($records) => $records->each->update([
                            'is_published' => true,
                            'published_at' => now(),
                        ]))
                        ->requiresConfirmation(),
                    BulkAction::make('unpublish')
                        ->label('Unpublish Selected')
                        ->icon('heroicon-m-x-mark')
                        ->action(fn($records) => $records->each->update([
                            'is_published' => false,
                            'published_at' => null,
                        ]))
                        ->requiresConfirmation(),
                    DeleteBulkAction::make(),
                ]),
            ])
            ->defaultSort('created_at', 'desc');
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
            'index' => Pages\ListArticles::route('/'),
            'create' => Pages\CreateArticle::route('/create'),
            'edit' => Pages\EditArticle::route('/{record}/edit'),
        ];
    }
}
