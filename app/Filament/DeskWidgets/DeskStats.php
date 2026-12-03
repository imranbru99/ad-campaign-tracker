<?php

namespace App\Filament\DeskWidgets;

use App\Models\AdCampaignTrackerRecord;
use App\Models\AdCampaignTrackerParty;
use App\Models\AdCampaignTrackerCash;
use App\Models\AdCampaignTrackerCrew;
use App\Models\AdCampaignTrackerSupply;
use App\Models\AdCampaignTrackerDiary;
use Filament\Widgets\StatsOverviewWidget as BaseWidget;
use Filament\Widgets\StatsOverviewWidget\Stat;

class DeskStats extends BaseWidget
{
    protected function getStats(): array
    {
        return [
            
Stat::make('Ad Campaign Tracker', (string) AdCampaignTrackerRecord::query()->count())->description(\App\Models\Setting::getValue('currency', 'CLP') . ' · live record rows')->color('primary'),            Stat::make('Accounts · Ad Campaign Tracker', (string) AdCampaignTrackerParty::query()->count())->description(\App\Models\Setting::getValue('currency', 'CLP') . ' · live party rows')->color('primary'),            Stat::make('Money · Brightfield', (string) AdCampaignTrackerCash::query()->count())->description(\App\Models\Setting::getValue('currency', 'CLP') . ' · live cash rows')->color('primary'),            Stat::make('Crew · Santiago', (string) AdCampaignTrackerCrew::query()->count())->description(\App\Models\Setting::getValue('currency', 'CLP') . ' · live crew rows')->color('primary'),            Stat::make('Suppliers · Ad Campaign Tracker', (string) AdCampaignTrackerSupply::query()->count())->description(\App\Models\Setting::getValue('currency', 'CLP') . ' · live supply rows')->color('primary'),            Stat::make('Diary · Brightfield', (string) AdCampaignTrackerDiary::query()->count())->description(\App\Models\Setting::getValue('currency', 'CLP') . ' · live diary rows')->color('primary'),
        ];
    }
}
