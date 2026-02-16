<?php

namespace App\Filament\Admin\Resources;

use App\Filament\Admin\Resources\CategoryResource\Pages;
use App\Models\Category;
use Filament\Forms;
use Filament\Forms\Form;
use Filament\Resources\Resource;
use Filament\Tables;
use Filament\Tables\Table;
use Illuminate\Support\Str;

class CategoryResource extends Resource
{
    protected static ?string $model = Category::class;

    protected static ?string $navigationIcon = 'heroicon-o-squares-2x2';

    protected static ?string $navigationGroup = 'Shop Management';

    protected static ?int $navigationSort = 1;

    public static function form(Form $form): Form
    {
        return $form
            ->schema([
                Forms\Components\Section::make('Category Information')
                    ->schema([
                        Forms\Components\Select::make('parent_id')
                            ->label('Parent Category')
                            ->options(function ($record) {
                                $query = Category::query()->whereNull('parent_id');
                                if ($record) {
                                    $query->where('id', '!=', $record->id);
                                }
                                return $query->pluck('name', 'id');
                            })
                            ->placeholder('None (Top Level)')
                            ->searchable()
                            ->preload(),

                        Forms\Components\TextInput::make('name')
                            ->required()
                            ->maxLength(255)
                            ->live(onBlur: true)
                            ->afterStateUpdated(function (string $operation, $state, Forms\Set $set) {
                                if ($operation !== 'create') {
                                    return;
                                }
                                $set('slug', Str::slug($state));
                            }),

                        Forms\Components\TextInput::make('slug')
                            ->required()
                            ->maxLength(255)
                            ->unique(ignoreRecord: true)
                            ->helperText('URL-friendly name (auto-generated)'),

                        Forms\Components\Placeholder::make('current_image_preview')
                            ->label('Current Image')
                            ->content(function ($record): \Illuminate\Support\HtmlString {
                                if ($record && $record->image) {
                                    $url = asset('storage/' . $record->image);
                                    return new \Illuminate\Support\HtmlString(
                                        '<img src="' . $url . '" alt="Category Image" class="w-32 h-32 object-cover rounded-lg border border-gray-200 dark:border-gray-700">'
                                    );
                                }
                                return new \Illuminate\Support\HtmlString('<span class="text-gray-500">No image uploaded</span>');
                            })
                            ->visibleOn(['edit', 'view'])
                            ->columnSpanFull(),

                        Forms\Components\FileUpload::make('image')
                            ->label(fn (string $context): string => $context === 'create' ? 'Image' : 'Upload New Image')
                            ->image()
                            ->disk('public')
                            ->directory('categories')
                            ->visibility('public')
                            ->maxSize(5120)
                            ->helperText('Max 5MB. Recommended: 400x400px')
                            ->hiddenOn('view')
                            ->formatStateUsing(fn (string $context, $state) => $context === 'edit' ? null : $state)
                            ->dehydrated(fn ($state) => filled($state))
                            ->columnSpanFull(),

                        Forms\Components\Textarea::make('description')
                            ->rows(3)
                            ->maxLength(1000)
                            ->columnSpanFull(),

                        Forms\Components\TextInput::make('display_order')
                            ->numeric()
                            ->default(0)
                            ->helperText('Lower numbers appear first'),

                        Forms\Components\Toggle::make('is_active')
                            ->label('Active')
                            ->default(true)
                            ->helperText('Inactive categories will not be shown'),
                    ])
                    ->columns(2),
            ]);
    }

    public static function table(Table $table): Table
    {
        return $table
            ->columns([
                Tables\Columns\TextColumn::make('full_path')
                    ->label('Category')
                    ->searchable(['name'])
                    ->sortable(['name'])
                    ->description(fn (Category $record): ?string => $record->parent ? 'Sub-category' : null),

                Tables\Columns\TextColumn::make('slug')
                    ->searchable()
                    ->toggleable(isToggledHiddenByDefault: true),

                Tables\Columns\ImageColumn::make('image')
                    ->circular()
                    ->defaultImageUrl(fn () => 'https://via.placeholder.com/40')
                    ->toggleable(),

                Tables\Columns\TextColumn::make('products_count')
                    ->counts('products')
                    ->label('Products')
                    ->sortable(),

                Tables\Columns\TextColumn::make('children_count')
                    ->counts('children')
                    ->label('Sub-categories')
                    ->sortable(),

                Tables\Columns\TextColumn::make('display_order')
                    ->sortable()
                    ->toggleable(),

                Tables\Columns\IconColumn::make('is_active')
                    ->boolean()
                    ->label('Active'),

                Tables\Columns\TextColumn::make('created_at')
                    ->dateTime()
                    ->sortable()
                    ->toggleable(isToggledHiddenByDefault: true),
            ])
            ->defaultSort('display_order')
            ->filters([
                Tables\Filters\TernaryFilter::make('is_active')
                    ->label('Active Status'),

                Tables\Filters\Filter::make('parent_categories')
                    ->label('Parent Categories Only')
                    ->query(fn ($query) => $query->whereNull('parent_id')),

                Tables\Filters\Filter::make('sub_categories')
                    ->label('Sub-categories Only')
                    ->query(fn ($query) => $query->whereNotNull('parent_id')),
            ])
            ->actions([
                Tables\Actions\EditAction::make(),
                Tables\Actions\DeleteAction::make()
                    ->hidden(fn (Category $record) => $record->products()->exists())
                    ->before(function (Category $record) {
                        // Move sub-categories to top level before deleting
                        $record->children()->update(['parent_id' => null]);
                    }),
                Tables\Actions\Action::make('cannotDelete')
                    ->label('Cannot Delete')
                    ->icon('heroicon-o-exclamation-triangle')
                    ->color('danger')
                    ->disabled()
                    ->tooltip('This category has products. Move or delete products first.')
                    ->visible(fn (Category $record) => $record->products()->exists()),
            ])
            ->bulkActions([
                Tables\Actions\BulkActionGroup::make([
                    Tables\Actions\DeleteBulkAction::make(),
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
            'index' => Pages\ListCategories::route('/'),
            'create' => Pages\CreateCategory::route('/create'),
            'edit' => Pages\EditCategory::route('/{record}/edit'),
        ];
    }
}
