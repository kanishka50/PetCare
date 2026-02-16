<?php

namespace App\Filament\Admin\Resources;

use App\Filament\Admin\Resources\ReviewResource\Pages;
use App\Models\VetReview;
use Filament\Forms;
use Filament\Forms\Form;
use Filament\Resources\Resource;
use Filament\Tables;
use Filament\Tables\Table;
use Filament\Infolists;
use Filament\Infolists\Infolist;

class ReviewResource extends Resource
{
    protected static ?string $model = VetReview::class;

    protected static ?string $navigationIcon = 'heroicon-o-star';

    protected static ?string $navigationGroup = 'Clinic Management';

    protected static ?int $navigationSort = 3;

    protected static ?string $navigationLabel = 'Vet Reviews';

    protected static ?string $modelLabel = 'Vet Review';

    protected static ?string $pluralModelLabel = 'Vet Reviews';

    public static function form(Form $form): Form
    {
        return $form
            ->schema([
                Forms\Components\Section::make('Review Details')
                    ->schema([
                        Forms\Components\Toggle::make('is_reported')
                            ->label('Reported/Hidden')
                            ->helperText('Toggle on to hide this review from public display'),
                    ]),

                Forms\Components\Section::make('Vet Response')
                    ->schema([
                        Forms\Components\Textarea::make('vet_response')
                            ->label('Response from Veterinarian')
                            ->rows(4)
                            ->maxLength(1000)
                            ->placeholder('Enter a response to this review...'),
                    ])
                    ->description('Add or edit the veterinarian\'s response to this review'),
            ]);
    }

    public static function table(Table $table): Table
    {
        return $table
            ->columns([
                Tables\Columns\TextColumn::make('customer.name')
                    ->label('Customer')
                    ->searchable()
                    ->sortable(),

                Tables\Columns\TextColumn::make('vet.name')
                    ->label('Veterinarian')
                    ->formatStateUsing(fn ($state) => 'Dr. ' . $state)
                    ->searchable()
                    ->sortable(),

                Tables\Columns\TextColumn::make('rating')
                    ->sortable()
                    ->formatStateUsing(fn ($state) => str_repeat('★', $state) . str_repeat('☆', 5 - $state))
                    ->color(fn ($state) => match(true) {
                        $state >= 4 => 'success',
                        $state >= 3 => 'warning',
                        default => 'danger',
                    }),

                Tables\Columns\TextColumn::make('comment')
                    ->limit(40)
                    ->tooltip(fn ($record) => $record->comment),

                Tables\Columns\IconColumn::make('vet_response')
                    ->label('Has Response')
                    ->boolean()
                    ->getStateUsing(fn ($record) => $record->vet_response !== null),

                Tables\Columns\IconColumn::make('is_reported')
                    ->label('Reported')
                    ->boolean()
                    ->trueColor('danger')
                    ->falseColor('success'),

                Tables\Columns\TextColumn::make('created_at')
                    ->label('Date')
                    ->date()
                    ->sortable(),
            ])
            ->defaultSort('created_at', 'desc')
            ->filters([
                Tables\Filters\SelectFilter::make('rating')
                    ->options([
                        '5' => '5 Stars',
                        '4' => '4 Stars',
                        '3' => '3 Stars',
                        '2' => '2 Stars',
                        '1' => '1 Star',
                    ]),

                Tables\Filters\SelectFilter::make('vet_id')
                    ->label('Veterinarian')
                    ->relationship('vet', 'name'),

                Tables\Filters\TernaryFilter::make('is_reported')
                    ->label('Reported Status')
                    ->placeholder('All Reviews')
                    ->trueLabel('Reported Only')
                    ->falseLabel('Not Reported'),

                Tables\Filters\TernaryFilter::make('has_response')
                    ->label('Has Vet Response')
                    ->placeholder('All')
                    ->queries(
                        true: fn ($query) => $query->whereNotNull('vet_response'),
                        false: fn ($query) => $query->whereNull('vet_response'),
                    ),
            ])
            ->actions([
                Tables\Actions\ViewAction::make(),
                Tables\Actions\EditAction::make(),
                Tables\Actions\Action::make('toggleReported')
                    ->label(fn ($record) => $record->is_reported ? 'Unhide' : 'Hide')
                    ->icon(fn ($record) => $record->is_reported ? 'heroicon-o-eye' : 'heroicon-o-eye-slash')
                    ->color(fn ($record) => $record->is_reported ? 'success' : 'danger')
                    ->requiresConfirmation()
                    ->action(fn ($record) => $record->update(['is_reported' => !$record->is_reported])),
                Tables\Actions\DeleteAction::make(),
            ])
            ->bulkActions([
                Tables\Actions\BulkActionGroup::make([
                    Tables\Actions\DeleteBulkAction::make(),
                    Tables\Actions\BulkAction::make('markReported')
                        ->label('Mark as Reported')
                        ->icon('heroicon-o-flag')
                        ->color('danger')
                        ->requiresConfirmation()
                        ->action(fn ($records) => $records->each->update(['is_reported' => true])),
                    Tables\Actions\BulkAction::make('unmarkReported')
                        ->label('Unmark as Reported')
                        ->icon('heroicon-o-check-circle')
                        ->color('success')
                        ->requiresConfirmation()
                        ->action(fn ($records) => $records->each->update(['is_reported' => false])),
                ]),
            ]);
    }

    public static function infolist(Infolist $infolist): Infolist
    {
        return $infolist
            ->schema([
                Infolists\Components\Section::make('Review Information')
                    ->schema([
                        Infolists\Components\TextEntry::make('customer.name')
                            ->label('Customer'),
                        Infolists\Components\TextEntry::make('vet.name')
                            ->label('Veterinarian')
                            ->formatStateUsing(fn ($state) => 'Dr. ' . $state),
                        Infolists\Components\TextEntry::make('appointment.appointment_number')
                            ->label('Appointment'),
                        Infolists\Components\TextEntry::make('rating')
                            ->formatStateUsing(fn ($state) => str_repeat('★', $state) . str_repeat('☆', 5 - $state) . " ({$state}/5)"),
                        Infolists\Components\IconEntry::make('is_reported')
                            ->label('Reported/Hidden')
                            ->boolean()
                            ->trueColor('danger')
                            ->falseColor('success'),
                        Infolists\Components\TextEntry::make('created_at')
                            ->label('Review Date')
                            ->dateTime(),
                    ])
                    ->columns(3),

                Infolists\Components\Section::make('Customer Comment')
                    ->schema([
                        Infolists\Components\TextEntry::make('comment')
                            ->label('')
                            ->default('No comment provided')
                            ->columnSpanFull(),
                    ]),

                Infolists\Components\Section::make('Veterinarian Response')
                    ->schema([
                        Infolists\Components\TextEntry::make('vet_response')
                            ->label('')
                            ->default('No response yet')
                            ->columnSpanFull(),
                        Infolists\Components\TextEntry::make('vet_response_at')
                            ->label('Response Date')
                            ->dateTime()
                            ->visible(fn ($record) => $record->vet_response_at !== null),
                    ])
                    ->visible(fn ($record) => $record->vet_response !== null),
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
            'index' => Pages\ListReviews::route('/'),
            'view' => Pages\ViewReview::route('/{record}'),
            'edit' => Pages\EditReview::route('/{record}/edit'),
        ];
    }

    public static function getNavigationBadge(): ?string
    {
        return static::getModel()::where('is_reported', true)->count() ?: null;
    }

    public static function getNavigationBadgeColor(): ?string
    {
        return 'danger';
    }
}
