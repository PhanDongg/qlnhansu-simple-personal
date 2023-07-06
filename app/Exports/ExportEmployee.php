<?php

namespace App\Exports;

use App\Models\Employee;
use DateTime;
use Maatwebsite\Excel\Concerns\FromCollection;
use Maatwebsite\Excel\Concerns\WithHeadings;
use Carbon\Carbon;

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
            $employee->date_of_birth = Carbon::createFromFormat('Y-m-d', $employee->date_of_birth)->format('d/m/Y');

            $employee->apprentice_day = $this->formatDate($employee->apprentice_day);
            $employee->probation_day = $this->formatDate($employee->probation_day);
            $employee->official_day = $this->formatDate($employee->official_day);
            $employee->quit_job_day = $this->formatDate($employee->quit_job_day);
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
            'Ngày nghỉ việc',
            'Thời gian chính thức',
        ];
    }

    public function caculateDate($startDate, $endDate)
    {
        if (!empty($startDate) && !empty($endDate)) {
            $date1 = new DateTime($startDate);
            $date2 = new DateTime($endDate);
            $date = $date1->diff($date2);
            $strDate = '';
            if (!empty($date->y)) {
                $strDate .= $date->y . ' Năm ';
            }

            if (!empty($date->m)) {
                $strDate .= $date->m . ' Tháng ';
            }

            if (!empty($date->d)) {
                $strDate .= $date->d . ' Ngày';
            }

            return $strDate;
        }

//        return $date;
    }

    function formatDate($date){
        $dateNeedFormat = !empty($date) ? Carbon::createFromFormat('Y-m-d', $date) : null;
        return $dateNeedFormat ? $dateNeedFormat->format('d/m/Y') : null;
    }

}
