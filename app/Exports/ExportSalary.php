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
        ->where('month', '=', $this->request->month)
        ->where('year', '=',  $this->request->year)
        ->get();

        // dd($salary);
        return view('admin.exports.excel-salary', [
            'salary' => $salary
        ]);
    }
}
