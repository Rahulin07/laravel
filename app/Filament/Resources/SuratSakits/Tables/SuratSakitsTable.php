<?php

namespace App\Filament\Resources\SuratSakits\Tables;

use Filament\Actions\BulkActionGroup;
use Filament\Actions\DeleteBulkAction;
use Filament\Actions\EditAction;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Table;
use Filament\Actions\Action;

class SuratSakitsTable
{
    public static function configure(Table $table): Table
    {
        return $table
            ->columns([
                TextColumn::make('doctor.name')
                    ->label('Doctor')
                    ->searchable(),

                TextColumn::make('poli.poli')
                    ->label('Poli')
                    ->searchable(),

                TextColumn::make('patient_name')
                    ->searchable(),

                TextColumn::make('start_date')
                    ->date()
                    ->searchable(),

                TextColumn::make('end_date')
                    ->date()
                    ->searchable(),

                TextColumn::make('diagnosis')
                    ->searchable(),

                TextColumn::make('created_at')
                    ->dateTime()
                    ->sortable()
                    ->toggleable(isToggledHiddenByDefault: true),

                TextColumn::make('updated_at')
                    ->dateTime()
                    ->sortable()
                    ->toggleable(isToggledHiddenByDefault: true),
            ])

            ->recordActions([
                Action::make('print')
                    ->label('Print')
                    ->color('success')
                    ->icon('heroicon-s-printer')
                    ->url(fn ($record) => route('sick-letter.print', ['record' => $record]))
                    ->openUrlInNewTab(),

                EditAction::make(),
            ])

            ->toolbarActions([
                BulkActionGroup::make([
                    DeleteBulkAction::make(),
                ]),
            ]);
    }
}
