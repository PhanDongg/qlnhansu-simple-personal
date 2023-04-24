<?php

namespace App\Exports;

use App\Models\Employee;
use Maatwebsite\Excel\Concerns\FromCollection;
use Maatwebsite\Excel\Concerns\WithHeadings;

class ExportLeaveDiary implements FromCollection, WithHeadings
{
    protected $year;

    public function __construct($year)
    {
        $this->year = $year;
    }

    /**
     * @return \Illuminate\Support\Collection
     */
    public function collection()
    {
        $employees = Employee::selectRaw("id,name")->get();

        $yearNow = date("Y");

        if ($this->year == $yearNow) {
            $month = date("m");
        } else {
            $month = 12;
        }

        foreach ($employees as $employee) {
            // Lấy ra số ngày nghỉ phép của cả năm
//            $diary = Diary::getLastSalaryOfTheMonthOfEmployee($employee->id, $month, $this->year); //Employee::findOrFail($request->employee_id)->diary()->first();
//            $total_days_off_year = isset($diary->number_days_leave) ? $diary->number_days_leave : 0;


            $oftenDay = Employee::findOrFail($employee->id)->timekeep()
                ->filterWhereYear('break_time', '=', $this->year)
                ->where('maternity', 'no')->orderby('id', 'desc')->get();
            $countDay = $oftenDay->sum('number_days_off');

            $maternity = Employee::findOrFail($employee->id)->timekeep()
                ->filterWhereYear('break_time', '=', $this->year)
                ->where('maternity', 'yes')->orderby('id', 'desc')->get();
            $countMaternity = $maternity->sum('number_days_off');

            $employeeDb = Employee::findOrFail($employee->id)->diary()->where('applicable_date', '<=', now())->orderby('applicable_date', 'desc')->first();
            $employeeModel = Employee::where('id', $employee->id)
                ->whereYear('official_day', '<', $yearNow)->first();

            $total_days_off_year = 0;
            if (!empty($employeeModel)) {
                $yearOfficial = date("Y", strtotime($employeeModel->official_day));
                $monthOfficial = date("m", strtotime($employeeModel->official_day));
                if (($this->year - $yearOfficial) == 1) {
                    $total_days_off_year = 12 - $monthOfficial + 1;
                } else {
                    $total_days_off_year = 12;
                }
            }

            if ($employeeDb != null) {
                $offDay = $employeeDb->number_days_leave;
            } else {
                $offDay = 0;

            }
            $extraLeave = 0;
            // Tính hiệu số
            $diff = $countDay - $offDay;
            if ($diff > 0) {
                $extraLeave = $diff;
            }
            $employee->total_days_off_year = $total_days_off_year;
            $employee->oftenDay = $countDay;
            $employee->maternity = $countMaternity;
            $employee->extraLeave = $extraLeave;
            unset($employee['id']);
        }

        return $employees;
    }

    public function headings(): array
    {
        return [
            'Họ Tên',
            'Tổng số ngày phép',
            'Nghỉ thường',
            'Nghỉ thai sản',
            'Nghỉ vượt phép'
        ];
    }

}
