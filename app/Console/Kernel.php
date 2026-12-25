<?php

namespace App\Console;

use Illuminate\Console\Scheduling\Schedule;
use Illuminate\Foundation\Console\Kernel as ConsoleKernel;

class Kernel extends ConsoleKernel
{
    /**
     * The Artisan commands provided by your application.
     *
     * @var array
     */
    protected $commands = [
        //
    ];

    /**
     * Define the application's command schedule.
     *
     * @param  \Illuminate\Console\Scheduling\Schedule  $schedule
     * @return void
     */
    protected function schedule(Schedule $schedule)
    {
        $schedule->command('trilhas:atualizar-total-acessos')
                 ->dailyAt('00:00')
                 ->appendOutputTo(storage_path('logs/total-acessos-trilhas.log'));

        $schedule->command('guias:verificar-cadastur')
                 ->dailyAt('05:00')
                 ->appendOutputTo(storage_path('logs/cadastur-verificacao.log'));

        $schedule->command('instagram:sync-metrics --days=1')
                 ->dailyAt('06:00')
                 ->appendOutputTo(storage_path('logs/instagram-metrics-sync.log'));

        $schedule->command('instagram:sync-media-metrics --days=60 --limit=100')
             ->dailyAt('06:20')
             ->appendOutputTo(storage_path('logs/instagram-media-metrics-sync.log'));

        $schedule->command('instagram:publicar-trilha')
             ->dailyAt('11:00')
             ->appendOutputTo(storage_path('logs/instagram-publicacao.log'));

        $schedule->command('clima:sync-previsao')
             ->cron('0 */6 * * *')
             ->appendOutputTo(storage_path('logs/clima-previsao.log'));

        $schedule->command('clima:sync-historico')
             ->monthlyOn(1, '03:00')
             ->appendOutputTo(storage_path('logs/clima-historico.log'));

        $schedule->command('radar:atualizar')
             ->dailyAt('06:40')
             ->appendOutputTo(storage_path('logs/radar-coleta.log'));

        $schedule->command('praias:sync-balneabilidade')
             ->dailyAt('07:10')
             ->appendOutputTo(storage_path('logs/praias-balneabilidade.log'));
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
