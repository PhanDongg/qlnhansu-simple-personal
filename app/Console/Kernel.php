<?php

namespace App\Console;

use App\Models\Debt;
use Carbon\Carbon;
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
        // $schedule->command('inspire')->hourly();

        $schedule->call(function (){
            $currentDate = Carbon::now();
            $currentDateDay = $currentDate->format('d');
            echo $currentDateDay . "<br/>";
            $debtList = Debt::where([
                ['recurring_payment_date', $currentDateDay],
                ['status', 1],
                ['pay_type', '>', 0]
            ])->get();
            foreach ($debtList as $debt) {
                $startDate = Carbon::parse($debt->start_date);
                $count = $currentDate->diffInMonths($startDate) + 1;
                switch ($debt->pay_type) {
                    case 2:
                        $count = floor($count / 3);
                        break;
                    case 3:
                        $count = $count / 12;
                        break;
                }
                $count = max($count, 1);
                $debt->total_price = $debt->recurring_payments * $count;
                $debt->save();
            }
        })->dailyAt('00:15');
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
