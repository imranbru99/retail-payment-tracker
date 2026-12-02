<?php

namespace App\Filament\DeskWidgets;

use App\Models\RetailPaymentTrackerRecord;
use App\Models\RetailPaymentTrackerParty;
use App\Models\RetailPaymentTrackerCash;
use App\Models\RetailPaymentTrackerCrew;
use App\Models\RetailPaymentTrackerSupply;
use App\Models\RetailPaymentTrackerDiary;
use Filament\Widgets\StatsOverviewWidget as BaseWidget;
use Filament\Widgets\StatsOverviewWidget\Stat;

class DeskStats extends BaseWidget
{
    protected function getStats(): array
    {
        return [
            
Stat::make('Retail Payment Tracker', (string) RetailPaymentTrackerRecord::query()->count())->description(\App\Models\Setting::getValue('currency', 'EUR') . ' · live record rows')->color('primary'),            Stat::make('Accounts · Retail Payment Tracker', (string) RetailPaymentTrackerParty::query()->count())->description(\App\Models\Setting::getValue('currency', 'EUR') . ' · live party rows')->color('primary'),            Stat::make('Money · Riverworks', (string) RetailPaymentTrackerCash::query()->count())->description(\App\Models\Setting::getValue('currency', 'EUR') . ' · live cash rows')->color('primary'),            Stat::make('Crew · Berlin', (string) RetailPaymentTrackerCrew::query()->count())->description(\App\Models\Setting::getValue('currency', 'EUR') . ' · live crew rows')->color('primary'),            Stat::make('Suppliers · Retail Payment Tracker', (string) RetailPaymentTrackerSupply::query()->count())->description(\App\Models\Setting::getValue('currency', 'EUR') . ' · live supply rows')->color('primary'),            Stat::make('Diary · Riverworks', (string) RetailPaymentTrackerDiary::query()->count())->description(\App\Models\Setting::getValue('currency', 'EUR') . ' · live diary rows')->color('primary'),
        ];
    }
}
