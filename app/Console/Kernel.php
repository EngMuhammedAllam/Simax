<?php

namespace App\Console;

use App\Models\Setting;
use Illuminate\Console\Scheduling\Schedule;
use Illuminate\Foundation\Console\Kernel as ConsoleKernel;

class Kernel extends ConsoleKernel
{
    /**
     * Define the application's command schedule.
     */
    protected function schedule(Schedule $schedule): void
    {
        $schedule->command('sitemap:generate')->daily();

             /* $setting = Setting::first();
        if($setting->cron_time == 1){
            $schedule->command('sitemap:generate')->everyMinute();
        }elseif ($setting->cron_time == 2){
            $schedule->command('sitemap:generate')->hourly();
        }elseif ($setting->cron_time == 3){

        }elseif ($setting->cron_time == 4) {
            $schedule->command('sitemap:generate')->weekly();
        }*/
    }

    /**
     * Register the commands for the application.
     */
    protected function commands(): void
    {
        $this->load(__DIR__.'/Commands');

        require base_path('routes/console.php');
    }
}
