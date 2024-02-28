<?php

namespace App\Exports;

use App\Models\Salary;
use App\Models\Timekeep;
use Illuminate\Contracts\View\View;
use Illuminate\Http\Request;
use Maatwebsite\Excel\Concerns\FromView;

class ExportTimekeep implements FromView
{

    private $request;

    public function __construct(Request $request)
    {
        $this->request = $request;
    }

    public function view(): View
    {
        $builder = Timekeep::filterWhereMonth('break_time', '=', $this->request->month)//Lọc theo month nếu chọn month không chọn month nó sẽ bỏ qua
        ->filterWhereYear('break_time', '=', $this->request->year);//Lọc theo year nếu chọn year

        if ($this->request->has('name') && !empty($this->request->name)) {
            $builder->whereHas('employee', function ($q) {
                $q->where('name', 'like', '%' . $this->request->input('name') . '%');
            });
        }
        $timekeeps = $builder->orderby('id', 'desc')->paginate(env('LIMIT_RECORD_PAGE',20));

        $count = $builder->sum('number_days_off');
        return view('admin.exports.time-keep', [
            'count'=> $count,
            'timekeeps'=> $timekeeps,
        ]);
    }
}
