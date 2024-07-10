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

        $schedule->call(function () {
            $this->checkBirthday();
            $this->checkSpecialDay();
        })->dailyAt('00:15');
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

        if ($allEmployee->isEmpty()) {
            return;
        }

        $hpMale = SpecialDay::where('type', '=', SpecialDay::HAPPY_BIRTHDAY_MALE)->get();
        $hpFemale = SpecialDay::where('type', '=', SpecialDay::HAPPY_BIRTHDAY_FEMALE)->get();

        if (!$hpMale->isEmpty()) {
            $hpIndex = rand(0, sizeof($hpMale) - 1);
            $dataMale = [
                'title' => $hpMale[$hpIndex]->title,
                'content' => $hpMale[$hpIndex]->congratulations
            ];
        }

        if (!$hpFemale->isEmpty()) {
            $hpFemaleIndex = rand(0, sizeof($hpFemale - 1));
            $dataFemale = [
                'title' => $hpFemale[$hpFemaleIndex]->title,
                'content' => $hpFemale[$hpFemaleIndex]->congratulations
            ];
        }


        foreach ($allEmployee as $employee) {
            if ($employee->sex == 'Nam' && !$hpMale->isEmpty()) {
                $this->sendMail($dataMale, $employee);
            } else if ($employee->sex == 'Nu' && !$hpFemale->isEmpty()) {
                $this->sendMail($dataFemale, $employee);
            }
        }

    }

    private function checkSpecialDay()
    {
        $currentDate = Carbon::now();
        $specialDays = SpecialDay::where('type', '=', SpecialDay::SPECIAL_DAY)
            ->whereRaw('day = ?', [$currentDate->day])
            ->whereRaw('month = ?', [$currentDate->month])
            ->get();

        if ($specialDays->isEmpty()) {
            return;
        }

        $specialDay = $specialDays[rand(0, sizeof($specialDays) - 1)];

        $data = [
            'title' => $specialDay->title,
            'content' => $specialDay->congratulations
        ];

        $checkSex = '';

        switch ($specialDay->sex) {
            case SpecialDay::ALL:
                $checkSex = 'All';
                break;
            case SpecialDay::MALE:
                $checkSex = 'Nam';
                break;
            case SpecialDay::FEMALE:
                $checkSex = 'Nu';
                break;
        }

        $allEmployee = Employee::active()->get();
        foreach ($allEmployee as $employee) {
            if ($employee->sex == $checkSex || $checkSex == 'All') {
                $this->sendMail($data, $employee);
            }
        }

    }

    private function sendMail($data, $customer)
    {
        Mail::send('admin.mails.sendSpecialDay', $data, function ($message) use ($customer, $data) {
            $message->from(env('ADMIN_SENDER_EMAIL', 'hrm.fgctechlution@gmail.com'), env('ADMIN_SENDER_NAME', 'Admin'))
                ->to($customer->email)
                ->subject($data['title']);
        });
    }
}
