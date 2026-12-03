<?php

namespace App\Filament\DeskWidgets;

use App\Models\ProfessionalContractManagerRecord;
use App\Models\ProfessionalContractManagerParty;
use App\Models\ProfessionalContractManagerCash;
use App\Models\ProfessionalContractManagerCrew;
use App\Models\ProfessionalContractManagerSupply;
use App\Models\ProfessionalContractManagerDiary;
use Filament\Widgets\StatsOverviewWidget as BaseWidget;
use Filament\Widgets\StatsOverviewWidget\Stat;

class DeskStats extends BaseWidget
{
    protected function getStats(): array
    {
        return [
            
Stat::make('Professional Contract Manager', (string) ProfessionalContractManagerRecord::query()->count())->description(\App\Models\Setting::getValue('currency', 'KES') . ' · live record rows')->color('primary'),            Stat::make('Accounts · Professional Contract Manager', (string) ProfessionalContractManagerParty::query()->count())->description(\App\Models\Setting::getValue('currency', 'KES') . ' · live party rows')->color('primary'),            Stat::make('Money · Clearfield', (string) ProfessionalContractManagerCash::query()->count())->description(\App\Models\Setting::getValue('currency', 'KES') . ' · live cash rows')->color('primary'),            Stat::make('Crew · Nairobi', (string) ProfessionalContractManagerCrew::query()->count())->description(\App\Models\Setting::getValue('currency', 'KES') . ' · live crew rows')->color('primary'),            Stat::make('Suppliers · Professional Contract Manager', (string) ProfessionalContractManagerSupply::query()->count())->description(\App\Models\Setting::getValue('currency', 'KES') . ' · live supply rows')->color('primary'),            Stat::make('Diary · Clearfield', (string) ProfessionalContractManagerDiary::query()->count())->description(\App\Models\Setting::getValue('currency', 'KES') . ' · live diary rows')->color('primary'),
        ];
    }
}
