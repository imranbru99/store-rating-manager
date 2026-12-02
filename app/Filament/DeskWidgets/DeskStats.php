<?php

namespace App\Filament\DeskWidgets;

use App\Models\StoreRatingManagerRecord;
use App\Models\StoreRatingManagerParty;
use App\Models\StoreRatingManagerCash;
use App\Models\StoreRatingManagerCrew;
use App\Models\StoreRatingManagerSupply;
use App\Models\StoreRatingManagerDiary;
use Filament\Widgets\StatsOverviewWidget as BaseWidget;
use Filament\Widgets\StatsOverviewWidget\Stat;

class DeskStats extends BaseWidget
{
    protected function getStats(): array
    {
        return [
            
Stat::make('Store Rating Manager', (string) StoreRatingManagerRecord::query()->count())->description(\App\Models\Setting::getValue('currency', 'SAR') . ' · live record rows')->color('primary'),            Stat::make('Accounts · Store Rating Manager', (string) StoreRatingManagerParty::query()->count())->description(\App\Models\Setting::getValue('currency', 'SAR') . ' · live party rows')->color('primary'),            Stat::make('Money · Silverworks', (string) StoreRatingManagerCash::query()->count())->description(\App\Models\Setting::getValue('currency', 'SAR') . ' · live cash rows')->color('primary'),            Stat::make('Crew · Riyadh', (string) StoreRatingManagerCrew::query()->count())->description(\App\Models\Setting::getValue('currency', 'SAR') . ' · live crew rows')->color('primary'),            Stat::make('Suppliers · Store Rating Manager', (string) StoreRatingManagerSupply::query()->count())->description(\App\Models\Setting::getValue('currency', 'SAR') . ' · live supply rows')->color('primary'),            Stat::make('Diary · Silverworks', (string) StoreRatingManagerDiary::query()->count())->description(\App\Models\Setting::getValue('currency', 'SAR') . ' · live diary rows')->color('primary'),
        ];
    }
}
