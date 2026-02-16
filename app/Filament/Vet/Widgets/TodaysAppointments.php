<?php

namespace App\Filament\Vet\Widgets;

use App\Filament\Vet\Resources\AppointmentResource;
use App\Models\Appointment;
use Filament\Tables;
use Filament\Tables\Table;
use Filament\Widgets\TableWidget as BaseWidget;
use Illuminate\Support\Facades\Auth;

class TodaysAppointments extends BaseWidget
{
    protected static ?int $sort = 2;

    protected int | string | array $columnSpan = 'full';

    protected static ?string $heading = 'Today\'s Appointments';

    public function table(Table $table): Table
    {
        return $table
            ->query(
                Appointment::query()
                    ->where('vet_id', Auth::id())
                    ->whereDate('appointment_date', today())
                    ->orderBy('queue_number')
            )
            ->columns([
                Tables\Columns\TextColumn::make('queue_number')
                    ->label('Queue #'),

                Tables\Columns\TextColumn::make('estimated_start_time')
                    ->time()
                    ->label('Est. Time'),

                Tables\Columns\TextColumn::make('customer.name')
                    ->label('Customer'),

                Tables\Columns\TextColumn::make('pet.name')
                    ->label('Pet'),

                Tables\Columns\TextColumn::make('pet.species')
                    ->label('Species'),

                Tables\Columns\TextColumn::make('serviceType.name')
                    ->label('Service'),

                Tables\Columns\TextColumn::make('status')
                    ->badge()
                    ->color(fn (string $state): string => match ($state) {
                        'booked' => 'warning',
                        'consulted' => 'info',
                        'completed' => 'success',
                        'cancelled' => 'danger',
                        default => 'gray',
                    }),
            ])
            ->actions([
                Tables\Actions\Action::make('view')
                    ->url(fn (Appointment $record): string => AppointmentResource::getUrl('view', ['record' => $record])),
            ]);
    }
}
