<?php

namespace App\Filament\Resources;

use App\Enums\KnowledgeBase\ArticleStatuses;
use App\Filament\Resources\ArticleResource\Pages\CreateArticle;
use App\Filament\Resources\ArticleResource\Pages\EditArticle;
use App\Filament\Resources\ArticleResource\Pages\ListArticles;
use App\Models\KnowledgeBase\Article;
use App\Models\KnowledgeBase\Category;
use Filament\Forms\Components\MarkdownEditor;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\TagsInput;
use Filament\Forms\Components\Textarea;
use Filament\Forms\Components\TextInput;
use Filament\Forms\Form;
use Filament\Resources\Resource;
use Filament\Tables\Actions\DeleteAction;
use Filament\Tables\Actions\EditAction;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Filters\SelectFilter;
use Filament\Tables\Table;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Support\Str;

class ArticleResource extends Resource
{
    protected static ?string $model = Article::class;

    protected static ?string $activeNavigationIcon = 'heroicon-s-document';

    protected static ?string $navigationGroup = 'Knowledge Base';

    protected static ?string $navigationIcon = 'heroicon-o-document';

    public static function form(Form $form): Form
    {
        return $form
            ->schema([
                Select::make('kb_category_id')
                    ->relationship('category', 'name')
                    ->required(),
                TextInput::make('title')
                    ->maxLength(128)
                    ->minLength(3)
                    ->required(),
                Textarea::make('summary')
                    ->maxLength(128)
                    ->rows(3),
                MarkdownEditor::make('content')
                    ->disableToolbarButtons(['attachFiles'])
                    ->required(),
                Select::make('status')
                    ->options(ArticleStatuses::class)
                    ->required(),
                TagsInput::make('tags')
                    ->extraAttributes(['class' => 'lowercase'])
                    ->helperText('To add the tag, press the Enter, Tab, or comma (,) keys. Each tag is limited to 32 characters only.')
                    ->nestedRecursiveRules(['max:32', 'min:2'])
                    ->nullable()
                    ->reorderable()
                    ->separator()
                    ->splitKeys([','])
                    ->suggestions(function () {
                        $tags = Article::all()->pluck('tags')
                            ->reduce(function (?string $carry, ?string $item): ?string {
                                if ($item) {
                                    $carry .= $item. ',';
                                }

                                return $carry;
                            });

                        $concatenated_tags = Str::of($tags)->explode(',')
                            ->unique()
                            ->sort()
                            ->values();

                        return $concatenated_tags;
                    }),
            ]);
    }

    public static function table(Table $table): Table
    {
        return $table
            ->columns([
                TextColumn::make('category.name')
                    ->label('Category')
                    ->searchable()
                    ->sortable(),
                TextColumn::make('title')
                    ->searchable()
                    ->sortable(),
                TextColumn::make('slug'),
                TextColumn::make('summary')
                    ->searchable()
                    ->sortable()
                    ->toggleable(isToggledHiddenByDefault: true)
                    ->words(5),
                TextColumn::make('content')
                    ->markdown()
                    ->searchable()
                    ->sortable()
                    ->toggleable(isToggledHiddenByDefault: true)
                    ->words(5),
                TextColumn::make('status')
                    ->badge(),
                TextColumn::make('tags')
                    ->searchable()
                    ->toggleable(isToggledHiddenByDefault: true),
            ])
            ->filters([
                SelectFilter::make('category')
                    ->options(Category::select(['id', 'name'])
                        ->get()
                        ->pluck('name', 'id')
                    )
                    ->query(function (Builder $query, array $data) {
                        // REF: https://v2.filamentphp.com/tricks/use-selectfilter-on-distant-relationships
                        if (!empty($data['value'])) {
                            return $query->whereHas('category',
                                fn (Builder $query) => $query->where('id', '=', (int) $data['value'])
                            );
                        }
                    }),
                SelectFilter::make('status')
                    ->options(ArticleStatuses::class),
            ])
            ->actions([
                DeleteAction::make(),
                EditAction::make(),
            ])
            ->bulkActions([
                //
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
            'index' => ListArticles::route('/'),
            'create' => CreateArticle::route('/create'),
            'edit' => EditArticle::route('/{record}/edit'),
        ];
    }
}
