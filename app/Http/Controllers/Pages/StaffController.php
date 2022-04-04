<?php

namespace App\Http\Controllers\Pages;

use App\Http\Controllers\Controller;
use App\Models\Diary;
use App\Models\Employee;
use App\Models\Salary;
use Carbon\Carbon;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class StaffController extends Controller
{

    /**
     * create a new controller instance.
     *
     * @return void
     */

     public function __construct()
     {
         $this->middleware('employee');
     }

  public function viewSalary(Request $request) {

    $data = Auth::guard('employee')->user();

        $builder = Employee::findOrFail($data->id)->salary()
        ->filterWhere('month', '=', $request->month)
        ->filterWhere('year', '=', $request->year)
        ->where('status', 1);

        $list = $builder->orderby('id','asc')->paginate(10);

        return view('system.view-salary', compact('list'));
  }


    //Xem danh sách nhật kí nghỉ
    public function viewDiary(Request $request) {
        $year = Carbon::now();
        $data = Auth::guard('employee')->user();

        // Tổng ngày nghỉ phép của năm
        $employee = Employee::findOrFail($data->id)->diary()->where('applicable_date','<=', now())->orderby('applicable_date', 'desc')->first();
        $offDay = $employee->number_days_leave ;

        if($request->input()) {

            // Lấy danh sách nghỉ
            // Tổng ngày nghỉ thường ứng với tháng năm
            $oftenDay = Employee::findOrFail($data->id)->timekeep()
            ->filterWhereMonth('break_time', '=', $request->month)
            ->filterWhereYear('break_time', '=', $request->year)
            ->where('maternity', 'no')->orderby('id', 'desc')->get();
            $countDay = $oftenDay->sum('number_days_off');

             // Tổng ngày nghỉ thai sản ứng với tháng năm
             $maternity = Employee::findOrFail($data->id)->timekeep()
             ->filterWhereMonth('break_time', '=', $request->month)
             ->filterWhereYear('break_time', '=', $request->year)
             ->where('maternity', 'yes')->orderby('id', 'desc')->get();
             $countMaternity = $maternity->sum('number_days_off');

            // Tính ngày nghỉ vượt phép
            $extraLeave = 0;

            // Tính hiệu số
            $diff = $countDay - $offDay;

              // Danh sách ngày nghỉ
              $lists = Employee::findOrFail($data->id)->timekeep()
              ->filterWhereMonth('break_time', '=', $request->month)
              ->filterWhereYear('break_time', '=', $request->year)
              ->orderby('id', 'desc')->get();

            if($diff <= 0) {
                return view('system.view-diary', compact('lists','countDay','offDay','extraLeave','countMaternity'));
            } else {
                $extraLeave = $diff;
                return view('system.view-diary', compact('lists','countDay','offDay','extraLeave','countMaternity'));
            }
        }
        else {
            $lists = Employee::findOrFail($data->id)->timekeep()
            ->whereYear('break_time', $year->year)
            ->orderby('id', 'desc')->get();
            return view('system.view-diary', compact('lists','offDay'));
        }
  }
}
