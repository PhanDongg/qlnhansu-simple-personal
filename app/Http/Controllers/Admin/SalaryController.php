<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Diary;
use App\Models\Employee;
use App\Models\Salary;
use App\Models\Timekeep;
use Carbon\Carbon;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class SalaryController extends Controller
{
    /**
     * Display a listing of the resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function index(Request $request)
    {
        $user = Auth::user();
        if (!$user->isAdmin() && !$user->isAccountant()) {
            return view('errors.403');
        }
        // dd($request->all());
        if ($request->input()) {
            $year = Carbon::now()->year;

            // Hiển thị danh sách lương tháng theo tên
            if ($request->name and $request->month == null and $request->year == null) {
                $salary = Salary::where('year', '=', $year)
                    ->whereHas('employee', function ($q) use ($request) {
                        $q->where('name', 'like', '%' . $request->input('name') . '%');
                    })
                    ->orderby('id', 'desc')
                    ->paginate(10);
                return view('admin.salary.list', compact('salary'));
            }
            //Hiển thị theo tên và tháng
            else if ($request->name and $request->month) {
                $salary = Salary::where('month', '=', $request->input('month'))
                    ->where('year', '=', $year)
                    ->whereHas('employee', function ($q) use ($request) {
                        $q->where('name', 'like', '%' . $request->input('name') . '%');
                    })
                    ->orderby('id', 'desc')
                    ->paginate(10);
                return view('admin.salary.list', compact('salary'));
            }
            // Hiển thị theo tên và năm
            elseif ($request->name and $request->year) {
                $salary = Salary::where('year', '=', $year)
                    ->whereHas('employee', function ($q) use ($request) {
                        $q->where('name', 'like', '%' . $request->input('name') . '%');
                    })
                    ->orderby('id', 'desc')
                    ->paginate(10);
                return view('admin.salary.list', compact('salary'));
            }
            // Hiển thị theo tháng
            elseif ($request->month) {
                $salary = Salary::where('month', '=', $request->input('month'))
                    ->where('year', '=', $year)
                    ->orderby('id', 'desc')
                    ->paginate(10);
                return view('admin.salary.list', compact('salary'));
            }
            // Hiển thị theo năm
            elseif ($request->year) {
                $salary = Salary::where('year', '=', $request->input('year'))
                    ->orderby('id', 'desc')
                    ->paginate(10);
                return view('admin.salary.list', compact('salary'));
            } else {
                $salary = Salary::orderby('id', 'desc')->get();
                return view('admin.salary.list', compact('salary'));
            }
        } else {
            $salary = Salary::orderby('id', 'desc')->get();
            return view('admin.salary.list', compact('salary'));
        }
    }

    /**
     * Show the form for creating a new resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function create()
    {
        $user = Auth::user();
        if (!$user->isAdmin() && !$user->isAccountant()) {
            return view('errors.403');
        }
        $employeeList = Salary::getListEmployeeNeedCreateSalary(Carbon::now()->month, Carbon::now()->year);
        return view('admin.salary.add', compact('employeeList'));
    }


    //Lấy ra danh sách nhân viên chưa tính lương trong khoảng thời gian
    public function getEmployee(Request $request)
    {
        $user = Auth::user();
        if (!$user->isAdmin() && !$user->isAccountant()) {
            return view('errors.403');
        }
        $getEmployee = Employee::select(['id', 'name'])->whereDoesntHave('salary', function ($q) use ($request) {
            $q->where('month', $request->month)->where('year', $request->year);
        })->orderBy('name', 'DESC')->get();
        if ($getEmployee) {
            return response()->json($getEmployee);
        } else {
            return response()->json([]);
        }
    }

    //Lấy ra số ngày nghỉ phép có lương
    public function getNumber(Request $request)
    {
        $user = Auth::user();
        if (!$user->isAdmin() && !$user->isAccountant()) {
            return view('errors.403');
        }

        $paid_leave = 0;
        $unpaid_leave = 0;

        // Lấy ra số ngày nghỉ phép của cả năm
        $diary = Diary::getLastSalaryOfTheMonthOfEmployee($request->employee_id, $request->month, $request->year); //Employee::findOrFail($request->employee_id)->diary()->first();
        $total_days_off_year = isset($diary->number_days_leave) ? $diary->number_days_leave : 0;

        // Lấy ra số ngày nghỉ tháng hiện tại
        $current_month_day = Timekeep::whereMonth('break_time', '=', $request->month)
            ->where('maternity', 'no')
            ->whereYear('break_time', '=', $request->year)
            ->whereHas('employee', function ($q) use ($request) {
                $q->where('id', $request->employee_id);
            })->sum('number_days_off');

        // So sánh tháng đầu
        if ($request->month == 1) {
            $diff = $total_days_off_year - $current_month_day;
            if ($diff < 0) {
                return response()->json([
                    $total_days_off_year,
                    $current_month_day,
                ]);
            } else {
                $paid_leave = $current_month_day;
                return response()->json([
                    $paid_leave,
                    $current_month_day,
                ]);
            }
        } else {

            // Lấy ra tổng số ngày nghỉ của tháng trước đó và hiện tại
            $total_days_off =  Timekeep::whereRaw('DATE_FORMAT(break_time,"%m") BETWEEN 1 AND ' . $request->month)
                ->whereYear('break_time', '=', $request->year)
                ->where('maternity', 'no')
                ->whereHas('employee', function ($q) use ($request) {
                    $q->where('id', $request->employee_id);
                })->sum('number_days_off');

            // Tổng ngày nghỉ các tháng trước
            $total_leave_last_month = Timekeep::whereRaw('DATE_FORMAT(break_time,"%m") BETWEEN 1 AND ' . ($request->month - 1))
                ->whereYear('break_time', '=', $request->year)
                ->where('maternity', 'no')
                ->whereHas('employee', function ($q) use ($request) {
                    $q->where('id', $request->employee_id);
                })->sum('number_days_off');

            // Tính hiệu số
            $diff = $total_days_off_year - $total_days_off;
            if ($diff >= 0) {
                // Ngày nghỉ có lương bằng ngày nghỉ không lương
                $paid_leave = $current_month_day;
                return response()->json([
                    $paid_leave,
                    $current_month_day,
                ]);
            } else if ($diff < 0) {
                $diffSmall =  $total_days_off_year - $total_leave_last_month;
                if ($diffSmall > 0) {
                    $paid_leave = $diffSmall;
                    return response()->json([
                        $paid_leave,
                        $current_month_day,
                    ]);
                } else if ($diffSmall <= 0) {
                    return response()->json([
                        $paid_leave,
                        $current_month_day,
                    ]);
                }
            }
        }
    }

    /**
     * Store a newly created resource in storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @return \Illuminate\Http\Response
     */
    public function store(Request $request)
    {
        $user = Auth::user();
        if (!$user->isAdmin() && !$user->isAccountant()) {
            return view('errors.403');
        }

        // dd($request->all());
        $id = $request->employee_id;
        $work_day = $request->number_days_month;
        $paid_leave = $request->paid_leave;
        $unpaid_leave  = $request->unpaid_leave;
        $overtime_pay  = str_replace(',', '', $request->overtime_pay);
        $project_manager_salary  = str_replace(',', '', $request->project_manager_salary);
        $improvised  = str_replace(',', '', $request->improvised);

        $diaryList = Diary::getListSalaryOfTheMonthOfEmployee($request->employee_id, $request->month, $request->year); //Employee::find($id)->diary()->orderby('id', 'DESC')->first();

        if ($diaryList) {
            //Tối xử lý thêm ở đây
            foreach ($diaryList as $diary) {
                $month_salary  = str_replace(',', '', $diary->month_salary);
                $subsidy  = str_replace(',', '', $diary->subsidy);
                $insurance  = str_replace(',', '', $diary->insurance);
                $union_fund  = str_replace(',', '', $diary->union_fund);
                $salary_last_year  = str_replace(',', '', $diary->salary_last_year);
            }

            $leave_salary = ($paid_leave / $work_day) * $salary_last_year;
            $holiday_salary = (($month_salary + $subsidy) / $work_day) * $unpaid_leave;
            $total_salary = ($month_salary + $subsidy) - $holiday_salary;
            $received_salary = ($total_salary + $leave_salary + $overtime_pay + $project_manager_salary) - ($insurance  + $union_fund) - $improvised;
            $received_salary = number_format($received_salary, 0, '.', ',');

            $data = array();
            $data['employee_id'] = $id;
            $data['month'] = $request->month;
            $data['year'] = $request->year;
            $data['status'] = $status;
            $data['data_salary'] = json_encode([
                'work_day' => $work_day,
                'paid_leave' => $paid_leave,
                'unpaid_leave' => $unpaid_leave,
                'month_salary' => $month_salary,
                'subsidy' => $subsidy,
                'leave_salary' => $leave_salary,
                'project_manager_salary' => $project_manager_salary,
                'overtime_pay' => $overtime_pay,
                'improvised' => $improvised,
                'holiday_salary' => $holiday_salary,
                'insurance' => $insurance,
                'union_fund' => $union_fund,
                'total_salary' => $total_salary,
                'received_salary' => $received_salary,
                'salary_last_year' => $salary_last_year,
            ]);
            $db = Salary::create($data);
            if ($db) {
                return redirect()->back()->with('success', 'Thêm mới thành công');
            } else {
                return redirect()->back()->with('errors', 'Thêm mới không thành công');
            }
        } else {
            return redirect()->back()->with('errors', 'Chưa có nhật ký lương nhân viên');
        }
    }

    /**
     * Display the specified resource.
     *
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function show($id)
    {
        $user = Auth::user();
        if (!$user->isAdmin() && !$user->isAccountant()) {
            return view('errors.403');
        }
        $salary = Salary::find($id);
        $dataSalary = json_decode($salary->data_salary);
        return view('pdf-view', compact('salary', 'dataSalary'));
    }

    /**
     * Show the form for editing the specified resource.
     *
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function edit($id)
    {
        $user = Auth::user();
        if (!$user->isAdmin() && !$user->isAccountant()) {
            return view('errors.403');
        }
        $salary = Salary::find($id);
        $dataSalary = json_decode($salary->data_salary);
        return view('admin.salary.edit', compact('salary', 'dataSalary'));
    }

    /**
     * Update the specified resource in storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function update(Request $request, $id)
    {
        $user = Auth::user();
        if (!$user->isAdmin() && !$user->isAccountant()) {
            return view('errors.403');
        }

        $employee_id = $request->employee_id;
        $work_day = $request->number_days_month;
        $paid_leave = $request->paid_leave;
<<<<<<< HEAD
        $unpaid_leave  = $request->unpaid_leave;
        $project_manager_salary  = str_replace(',', '', $request->project_manager_salary);
        $overtime_pay  = str_replace(',', '', $request->overtime_pay);
        $improvised  = str_replace(',', '', $request->improvised);

        $diary = Employee::find($employee_id)->diary()->orderby('id', 'desc')->first();
        if ($diary) {
            $month_salary  = str_replace(',', '', $diary->month_salary);
            $subsidy  = str_replace(',', '', $diary->subsidy);
            $insurance  = str_replace(',', '', $diary->insurance);
            $union_fund  = str_replace(',', '', $diary->union_fund);
            $salary_last_year  = str_replace(',', '', $diary->salary_last_year);

            $leave_salary = ($paid_leave / $work_day) * $salary_last_year;
            $holiday_salary = (($month_salary + $subsidy) / $work_day) * $unpaid_leave;
=======
        $unpaid_leave  = $request->unpaid_leave ;
        $project_manager_salary  = str_replace(',','', $request->project_manager_salary );
        $overtime_pay  = str_replace(',','', $request->overtime_pay );
        $improvised  = str_replace(',','', $request->improvised );
        $status = $request->status;
        if(isset($status)) {
            $status = Salary::STATUS_ACTIVE;
        }
        else {
            $status = Salary::STATUS_NOT_ACTIVE;
        }

        $diary = Employee::find($employee_id)->diary()->orderby('id','desc')->first();
        if($diary) {
                $month_salary  = str_replace(',','',$diary->month_salary );
                $subsidy  = str_replace(',','',$diary->subsidy );
                $insurance  = str_replace(',','',$diary->insurance );
                $union_fund  = str_replace(',','',$diary->union_fund );
                $salary_last_year  = str_replace(',','',$diary->salary_last_year );

            $leave_salary = ($paid_leave/$work_day ) * $salary_last_year;
            $holiday_salary = (($month_salary + $subsidy) / $work_day ) * $unpaid_leave;
>>>>>>> c064b53cd1e362e6cfcd7ade53c2855e03e4abf9
            $total_salary = ($month_salary + $subsidy) - $holiday_salary;
            $received_salary = ($total_salary + $leave_salary + $project_manager_salary + $overtime_pay) - ($insurance  + $union_fund) - $improvised;
            $received_salary = number_format($received_salary, 0, '.', ',');

            $data = array();
            $data['employee_id'] = $employee_id;
            $data['month'] = $request->month;
            $data['year'] = $request->year;
            $data['status'] = $status;
            $data['data_salary'] = json_encode([
                'work_day' => $work_day,
                'paid_leave' => $paid_leave,
                'unpaid_leave' => $unpaid_leave,
                'month_salary' => $month_salary,
                'subsidy' => $subsidy,
                'leave_salary' => $leave_salary,
                'project_manager_salary' => $project_manager_salary,
                'overtime_pay' => $overtime_pay,
                'improvised' => $improvised,
                'holiday_salary' => $holiday_salary,
                'insurance' => $insurance,
                'union_fund' => $union_fund,
                'total_salary' => $total_salary,
                'received_salary' => $received_salary,
                'salary_last_year' => $salary_last_year,
            ]);
            // dd($data);
            $db = Salary::find($id)->update($data);
            if ($db) {
                return redirect()->back()->with('success', 'Cập nhật thành công');
            } else {
                return redirect()->back()->with('errors', 'Cập nhật không thành công');
            }
        } else {
            return redirect()->back()->with('errors', 'Chưa có nhật ký lương nhân viên');
        }
    }

    /**
     * Remove the specified resource from storage.
     *
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function destroy($id)
    {
        $user = Auth::user();
        if (!$user->isAdmin() && !$user->isAccountant()) {
            return view('errors.403');
        }
        $delete = Salary::find($id)->delete();
        if ($delete) {
            return Redirect()->back()->with('success', 'Xóa thành công');
        } else {
            return Redirect()->back()->with('errors', 'Xóa không thành công');
        }
    }
}
