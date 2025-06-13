<?php
namespace App\Exports;

use Maatwebsite\Excel\Concerns\FromArray;
use Maatwebsite\Excel\Concerns\WithHeadings;
use Maatwebsite\Excel\Concerns\WithStyles;
use PhpOffice\PhpSpreadsheet\Worksheet\Worksheet;
use Maatwebsite\Excel\Concerns\WithEvents;
use Maatwebsite\Excel\Events\AfterSheet;

class ExportReportTimeWeek implements FromArray, WithHeadings, WithStyles, WithEvents
{
    protected $data;

    public function __construct(array $data)
    {
        $this->data = $data;
    }

    public function styles(Worksheet $sheet)
    {
        $lastRow = $sheet->getHighestRow();
        return [
            1 => ['font' => ['bold' => true]], // 1 = first row (headings)
            $lastRow => ['font' => ['bold' => true]], // Totals row
        ];
    }

    public function registerEvents(): array
    {
        return [
            AfterSheet::class => function (AfterSheet $event) {
                $sheet = $event->sheet->getDelegate();
                $lastRow = $sheet->getHighestRow();
 
                // Merge the first 5 columns in the last row
                $sheet->mergeCells("A{$lastRow}:E{$lastRow}");
                // Set the value for the merged cell
                $sheet->setCellValue("A{$lastRow}", 'Total');
                // Optionally, make the merged cell bold
                $sheet->getStyle("A{$lastRow}:E{$lastRow}")->getFont()->setBold(true);
                // Align text to the right
            $sheet->getStyle("A{$lastRow}:E{$lastRow}")->getAlignment()->setHorizontal(\PhpOffice\PhpSpreadsheet\Style\Alignment::HORIZONTAL_RIGHT);
            },
        ];
    }

    public function array(): array
    {
        $mapped                          = [];
        $index                           = 1;
        $total_total_time                = 0;
        $total_user_time                 = 0;
        $total_spenttime                 = 0;
        $total_rate                      = 0;
        $total_fgc_spent_time_adjustment = 0;
        foreach ($this->data as $task) {
            $total_time                = $task['total_time'] ?? 0;
            $user_time                 = $task['user_time'] ?? 0;
            $spenttime                 = $task['total_time_level'] ?? $user_time;
            $rate                      = $task['time_rate'] ?? 0;
            $fgc_spent_time_adjustment = 0;

            $mapped[] = [
                'Stt'                       => $index++,
                'Task_id'                   => $task['task_id'] ?? '',
                'Task_name'                 => $task['name'] ?? '',
                'Status'                    => $task['status'] ?? '',
                'User'                      => $task['username'] ?? '',
                'Total_time'                => $task['total_time'] ?? 0,
                'User_time'                 => $task['user_time'] ?? 0,
                'Spenttime'                 => $task['total_time_level'] ?? $task['user_time'] ?? 0,
                'Rate'                      => $task['time_rate'] ?? 0,
                //'FGC_Spent_time_Adjustment' => '0', // <--- Add value manually it need is string not number
                'FGC_Spent_time_Adjustment' => (string) $fgc_spent_time_adjustment,
            ];
            $total_total_time += $total_time;
            $total_user_time += $user_time;
            $total_spenttime += $spenttime;
            $total_rate += $rate;
            $total_fgc_spent_time_adjustment += $fgc_spent_time_adjustment;

        }
        // Add totals row
        $mapped[] = [
            'Stt'                       => 'Total',
            'Task_id'                   => '',
            'Task_name'                 => '',
            'Status'                    => '',
            'User'                      => '',
            'Total_time'                => $total_total_time,
            'User_time'                 => $total_user_time,
            'Spenttime'                 => $total_spenttime,
            'Rate'                      => $total_rate,
            'FGC_Spent_time_Adjustment' => (string) $total_fgc_spent_time_adjustment,
        ];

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
            'FGC_Spent_time_Adjustment',
        ];
    }
}
