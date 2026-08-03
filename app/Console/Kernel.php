<?php

namespace App\Console;

use Illuminate\Console\Scheduling\Schedule;
use Illuminate\Foundation\Console\Kernel as ConsoleKernel;

use Illuminate\Support\Facades\Log;
class Kernel extends ConsoleKernel
{
    /**
     * Define the application's command schedule.
     *
     * @param  \Illuminate\Console\Scheduling\Schedule  $schedule
     * @return void
     */
    protected function schedule(Schedule $schedule)
    {
        $schedule->command('auto:alerte')->dailyAt('12:00');

        // Nettoyage quotidien à 3h du matin
        $schedule->command('whatsapp:cleanup-conversations --notify')
                 ->dailyAt('03:00')
                 ->timezone('Africa/Porto-Novo') // Ajuster selon votre fuseau horaire
                 ->onSuccess(function () {
                     Log::channel('whatsapp')->info('WhatsApp cleanup executed successfully');
                 })
                 ->onFailure(function () {
                     Log::channel('whatsapp')->error('WhatsApp cleanup failed');
                 });

        // Suppression des anciennes conversations (1 fois par semaine, dimanche)
        $schedule->command('whatsapp:cleanup-conversations --delete-old --days-old=90 --notify')
                 ->weekly()
                 ->sundays()
                 ->at('04:00')
                 ->timezone('Africa/Porto-Novo');
    }

    /**
     * Register the commands for the application.
     *
     * @return void
     */
    protected function commands()
    {
        $this->load(__DIR__.'/Commands');

        require base_path('routes/console.php');
    }

}
