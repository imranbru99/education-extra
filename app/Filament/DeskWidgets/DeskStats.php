<?php

namespace App\Filament\DeskWidgets;

use App\Models\EducationExtraRecord;
use App\Models\EducationExtraParty;
use App\Models\EducationExtraCash;
use App\Models\EducationExtraCrew;
use App\Models\EducationExtraSupply;
use App\Models\EducationExtraDiary;
use Filament\Widgets\StatsOverviewWidget as BaseWidget;
use Filament\Widgets\StatsOverviewWidget\Stat;

class DeskStats extends BaseWidget
{
    protected function getStats(): array
    {
        return [
            
Stat::make('Education Extra', (string) EducationExtraRecord::query()->count())->description(\App\Models\Setting::getValue('currency', 'ETB') . ' · live record rows')->color('primary'),            Stat::make('Accounts · Education Extra', (string) EducationExtraParty::query()->count())->description(\App\Models\Setting::getValue('currency', 'ETB') . ' · live party rows')->color('primary'),            Stat::make('Money · Fieldpoint', (string) EducationExtraCash::query()->count())->description(\App\Models\Setting::getValue('currency', 'ETB') . ' · live cash rows')->color('primary'),            Stat::make('Crew · Addis Ababa', (string) EducationExtraCrew::query()->count())->description(\App\Models\Setting::getValue('currency', 'ETB') . ' · live crew rows')->color('primary'),            Stat::make('Suppliers · Education Extra', (string) EducationExtraSupply::query()->count())->description(\App\Models\Setting::getValue('currency', 'ETB') . ' · live supply rows')->color('primary'),            Stat::make('Diary · Fieldpoint', (string) EducationExtraDiary::query()->count())->description(\App\Models\Setting::getValue('currency', 'ETB') . ' · live diary rows')->color('primary'),
        ];
    }
}
