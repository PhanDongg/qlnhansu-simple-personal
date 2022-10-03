<?php

namespace App\Exports;

use App\Models\Employee;
use Maatwebsite\Excel\Concerns\FromCollection;
use Maatwebsite\Excel\Concerns\WithHeadings;

class ExportEmployee implements FromCollection, WithHeadings
{
    /**
     * @return \Illuminate\Support\Collection
     */
    public function collection()
    {
        $employees = Employee::selectRaw("name,
            email,
            date_of_birth,
            type_of_employee,
            branch,
            apprentice_day,
            probation_day,
            official_day,
            status,
            quit_job_day")->get();
        foreach ($employees as $employee) {
            $startDate = $employee->official_day;
            $endDate = null;
            if (!empty($employee->quit_job_day)) {
                $endDate = $employee->quit_job_day;
            } else {
                $endDate = date('Y/m/d', time());
            }
            $workingTime = $this->caculateDate($startDate, $endDate);
            $employee->workingTime = $workingTime;

        }


        return $employees;
    }

    public function headings(): array
    {
        return [
            'Họ Tên',
            'Email',
            'Ngày Sinh',
            'Loại nhân viên',
            'Chức vụ',
            'Ngày học việc',
            'Ngày thử việc',
            'Ngày làm chính thức',
            'Trạng thái nhân viên',
            'Ngày nghỉ nghỉ việc',
            'Thời gian chính thức',
        ];
    }

    public function caculateDate($startDate, $endDate)
    {
        $days = (((strtotime($endDate) - strtotime($startDate)) / 86400) % 30);
        $months = (((strtotime($endDate) - strtotime($startDate)) / (86400 * 30)) % 12);
        $year = (int)((strtotime($endDate) - strtotime($startDate)) / (86400 * 365));

        $date = '';
        if (!empty($year) && $year > 0) {
            $date .= $year . ' Năm ';
        }

        if (!empty($months) && $months > 0) {
            $date .= $months . ' Tháng ';
        }

        if (!empty($days) && $days > 0) {
            $date .= $days . ' Ngày';
        }

        return $date;
    }

}
