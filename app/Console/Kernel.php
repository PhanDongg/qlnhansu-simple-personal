<?php

namespace App\Console;

use App\Models\Debt;
use App\Models\Employee;
use App\Models\SpecialDay;
use Carbon\Carbon;
use Illuminate\Console\Scheduling\Schedule;
use Illuminate\Foundation\Console\Kernel as ConsoleKernel;
use Illuminate\Support\Facades\Mail;

class Kernel extends ConsoleKernel
{
    /**
     * Define the application's command schedule.
     *
     * @param \Illuminate\Console\Scheduling\Schedule $schedule
     * @return void
     */
    protected function schedule(Schedule $schedule)
    {
        // $schedule->command('inspire')->hourly();

        $schedule->call(function () {
            $currentDate = Carbon::now();
            $currentDateDay = $currentDate->format('d');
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
        $this->checkBirthday();
        $this->checkSpecialDay();
        $schedule->call(function () {

        })->everyMinute('00:15');
    }

    /**
     * Register the commands for the application.
     *
     * @return void
     */
    protected function commands()
    {
        $this->load(__DIR__ . '/Commands');

        require base_path('routes/console.php');
    }


    private function checkBirthday()
    {
        $currentDate = Carbon::now();
        $allEmployee = Employee::whereMonth('date_of_birth', $currentDate->month)
            ->whereDay('date_of_birth', $currentDate->day)
            ->active()->get();

        if (!empty($allEmployee)) {
            $hpMale = SpecialDay::where('type', '=', SpecialDay::HAPPY_BIRTHDAY_MALE)->get();
            $hpFemale = SpecialDay::where('type', '=', SpecialDay::HAPPY_BIRTHDAY_FEMALE)->get();

            $dataMale = [
                'title' => '',
                'content' => $hpMale[rand(0, sizeof($hpMale) - 1)]->congratulations
            ];

            $dataFemale = [
                'title' => '',
                'content' => $hpFemale[rand(0, sizeof($hpFemale) - 1)]->congratulations
            ];

            foreach ($allEmployee as $employee) {
                if ($employee->sex == 'Nam') {
                    $this->sendMail($dataMale, $employee, SpecialDay::HAPPY_BIRTHDAY_TITLE);
                } else {
                    $this->sendMail($dataFemale, $employee, SpecialDay::HAPPY_BIRTHDAY_TITLE);
                }
            }

        }

    }

    private function checkSpecialDay(){
        $currentDate = Carbon::now();
        $specialDays = SpecialDay::where('type', '=', SpecialDay::SPECIAL_DAY)
            ->whereRaw('day = ?', [$currentDate->day])
            ->whereRaw('month = ?', [$currentDate->month])
            ->get();

        if (empty($specialDays)) {
            return;
        }

        $data = [
            'title' => '',
            'content' => $specialDays[rand(0, sizeof($specialDays) - 1)]->congratulations
        ];
        $allEmployee = Employee::active()->get();
        foreach ($allEmployee as $employee) {
            $this->sendMail($data, $employee, SpecialDay::HAPPY_SPECIAL_DAY_TITLE . $currentDate->day . '/' . $currentDate->month);
        }

    }

    private function sendMail($data, $customer, $subject)
    {
        Mail::send('admin.mails.send', $data, function ($message) use ($customer, $subject) {
            $message->from(env('ADMIN_SENDER_EMAIL', 'test.fgc@gmail.com'), env('ADMIN_SENDER_NAME', 'Admin'))
                ->to($customer->email)
                ->subject($subject);
        });
    }
}
