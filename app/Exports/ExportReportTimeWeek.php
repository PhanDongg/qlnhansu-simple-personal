<?php

namespace App\Exports;

use App\Models\ReporttimeWeek;
use Illuminate\Contracts\View\View;
use Illuminate\Http\Request;
use Maatwebsite\Excel\Concerns\FromView;
use Maatwebsite\Excel\Concerns\WithHeadings;

use Illuminate\Support\Facades\Http;
use Maatwebsite\Excel\Facades\Excel;
use Maatwebsite\Excel\Concerns\FromArray;

class ExportReportTimeWeek implements FromArray, WithHeadings
{
    protected $data;

    public function __construct(array $data) {
        $this->data = $data;
    }

    public function array(): array {
        $mapped = [];
        $index = 1;

        foreach ($this->data as $task) {
            $mapped[] = [
                'Stt' => $index++,
                'Task_id' => $task['task_id'] ?? '',
                'Task_name' => $task['name'] ?? '',
                'Status' => $task['status'] ?? '',
                'User' => $task['username'] ?? '',
                'Total_time' => $task['total_time'] ?? 0,
                'User_time' => $task['user_time'] ?? 0,
                'Spenttime' => $task['total_time_level'] ?? $task['user_time'] ?? 0,
                'Rate' => $task['time_rate'] ?? 0,
                'FGC_Spent_time_Adjustment' => '0', // <--- Add value manually it need is string not number
            ];
        }
       // dd($mapped);
        return $mapped;
    }
    public function headings(): array
    {
        return [
            'Stt',
            'Task_id',
            'Task_name',
            'Status',
            'User',
            'Total_time',
            'User_time',
            'Spenttime',
            'Rate',
           'FGC_Spent_time_Adjustment'
        ];
    }
}