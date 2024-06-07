<?php

namespace App\Exports;

use App\Models\DiaryWorkAtHome;

use Illuminate\Support\Collection;
use Maatwebsite\Excel\Concerns\FromCollection;
use Maatwebsite\Excel\Concerns\WithHeadings;

class ExportDiaryWorkAtHome implements FromCollection, WithHeadings
{

    const ALL_COMPANY = 0;

    protected $name;
    protected $start_date;
    protected $end_date;

    public function __construct($name,$start_date,$end_date) {
        $this->name = $name;
        $this->start_date = $start_date;
        $this->end_date = $end_date;
    }

    /**
     * @return \Illuminate\Support\Collection
     */
    public function collection()
    {
        $builder = DiaryWorkAtHome::select();
        if ($this->start_date and $this->end_date) {
            $start_date = date("Y-m-d", strtotime($this->start_date));
            $end_date = date("Y-m-d", strtotime($this->end_date));
            $builder->where([['start_date', '>=', $start_date], ['end_date', '<=', $end_date]]);
        }
        $name = $this->name;
        if ($name) {
            if ($name != 'allCompany') {
                $builder->whereHas('employee', function ($q) use ($name) {
                    $q->where('name', 'like', '%' . $name . '%');
                });
            } else {
                $builder->where('employee_id', self::ALL_COMPANY);
            }
        }
        $diaryWorkAtHome = $builder->get();
        $employee = array();
        foreach ($diaryWorkAtHome as $di){
            $timeEndDate = strtotime($di->end_date);
            $timeStartDate = strtotime($di->start_date);
            $seconds_diff = -1;
            if($timeEndDate>=$timeStartDate){
                $seconds_diff  = $timeEndDate - $timeStartDate;
            }
            $days_diff = $seconds_diff > -1 ? round($seconds_diff / (60 * 60 * 24)) + 1 : 0;

            $titleTime = '';
            $timeWorkAtHome = 7.5;
            switch ($di->time) {
                case 0:
                    $titleTime = 'Cả ngày';
                    break;
                case 1:
                    $timeWorkAtHome = 4;
                    $days_diff /= 2;
                    $titleTime = 'Buổi sáng';
                    break;
                case 2:
                    $timeWorkAtHome = 3.5;
                    $days_diff /= 2;
                    $titleTime = 'Buổi chiều';
                    break;
            }
            $numberEmployee = !empty($di->number_employee)?$di->number_employee:1;
            $totalTimeWorkAtHome = floatval($di->performance) + floatval($di->hrm_performance);
            $performancePercent = $days_diff > 0 ? round(($totalTimeWorkAtHome / ($timeWorkAtHome * $numberEmployee)) * 100,2) : 0;

            $employee[] = [
                'name' =>  $di->employee_id===0?'Toàn công ty':$di->employee->name,
                'start_date'=> $di->start_date,
                'end_date'=> $di->end_date,
                'days_diff' => $days_diff,
                'title_time' => $titleTime,
                'reason'=>   $di->reason,
                'performance'=> $di->performance,
                'performancePercent'=> $performancePercent,
            ];
        }
        $collection = new Collection($employee);
        return $collection;
    }

    public function headings(): array
    {
        return [
            'Nhân viên',
            'Ngày bắt đầu',
            'Ngày kết thúc',
            'Số ngày',
            'Thời gian',
            'Lý do',
            'Hiệu quả đạt được',
            'Hiệu suất'
        ];
    }

}
