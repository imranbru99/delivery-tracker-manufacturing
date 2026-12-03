<?php

namespace App\Filament\DeskWidgets;

use App\Models\DeliveryTrackerManufacturingRecord;
use App\Models\DeliveryTrackerManufacturingParty;
use App\Models\DeliveryTrackerManufacturingCash;
use App\Models\DeliveryTrackerManufacturingCrew;
use App\Models\DeliveryTrackerManufacturingSupply;
use App\Models\DeliveryTrackerManufacturingDiary;
use Filament\Widgets\StatsOverviewWidget as BaseWidget;
use Filament\Widgets\StatsOverviewWidget\Stat;

class DeskStats extends BaseWidget
{
    protected function getStats(): array
    {
        return [
            
Stat::make('Delivery Tracker Manufacturing', (string) DeliveryTrackerManufacturingRecord::query()->count())->description(\App\Models\Setting::getValue('currency', 'BDT') . ' · live record rows')->color('primary'),            Stat::make('Accounts · Delivery Tracker Manufacturing', (string) DeliveryTrackerManufacturingParty::query()->count())->description(\App\Models\Setting::getValue('currency', 'BDT') . ' · live party rows')->color('primary'),            Stat::make('Money · Ivoryhouse', (string) DeliveryTrackerManufacturingCash::query()->count())->description(\App\Models\Setting::getValue('currency', 'BDT') . ' · live cash rows')->color('primary'),            Stat::make('Crew · Dhaka', (string) DeliveryTrackerManufacturingCrew::query()->count())->description(\App\Models\Setting::getValue('currency', 'BDT') . ' · live crew rows')->color('primary'),            Stat::make('Suppliers · Delivery Tracker Manufacturing', (string) DeliveryTrackerManufacturingSupply::query()->count())->description(\App\Models\Setting::getValue('currency', 'BDT') . ' · live supply rows')->color('primary'),            Stat::make('Diary · Ivoryhouse', (string) DeliveryTrackerManufacturingDiary::query()->count())->description(\App\Models\Setting::getValue('currency', 'BDT') . ' · live diary rows')->color('primary'),
        ];
    }
}
