<?php

namespace App\Console\Commands;

use Illuminate\Console\Command;
use Illuminate\Support\Facades\Cache;

class RefreshDashboardCache extends Command
{
    protected $signature = 'dashboard:refresh-cache';
    protected $description = 'Refresh dashboard cache';

    public function handle()
    {
        Cache::forget('staff_dashboard_stats');
        Cache::forget('staff_dashboard_charts');
        
        $this->info('Dashboard cache refreshed successfully!');
    }
}