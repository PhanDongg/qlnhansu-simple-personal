<?php

namespace App\Http\Controllers\Pages;

use App\Http\Controllers\Controller;
use App\Models\Diary;
use App\Models\Employee;
use App\Models\Holiday;
use App\Models\Salary;
use Carbon\Carbon;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;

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
    public function viewDiary(Request $request)
    {

        $current = Carbon::now();
        $data = Auth::guard('employee')->user();


        // Tổng ngày nghỉ phép của năm
        $employee = Employee::findOrFail($data->id)->diary()->where('applicable_date','<=', now())->orderby('applicable_date', 'desc')->first();

        if($employee != null) {
            $offDay = $employee->number_days_leave ;


        }
        else {
            $offDay = 0;

        }

        if($request->input()) {
            //  Năm nghỉ
            $break_year = $request->year;

           //  Ngày nghỉ phép của năm tìm kiếm
           $empNew = Employee::findOrFail($data->id)->diary()->filterWhereMonth('applicable_date','<=', $request->month)
           ->filterWhereYear('applicable_date','=', $request->year)
           ->orderby('applicable_date', 'desc')->first();
           if($empNew != null) {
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
                   return view('system.view-diary', compact('lists','countDay','offDay','extraLeave','countMaternity', 'break_year'));
               } else {
                   $extraLeave = $diff;
                   return view('system.view-diary', compact('lists','countDay','offDay','extraLeave','countMaternity','break_year'));
               }
           }
           else {
               $offDay = 0;
               $countDay = 0;
               // Lấy danh sách nghỉ
               // Tổng ngày nghỉ thường ứng với tháng năm
               $oftenDay = 0;

               // Tổng ngày nghỉ thai sản ứng với tháng năm
               $countMaternity = 0;

               // Tính ngày nghỉ vượt phép
               $extraLeave = 0;

               // Tính hiệu số
               $diff = 0;

               // Danh sách ngày nghỉ
               $lists = Employee::findOrFail($data->id)->timekeep()
               ->filterWhereMonth('break_time', '=', $request->month)
               ->filterWhereYear('break_time', '=', $request->year)
               ->orderby('id', 'desc')->get();

               return view('system.view-diary', compact('lists','countDay','offDay','extraLeave','countMaternity','break_year'));

           }

       }
       else {
             //  Năm nghỉ
             $break_year = $current->year;

           // Lấy danh sách nghỉ
           // Tổng ngày nghỉ thường ứng với năm hiện tại
           $oftenDay = Employee::findOrFail($data->id)->timekeep()
           ->filterWhereYear('break_time', '=', $break_year)
           ->where('maternity', 'no')->orderby('id', 'desc')->get();

           $countDay = $oftenDay->sum('number_days_off');

            // Tổng ngày nghỉ thai sản ứng với năm hiện tại
            $maternity = Employee::findOrFail($data->id)->timekeep()
            ->filterWhereYear('break_time', '=', $request->year)
            ->where('maternity', 'yes')->orderby('id', 'desc')->get();
            $countMaternity = $maternity->sum('number_days_off');



           // Tính ngày nghỉ vượt phép
           $extraLeave = 0;

           // Tính hiệu số
           $diff = $countDay - $offDay;

           // Danh sách ngày nghỉ
             $lists = Employee::findOrFail($data->id)->timekeep()
             ->filterWhereYear('break_time', '=', $break_year)
             ->orderby('id', 'desc')->get();

           if($diff <= 0) {
               return view('system.view-diary', compact('lists','countDay','offDay','extraLeave','countMaternity', 'break_year'));
           } else {
               $extraLeave = $diff;
               return view('system.view-diary', compact('lists','countDay','offDay','extraLeave','countMaternity', 'break_year'));
           }
       }

    }

    // xem danh sách nghỉ lễ
    public function viewHoliday(Request $request) {
        if($request->year) {
            $year = $request->year;
        }
        else {
            $year =  Carbon::now()->year;
        }
        $holidays = Holiday::where('status', 1)->filterWhereYear('applicable_date', '=', $year)->get();
        return view('system.view-holiday', compact('holidays'));
    }

    // xem chi tiết nghỉ lễ
    public function showHoliday($id) {
        $holiday = Holiday::findOrFail($id);
        return response()->json(['data' => $holiday]);
    }

    public function editPassword(Request $request) {
        $request->validate(
            [
                'password' => 'required',
                'confirm_password' => 'required|required_with:password|same:password',
            ],
            [

                'password.required' => 'Mật khẩu không được để trống',
                'confirm_password.required' => 'Nhập lại mật khẩu không được để trống',
                'same' => 'Mật khẩu không trùng khớp',
            ]
        );
        $data = Auth::guard('employee')->user();
        $employee = Employee::findOrFail($data->id);
        try {
            DB::beginTransaction();
            if ($request->input('password') != null) {
                $employee->password = Hash::make($request->input('password'));
            }
            $employee->save();
            DB::commit();
            return response()->json( ['success' =>'Cập nhật mật khẩu thành công']);
        }catch (\Exception $e){
            DB::rollBack();
            throw $e;
        }

    }
}
