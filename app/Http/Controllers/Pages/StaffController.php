<?php

namespace App\Http\Controllers\Pages;

use App\Http\Controllers\Controller;
use App\Models\Employee;
use App\Models\Salary;
use Carbon\Carbon;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class StaffController extends Controller
{
  public function viewSalary(Request $request) {

    $data = Auth::guard('employee')->user();

    if($request->input()) {

        $list = Employee::findOrFail($data->id)->salary()
        ->where('month','like','%'.$request->input('month').'%')
        ->where('year','like','%'.$request->input('year').'%')
        ->orderby('id','desc')
        ->paginate(10);
        return view('system.view-salary', compact('list'));
    }
    else {
        $list = Employee::findOrFail($data->id)->salary()->where('status', 1)->orderby('id', 'desc')->get();
        return view('system.view-salary', compact('list'));
    }
  }

  public function showSalary($id) {
    $salary = Salary::find($id);
    $data_salary = json_decode($salary->data_salary);
    return view('pdf-view', compact('data_salary','salary'));
  }

  public function viewDiary(Request $request) {
    $year = Carbon::now();
    $data = Auth::guard('employee')->user();
    if($request->input()) {

        // Tổng ngày nghỉ phép của năm
        $employee = Employee::findOrFail($data->id)->diary()->first();
        $offDay = $employee->number_days_leave ;

        // Lấy ra danh sách nghỉ theo tháng và năm
        if($request->year and $request->month) {

            // Tổng ngày nghỉ ứng với tháng năm
            $lists = Employee::findOrFail($data->id)->timekeep()
            ->whereMonth('break_time', $request->month)
            ->whereYear('break_time', $request->year)->orderby('id', 'desc')->get();
            $countDay = $lists->sum('number_days_off');

            // Các ngày nghỉ đã dùng ứng với tháng năm
            $salaryMonth = Employee::findOrFail($data->id)->salary()
            ->where('month', '<=' ,$request->month)
            ->where('year', $request->year)
            ->get();
            $useDay = 0;
            foreach($salaryMonth as $sm) {
                $data =  json_decode($sm->data_salary);
                $useDay += $data->paid_leave ;
            }

            // Tính ngày nghỉ phép còn lại của năm
            $restDay = $offDay - $useDay;
            if($restDay <= 0) {
                $restDay = 0;
                return view('system.view-diary', compact('lists','countDay','offDay','restDay'));
            }
            else {
                return view('system.view-diary', compact('lists','countDay','offDay','restDay'));
            }
        }

        // Lấy ra danh sách nghỉ theo tháng
        else if($request->month) {
            $lists = Employee::findOrFail($data->id)->timekeep()
            ->whereMonth('break_time', $request->month)->orderby('id', 'desc')->get();
            $countDay = '';
            $offDay = '';
            $restDay = '';
            return view('system.view-diary', compact('lists','countDay','offDay','restDay'));
        }

        // lấy ra danh sách nghỉ theo năm
        else {

            // Tổng ngày nghỉ của năm
            $lists = Employee::findOrFail($data->id)->timekeep()
            ->whereYear('break_time', $request->year)->orderby('id', 'desc')->get();
            $countDay = $lists->sum('number_days_off');

            // Các ngày nghỉ đã dùng của năm
            $salaryMonth = Employee::findOrFail($data->id)->salary()
            ->where('year', $request->year)->get();
            $useDay = 0;
            foreach($salaryMonth as $sm) {
                $data =  json_decode($sm->data_salary);
                $useDay += $data->paid_leave ;
            }

            // Tính ngày nghỉ phép còn lại của năm
            $restDay = $offDay - $useDay;
            if($restDay <= 0) {
                $restDay = 0;
                return view('system.view-diary', compact('lists','countDay','offDay','restDay'));
            }
            else {
                return view('system.view-diary', compact('lists','countDay','offDay','restDay'));
            }
        }
    }

    // Lấy ra danh sách nghỉ mặc định
    else {
        $lists = Employee::findOrFail($data->id)->timekeep()
        ->whereYear('break_time', $year->year)
        ->orderby('id', 'desc')->get();
        return view('system.view-diary', compact('lists'));
    }

  }
}
