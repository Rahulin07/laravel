<?php

namespace App\Filament\Resources\SuratSakits;

use App\Filament\Resources\SuratSakits\Pages\CreateSuratSakit;
use App\Filament\Resources\SuratSakits\Pages\EditSuratSakit;
use App\Filament\Resources\SuratSakits\Pages\ListSuratSakits;
use App\Filament\Resources\SuratSakits\Schemas\SuratSakitForm;
use App\Filament\Resources\SuratSakits\Tables\SuratSakitsTable;
use App\Models\SuratSakit;
use BackedEnum;
use Filament\Resources\Resource;
use Filament\Schemas\Schema;
use Filament\Support\Icons\Heroicon;
use Filament\Tables\Table;

class SuratSakitResource extends Resource
{
    protected static ?string $model = SuratSakit::class;

    protected static string|BackedEnum|null $navigationIcon = Heroicon::OutlinedRectangleStack;

    protected static ?string $recordTitleAttribute = 'surat_sakit';

    public static function form(Schema $schema): Schema
    {
        return SuratSakitForm::configure($schema);
    }

    public static function table(Table $table): Table
    {
        return SuratSakitsTable::configure($table);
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
            'index' => ListSuratSakits::route('/'),
            'create' => CreateSuratSakit::route('/create'),
            'edit' => EditSuratSakit::route('/{record}/edit'),
        ];
    }
}
