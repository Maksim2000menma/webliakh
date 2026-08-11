<?php

namespace App\Console;

use Illuminate\Console\Scheduling\Schedule;
use Illuminate\Foundation\Console\Kernel as ConsoleKernel;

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
        /**
         * добавить задание в crontab -e
         * вот это * * * * * php /opt/lampp/htdocs/sportNews/artisan schedule:run >> /dev/null 2>&1
         * вставить необходимо
         * и перезагрузить службы cron
         * sudo service cron reload
         * просмотр статуса cron
         * sudo service cron status
         * запустить cron
         * sudo service cron start
         * --------------------------------------------------
         *  узнать все команды в расписании
         */
        
        $schedule->command('copy:available_domains')->everyThirtyMinutes()->withoutOverlapping();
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
