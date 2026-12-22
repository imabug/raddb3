<?php

namespace App\Filament\Reports\Pages;

use App\Filament\Reports\Widgets\MammoCE;
use App\Models\User;
use BackedEnum;
use Filament\Forms\Components\Select;
use Filament\Pages\Dashboard as BaseDashboard;
use Filament\Pages\Dashboard\Concerns\HasFiltersForm;
use Filament\Schemas\Components\Section;
use Filament\Schemas\Schema;
use Filament\Support\Icons\Heroicon;

class MammoContExp extends BaseDashboard
{
    use HasFiltersForm;

    protected static string $routePath = 'mammoCE';

    protected static ?string $title = 'Mammo Continued Experience';

    protected static string|BackedEnum|null $navigationIcon = Heroicon::OutlinedClipboardDocumentList;

    public function filtersForm(Schema $schema): Schema
    {
        return $schema
            ->components([
                Section::make('physicist')
                    ->schema([
                        Select::make('user')
                            ->options(function (): array {
                                $users = User::get();
                                $user = [];

                                foreach ($users as $u) {
                                    $user[$u->id] = $u->name;
                                }

                                return $user;
                            }),
                    ]),
            ]);
    }

    public function getWidgets(): array
    {
        return [
            MammoCE::class,
        ];
    }
}
