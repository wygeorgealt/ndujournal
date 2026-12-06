<?php

namespace App\Filament\Resources;

use App\Filament\Resources\PreliminaryResource\Pages;
use App\Models\Preliminary;
use Filament\Forms;
use Filament\Forms\Components\FileUpload;
use Filament\Schemas\Components\Grid;
use Filament\Forms\Components\Repeater;
use Filament\Forms\Components\RichEditor;
use App\Models\Article;
use Filament\Schemas\Components\Section;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\TextInput;
use Filament\Schemas\Schema;
use Filament\Resources\Resource;
use Filament\Tables;
use Filament\Actions\Action;
use Filament\Actions\BulkActionGroup;
use Filament\Actions\DeleteBulkAction;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Table;

class PreliminaryResource extends Resource
{
    protected static ?string $model = Preliminary::class;

    protected static ?string $navigationLabel = 'Volume Preliminaries';

    public static function form(Schema $schema): Schema
    {
        return $schema
            ->schema([
                Section::make('Volume')
                    ->schema([
                        Select::make('volume_id')
                            ->relationship('volume', 'volume_number')
                            ->getOptionLabelFromRecordUsing(fn($record) => "Volume {$record->volume_number} ({$record->year})")
                            ->required(),
                    ]),

                Section::make('Cover Page')
                    ->schema([
                        FileUpload::make('cover_page.file')
                            ->disk('r2')
                            ->visibility('private')
                            ->label('Cover Page File')
                            ->directory('preliminaries/covers')
                            ->acceptedFileTypes(['application/pdf', 'image/jpeg', 'image/png'])
                            ->maxSize(20480)
                            ->helperText('PDF or Image file (Max 20MB)'),
                        TextInput::make('cover_page.title')
                            ->label('Cover Page Title')
                            ->maxLength(255),
                    ]),

                Section::make('ISSN')
                    ->schema([
                        TextInput::make('issn.number')
                            ->label('ISSN Number')
                            ->maxLength(20),
                        TextInput::make('issn.print')
                            ->label('Print ISSN')
                            ->maxLength(20),
                        TextInput::make('issn.online')
                            ->label('Online ISSN')
                            ->maxLength(20),
                    ]),

                Section::make('Editorial Board')
                    ->schema([
                        RichEditor::make('editorial_board.content')
                            ->label('Editorial Board Members')
                            ->columnSpanFull(),
                        FileUpload::make('editorial_board.file')
                            ->disk('r2')
                            ->visibility('private')
                            ->label('Editorial Board File')
                            ->directory('preliminaries/editorial-board')
                            ->acceptedFileTypes(['application/pdf'])
                            ->maxSize(20480),
                    ]),

                Section::make('Editorial')
                    ->schema([
                        RichEditor::make('editorial.content')
                            ->label('Editorial Content')
                            ->columnSpanFull(),
                        FileUpload::make('editorial.file')
                            ->disk('r2')
                            ->visibility('private')
                            ->label('Editorial PDF')
                            ->directory('preliminaries/editorial')
                            ->acceptedFileTypes(['application/pdf'])
                            ->maxSize(20480),
                    ]),

                Section::make('Table of Contents')
                    ->schema([
                        Repeater::make('table_of_contents.items')
                            ->label('Table of Contents Items')
                            ->schema([
                                TextInput::make('title')
                                    ->label('Article Title')
                                    ->required()
                                    ->columnSpanFull(),
                                TextInput::make('authors')
                                    ->label('Authors')
                                    ->helperText('Comma-separated list of authors'),
                                TextInput::make('page_start')
                                    ->label('Start Page')
                                    ->numeric(),
                                TextInput::make('page_end')
                                    ->label('End Page')
                                    ->numeric(),
                                Select::make('article_id')
                                    ->label('Link to Article')
                                    ->options(function() {
                                        return Article::published()
                                            ->pluck('title', 'id')
                                            ->toArray();
                                    })
                                    ->helperText('Select an article to link this TOC entry to the article page'),
                            ])
                            ->columns(2)
                            ->collapsible()
                            ->columnSpanFull(),
                        FileUpload::make('table_of_contents.file')
                            ->disk('r2')
                            ->visibility('private')
                            ->label('Table of Contents PDF')
                            ->directory('preliminaries/toc')
                            ->acceptedFileTypes(['application/pdf'])
                            ->maxSize(20480),
                    ]),

                Section::make('Info Page')
                    ->schema([
                        RichEditor::make('info_page.content')
                            ->label('Info Page Content')
                            ->columnSpanFull(),
                        FileUpload::make('info_page.file')
                            ->disk('r2')
                            ->visibility('private')
                            ->label('Info Page PDF')
                            ->directory('preliminaries/info')
                            ->acceptedFileTypes(['application/pdf'])
                            ->maxSize(20480),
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
                TextColumn::make('volume.year')
                    ->label('Year')
                    ->sortable(),
                TextColumn::make('created_at')
                    ->dateTime('M d, Y')
                    ->sortable(),
            ])
            ->filters([
                //
            ])
            ->actions([
                Action::make('edit')
                    ->label('Edit')
                    ->icon('heroicon-m-pencil-square')
                    ->url(fn(Preliminary $record) => PreliminaryResource::getUrl('edit', ['record' => $record])),
                Action::make('delete')
                    ->label('Delete')
                    ->icon('heroicon-m-trash')
                    ->color('danger')
                    ->requiresConfirmation()
                    ->action(fn(Preliminary $record) => $record->delete()),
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
            'index' => Pages\ListPreliminaries::route('/'),
            'create' => Pages\CreatePreliminary::route('/create'),
            'edit' => Pages\EditPreliminary::route('/{record}/edit'),
        ];
    }
}
