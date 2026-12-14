<?php

namespace App\Filament\Reports\Pages;

use BackedEnum;
use Filament\Pages\Page;
use Filament\Support\Icons\Heroicon;
use Filament\Tables\Concerns\InteractsWithTable;
use Filament\Tables\Contracts\HasTable;
use Filament\Tables\Table;

class MammoContExp extends Page implements HasTable
{
    use InteractsWithTable;

    protected string $view = 'filament.reports.pages.mammo-cont-exp';

    protected static string|BackedEnum|null $navigationIcon = Heroicon::OutlinedClipboardDocumentList;

    protected static function table(Table $table): Table
    {
        return $table;
    }
}
