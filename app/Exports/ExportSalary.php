<?php

namespace App\Exports;

use App\Models\Salary;
use Illuminate\Contracts\View\View;
use Illuminate\Http\Request;
use  Maatwebsite\Excel\Concerns\FromView;

class ExportSalary implements FromView
{

    private $request;

    public function __construct(Request $request)
    {
        $this->request = $request;
    }

    public function view(): View
    {
        $salary = Salary::select("*")
        ->filterWhere('month', '=', $this->request->month)
        ->filterWhere('year', '=',  $this->request->year)
        ->filterWhere('status', '=',  $this->request->status)->get();

        $month = $this->request->month;
        $year = $this->request->year;
        return view('admin.exports.excel-salary', [
            'salary' => $salary,
            'month' => $month,
            'year'=> $year,
        ]);
    }
}
