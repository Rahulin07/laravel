<?php

namespace App\Filament\Resources\SuratSakits\Schemas;

use Filament\Schemas\Schema;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\TextInput;
use Filament\Forms\Components\DatePicker;
use Filament\Forms\Components\Textarea;

class SuratSakitForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->components([

    Select::make('doctor_id')
        ->label('Dokter')
        ->relationship('doctor', 'name')
        ->searchable()
        ->required(),

    Select::make('poli_id')
        ->label('Poli')
        ->relationship('poli', 'poli')
        ->searchable()
        ->required(),

    TextInput::make('patient_name')
        ->label('Nama Pasien')
        ->required(),

    DatePicker::make('start_date')
        ->label('Tanggal Mulai')
        ->required(),

    DatePicker::make('end_date')
        ->label('Tanggal Selesai')
        ->required(),

    Textarea::make('diagnosis')
        ->label('Diagnosa')
        ->required(),
]);
    }
}
