<?php

namespace App\Filament\DeskWidgets;

use App\Models\ReviewManagerSalonRecord;
use App\Models\ReviewManagerSalonParty;
use App\Models\ReviewManagerSalonCash;
use App\Models\ReviewManagerSalonCrew;
use App\Models\ReviewManagerSalonSupply;
use App\Models\ReviewManagerSalonDiary;
use Filament\Widgets\StatsOverviewWidget as BaseWidget;
use Filament\Widgets\StatsOverviewWidget\Stat;

class DeskStats extends BaseWidget
{
    protected function getStats(): array
    {
        return [
            
Stat::make('Review Manager Salon', (string) ReviewManagerSalonRecord::query()->count())->description(\App\Models\Setting::getValue('currency', 'ZAR') . ' · live record rows')->color('primary'),            Stat::make('Accounts · Review Manager Salon', (string) ReviewManagerSalonParty::query()->count())->description(\App\Models\Setting::getValue('currency', 'ZAR') . ' · live party rows')->color('primary'),            Stat::make('Money · Goldenloft', (string) ReviewManagerSalonCash::query()->count())->description(\App\Models\Setting::getValue('currency', 'ZAR') . ' · live cash rows')->color('primary'),            Stat::make('Crew · Johannesburg', (string) ReviewManagerSalonCrew::query()->count())->description(\App\Models\Setting::getValue('currency', 'ZAR') . ' · live crew rows')->color('primary'),            Stat::make('Suppliers · Review Manager Salon', (string) ReviewManagerSalonSupply::query()->count())->description(\App\Models\Setting::getValue('currency', 'ZAR') . ' · live supply rows')->color('primary'),            Stat::make('Diary · Goldenloft', (string) ReviewManagerSalonDiary::query()->count())->description(\App\Models\Setting::getValue('currency', 'ZAR') . ' · live diary rows')->color('primary'),
        ];
    }
}
