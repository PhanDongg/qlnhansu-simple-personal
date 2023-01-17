<?php

namespace App\Exports;

use App\Models\DiaryWorkAtHome;

use Illuminate\Support\Collection;
use Maatwebsite\Excel\Concerns\FromCollection;
use Maatwebsite\Excel\Concerns\WithHeadings;

class ExportDiaryWorkAtHome implements FromCollection, WithHeadings
{

    protected $ids;

    public function __construct($ids) {
        $this->ids = $ids;
    }

    /**
     * @return \Illuminate\Support\Collection
     */
    public function collection()
    {
        $diaryWorkAtHome = DiaryWorkAtHome::whereIn('id',explode(',',$this->ids))->get();
        $employee = array();
        foreach ($diaryWorkAtHome as $di){
            $employee[] = [
                'name' =>  $di->employee_id===0?'Toàn công ty':$di->employee->name,
                'start_date'=> $di->start_date,
                'end_date'=> $di->end_date,
                'reason'=>   $di->reason,
                'performance'=> $di->performance,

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
            'Lý do',
            'Hiệu quả đạt được',
        ];
    }

}
