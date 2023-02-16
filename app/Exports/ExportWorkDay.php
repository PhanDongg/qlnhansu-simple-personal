<?php

namespace App\Exports;

use App\Models\Holiday;
use Carbon\Carbon;
use Carbon\CarbonPeriod;
use Illuminate\Contracts\View\View;
use Illuminate\Http\Request;
use Maatwebsite\Excel\Concerns\FromView;

class ExportWorkDay implements FromView
{

    private $request;

    public function __construct(Request $request)
    {
        $this->request = $request;
    }

    public function view(): View
    {
        $yearRequest = $this->request->year;
        $startMonth = $this->request->startMonth;
        $endMonth = $this->request->endMonth;

        $result = array();
        for ($month = $startMonth ; $month <= $endMonth ; $month++){
            try {

                if (!empty($this->request->startDay)) {
                    $workDay = array();
                    $startDay = new Carbon($this->request->startDay);

                    $checkWorkOnSaturday = true;
                    if($startDay->weekOfMonth%2==1){
                        $checkWorkOnSaturday = false;
                    }

                    $startDate = new Carbon('1-'. $month .'-' . $yearRequest);
                    $endDate = new Carbon('1-'. $month .'-' . $yearRequest);
                    $dayInMonth = $endDate->daysInMonth;
                    $endDate = $endDate->addDays($dayInMonth - 1);
                    $period = CarbonPeriod::create($startDate->format('Y-m-d'), $endDate->format('Y-m-d'));

                    $arrayHolidayList = array();
                    $arrayHoliday = array();
                    $checkHolidayDB = Holiday::whereMonth('applicable_date','=',$month)
                        ->whereYear('applicable_date','=',$yearRequest)
                        ->orwhereMonth('end_date','=',$month)
                        ->whereYear('end_date','=',$yearRequest)
                        ->get();

                    foreach ($checkHolidayDB as $check){
                        $arrayHolidayList[] = CarbonPeriod::create($check->applicable_date, $check->end_date)->toArray();
                    }

                    foreach ($arrayHolidayList as $arrayCheck){
                        foreach ($arrayCheck as $day){
                            $arrayHoliday[] = $day->format('d/m/Y');
                        }
                    }

                    foreach ($period as $date) {
                        $workOnDay = false;
                        $dayOfWeek = $date->dayOfWeek;
                        switch ($dayOfWeek){
                            case 6:
                                if ($checkWorkOnSaturday){
                                    $workOnDay = true;
                                    $checkWorkOnSaturday = !$checkWorkOnSaturday;
                                }else{
                                    $workOnDay = false;
                                    $checkWorkOnSaturday = !$checkWorkOnSaturday;
                                    break;
                                }
                                break;
                            case 0:
                                $workOnDay = false;
                                break;
                            default:
                                $workOnDay = true;

                        }

                        if ($workOnDay && !in_array($date->format('d/m/Y'),$arrayHoliday)){
                            $weekInMonth = $date->weekNumberInMonth;
                            $workDay[$weekInMonth][] = $date->format('d/m/Y');
                        }

                    }

                    $result[$month] = $workDay;

                }
            }catch (\Exception $exception){
                error_log($exception->getMessage());
            }
        }


        return view('admin.exports.excel-work-day', [
            'result' => $result
        ]);
    }
}
