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
            $debtList = Debt::all();
            $currentDate = Carbon::now();
            foreach ($debtList as $debt){
                $endDate = Carbon::parse($debt->end_date);
                if ($debt->pay_type > 0
                    && $debt->status ==1
                    && !empty($debt->end_date)
                    && !empty($debt->recurring_payments)
                    && !empty($debt->recurring_payment_date)
                    && $currentDate->lessThan($endDate->addDay()
                    )
                ){
                    $startDate = Carbon::parse($debt->start_date);
                    $count = $currentDate->diffInMonths($startDate);
                    $currentDateDay = $currentDate->format('d');
                    if($debt->recurring_payment_date <= $currentDateDay){
                        $count += 1;
                    }
                    switch ($debt->pay_type){
                        case 2:
                            $count = floor($count/3);
                            break;
                        case 3:
                            $count = $count/12;
                            break;
                    }

                    $count = max($count, 1);
                    $debt->total_price = $debt->recurring_payments * $count;
                    $debt->save();
                }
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
