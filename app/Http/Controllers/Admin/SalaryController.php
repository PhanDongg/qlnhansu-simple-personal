<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Diary;
use App\Models\Employee;
use App\Models\Salary;
use App\Models\Timekeep;
use App\Models\WorkDay;
use Carbon\Carbon;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Maatwebsite\Excel\Facades\Excel;
use App\Exports\ExportSalary;
use Validator;

class SalaryController extends Controller {

    /**
     * Display a listing of the resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function index(Request $request) {
        $user = Auth::user();
        if (!$user->isAdmin() && !$user->isAccountant()) {
            return view('errors.403');
        }

        $builder = Salary::filterWhere('month', '=', $request->month)
                ->filterWhere('year', '=', $request->year)
                ->filterWhere('status', '=', $request->status);
        if ($request->name) {
            $builder->whereHas('employee', function($q) use ($request) {
                $q->where('name', 'like', '%' . $request->name . '%');
            });
        }

        $salary = $builder->orderby('year', 'desc', 'month', 'asc')->paginate(env('LIMIT_RECORD_PAGE', 20));
        // dd($salary);
        //sortBy('employee.name')

        return view('admin.salary.list', compact('salary'));
    }

    /**
     * Show the form for creating a new resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function create() {
        $user = Auth::user();
        if (!$user->isAdmin() && !$user->isAccountant()) {
            return view('errors.403');
        }
        $employeeList = Salary::getListEmployeeNeedCreateSalary(Carbon::now()->month, Carbon::now()->year);
        return view('admin.salary.add', compact('employeeList'));
    }

    // Duyệt lương tháng
    public function checkArticles(Request $request) {
        $user = Auth::user();
        if (!$user->isAdmin() && !$user->isAccountant()) {
            return view('errors.403');
        }
        $approval_date = Carbon::now();
        $ids = $request->options;
        $count = 0;
        $salary = Salary::find($ids);
        try {
            foreach ($salary as $sa) {
                if ($sa->status == 0) {
                    $sa->status = 1;
                    $sa->approval_date = $approval_date;
                    $count += 1;
                    $sa->save();
                }
            }
            if($count != 0) {
                return response()->json("Duyệt thành công lương của một nhóm nhân viên được chọn");
            }
            else {
                return response()->json("Lương đã được duyệt");
            }

        } catch (\Exception $e) {
            //throw $e;
            return response()->json($e);
        }
    }


    //Lấy ra danh sách nhân viên chưa tính lương trong khoảng thời gian
    public function getEmployee(Request $request) {
        $user = Auth::user();
        if (!$user->isAdmin() && !$user->isAccountant()) {
            return view('errors.403');
        }
        $getEmployee = Employee::select(['id', 'name'])->whereDoesntHave('salary', function ($q) use ($request) {
                    $q->where('month', $request->month)->where('year', $request->year)->where('employee_id', '!=', $request->employee_id);
                })->active()->orderBy('name', 'DESC')->get();
        if ($getEmployee) {
            return response()->json($getEmployee);
        } else {
            return response()->json([]);
        }
    }

    //Lấy ra số ngày nghỉ phép có lương
    public function getNumber(Request $request) {
        $user = Auth::user();
        if (!$user->isAdmin() && !$user->isAccountant()) {
            return view('errors.403');
        }

        $paid_leave = 0;
        $unpaid_leave = 0;
        // Lấy ra số ngày công của tháng
        $number_working_day = WorkDay::where('month', $request->month)
                ->where('year', $request->year)
                ->sum('number_day');

        // Lấy ra số ngày nghỉ phép của cả năm
        $diary = Diary::getLastSalaryOfTheMonthOfEmployee($request->employee_id, $request->month, $request->year); //Employee::findOrFail($request->employee_id)->diary()->first();
        $total_days_off_year = isset($diary->number_days_leave) ? $diary->number_days_leave : 0;

        // Lấy ra số ngày nghỉ tháng hiện tại loại bỏ chế độ thai sản
        $current_month_day = Timekeep::whereMonth('break_time', '=', $request->month)
                        ->where('maternity', 'no')
                        ->whereYear('break_time', '=', $request->year)
                        ->whereHas('employee', function ($q) use ($request) {
                            $q->where('id', $request->employee_id);
                        })->sum('number_days_off');

        // Lấy ra số ngày nghỉ tháng hiện tại
        $current_month_days = Timekeep::whereMonth('break_time', '=', $request->month)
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
                            $current_month_days,
                            $number_working_day,
                ]);
            } else {
                $paid_leave = $current_month_day;
                return response()->json([
                            $paid_leave,
                            $current_month_days,
                            $number_working_day,
                ]);
            }
        } else {

            // Lấy ra tổng số ngày nghỉ của tháng trước đó và hiện tại
            $total_days_off = Timekeep::whereRaw('DATE_FORMAT(break_time,"%m") BETWEEN 1 AND ' . $request->month)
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
                            $current_month_days,
                            $number_working_day,
                ]);
            } else if ($diff < 0) {
                $diffSmall = $total_days_off_year - $total_leave_last_month;
                if ($diffSmall > 0) {
                    $paid_leave = $diffSmall;
                    return response()->json([
                                $paid_leave,
                                $current_month_days,
                                $number_working_day,
                    ]);
                } else if ($diffSmall <= 0) {
                    return response()->json([
                                $paid_leave,
                                $current_month_days,
                                $number_working_day,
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
    public function store(Request $request) {
        $user = Auth::user();
        if (!$user->isAdmin() && !$user->isAccountant()) {
            return view('errors.403');
        }
        $employee_id = $request->employee_id;

        $this->validator($request->all())->validate();

        $work_day = $request->number_days_month;
        $paid_leave = $request->paid_leave;
        $unpaid_leave = $request->unpaid_leave;
        $fixedNumberOfDaysOff = $request->fixed_number_of_days_off;
        $overtime_pay = str_replace(',', '', $request->overtime_pay);
        $project_manager_salary = str_replace(',', '', $request->project_manager_salary);
        $improvised = str_replace(',', '', $request->improvised);
        $bonus_work_result = str_replace(',', '', $request->bonus_work_result);
        $note_bonus_work_result = str_replace(',', '', $request->note_bonus_work_result);
        $other_benefits = str_replace(',', '', $request->other_benefits);
        $approval_date = isset($request->approval_date) ? date("Y-m-d", strtotime(str_replace('/', '-', $request->approval_date))) : null;
        $diaryList = Diary::getListSalaryOfTheMonthOfEmployee($employee_id, $request->month, $request->year);
        $insurance = 0;
        $union_fund = 0;
        $salary_last_year = 0;
//         dd($diaryList);
        if (count($diaryList) > 0) {
            //Tối xử lý thêm ở đây
            $total_salary_l1 = [];
            $i = 0;
            foreach ($diaryList as $diary) {

                $number_working_days = Timekeep::getActualNumberWorkingDaysOfMonth($employee_id, $request->month, $request->year, $diary->applicable_date, $diary->end_date);
                $month_salary = str_replace(',', '', $diary->month_salary);
                $subsidy = str_replace(',', '', $diary->subsidy);
                $number_working_day = isset($number_working_days['number_working_day']) ? $number_working_days['number_working_day'] : 0;
                $number_break_day = isset($number_working_days['number_break_day']) ? $number_working_days['number_break_day'] : 0;
                $total_actual_working_days = $number_working_day - ($number_break_day + $fixedNumberOfDaysOff);
                $total_salary_l1[$i]['month_salary'] = (($month_salary) / ($work_day - $fixedNumberOfDaysOff)) * $total_actual_working_days;
                $total_salary_l1[$i]['subsidy'] = (($subsidy) / ($work_day - $fixedNumberOfDaysOff)) * $total_actual_working_days;
                //$total_actual_working_days_final = $total_actual_working_days - $fixedNumberOfDaysOff;
                $total_salary_l1[$i]['note'] = "<p>L1{$i}: Tính cho $total_actual_working_days trên tổng {($work_day - $fixedNumberOfDaysOff)} ngày làm việc với mức lương: $diary->month_salary</p>";
                $insurance = str_replace(',', '', $diary->insurance);
                $union_fund = str_replace(',', '', $diary->union_fund);
                $salary_last_year = str_replace(',', '', $diary->salary_last_year);
                $i++;
            }


            $leave_salary = ($paid_leave / ($work_day - $fixedNumberOfDaysOff)) * $salary_last_year;
            //$holiday_salary = (($month_salary + $subsidy) / $work_day) * $unpaid_leave;
            $total_salary = 0;
            $total_subsidy = 0;
            $month_salary = 0;
            $note_l1 = '';
            foreach ($total_salary_l1 as $key => $item) {
                $month_salary += isset($item['month_salary']) ? $item['month_salary'] : 0;
                $total_subsidy += isset($item['subsidy']) ? $item['subsidy'] : 0;
                $note_l1 .= isset($item['note']) ? $item['note'] : '';
            }
            $total_salary = $month_salary + $total_subsidy;

            $received_salary = ($total_salary + $leave_salary + $overtime_pay + $project_manager_salary + $bonus_work_result + (float)$other_benefits) - ($insurance + $union_fund) - $improvised;
            $received_salary = number_format($received_salary, 0, '.', ',');

            $data = array();
            $data['employee_id'] = $employee_id;
            $data['month'] = $request->month;
            $data['year'] = $request->year;
            $data['status'] = isset($request->status) ? $request->status : 0;
            $data['approval_date'] = $approval_date;
            $data['data_salary'] = json_encode([
                'total_salary_l1' => $total_salary_l1,
                'work_day' => $work_day,
                'paid_leave' => $paid_leave,
                'unpaid_leave' => $unpaid_leave,
                'project_manager_salary' => $project_manager_salary,
                'other_benefits' => $other_benefits,
                'other_benefits_note' => $request->other_benefits_note,
                'improvised' => $improvised,
                'bonus_work_result' => $bonus_work_result,
                'note_bonus_work_result' => $note_bonus_work_result??'',
                'month_salary' => $month_salary,
                'total_salary' => $total_salary,
                'total_subsidy' => $total_subsidy,
                'leave_salary' => $leave_salary,
                'overtime_pay' => $overtime_pay,
                'note_l1' => $note_l1,
                'insurance' => $insurance,
                'union_fund' => $union_fund,
                'received_salary' => $received_salary,
                'salary_last_year' => $salary_last_year,
                'fixed_number_of_days_off' => $fixedNumberOfDaysOff,
            ]);
            // dd($data);
            $db = Salary::create($data);
            if ($db) {
                return redirect()->back()->with('success', 'Thêm mới thành công');
            } else {
                return redirect()->back()->with('error', 'Thêm mới không thành công');
            }
        } else {

            return redirect()->back()->with('error', 'Chưa có nhật ký lương nhân viên');
        }
    }

    /**
     * Display the specified resource.
     *
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function show($id) {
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
    public function edit($id) {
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
    public function update(Request $request, $id) {
        $user = Auth::user();
        if (!$user->isAdmin() && !$user->isAccountant()) {
            return view('errors.403');
        }

        $employee_id = $request->employee_id;
        $work_day = $request->number_days_month;
        $paid_leave = $request->paid_leave;
        $unpaid_leave = $request->unpaid_leave;
        $fixedNumberOfDaysOff = $request->fixed_number_of_days_off;
        $overtime_pay = str_replace(',', '', $request->overtime_pay);
        $project_manager_salary = str_replace(',', '', $request->project_manager_salary);
        $improvised = str_replace(',', '', $request->improvised);
        $bonus_work_result = str_replace(',', '', $request->bonus_work_result);
        $note_bonus_work_result = $request->note_bonus_work_result;
        $approval_date = isset($request->approval_date) ? 		date("Y-m-d", strtotime(str_replace('/', '-', $request->approval_date)))  : null;
        $other_benefits = str_replace(',', '', $request->other_benefits);

        $diaryList = Diary::getListSalaryOfTheMonthOfEmployee($employee_id, $request->month, $request->year); //Employee::find($id)->diary()->orderby('id', 'DESC')->first()
        $insurance = 0;
        $union_fund = 0;
        $salary_last_year = 0;
        if (count($diaryList) > 0) {
            //Tối xử lý thêm ở đây
            $total_salary_l1 = [];
            $i = 0;

            foreach ($diaryList as $diary) {

                $number_working_days = Timekeep::getActualNumberWorkingDaysOfMonth($employee_id, $request->month, $request->year, $diary->applicable_date, $diary->end_date);
                $month_salary = str_replace(',', '', $diary->month_salary);
                $subsidy = str_replace(',', '', $diary->subsidy);
                $number_working_day = isset($number_working_days['number_working_day']) ? $number_working_days['number_working_day'] : 0;
                $number_break_day = isset($number_working_days['number_break_day']) ? $number_working_days['number_break_day'] : 0;
                //$numberWork = $number_working_day - $number_break_day;
                $total_actual_working_days = $number_working_day - ($number_break_day + $fixedNumberOfDaysOff);
                $total_salary_l1[$i]['month_salary'] = ($month_salary / ($work_day- $fixedNumberOfDaysOff)) * $total_actual_working_days;
                $total_salary_l1[$i]['subsidy'] = ($subsidy / ($work_day - $fixedNumberOfDaysOff)) * $total_actual_working_days;

                //$total_actual_working_days_final = $total_actual_working_days - $fixedNumberOfDaysOff;

                $total_salary_l1[$i]['note'] = "<p>L1{$i}: Tính cho $total_actual_working_days  trên tổng {($work_day- $fixedNumberOfDaysOff)} ngày làm việc với mức lương: $diary->month_salary/tháng</p>";
                $insurance = str_replace(',', '', $diary->insurance);
                $union_fund = str_replace(',', '', $diary->union_fund);
                $salary_last_year = str_replace(',', '', $diary->salary_last_year);
                $i++;
            }

            $leave_salary = ($paid_leave / ($work_day - $fixedNumberOfDaysOff)) * $salary_last_year;
            //$holiday_salary = (($month_salary + $subsidy) / $work_day) * $unpaid_leave;
            $total_salary = 0;
            $total_subsidy = 0;
            $month_salary = 0;
            $note_l1 = '';
            foreach ($total_salary_l1 as $key => $item) {
                $month_salary += isset($item['month_salary']) ? $item['month_salary'] : 0;
                $total_subsidy += isset($item['subsidy']) ? $item['subsidy'] : 0;
                $note_l1 .= isset($item['note']) ? $item['note'] : '';
            }
            $total_salary = $month_salary + $total_subsidy;

            $received_salary = ($total_salary + $leave_salary + $overtime_pay + $project_manager_salary + $bonus_work_result + (float)$other_benefits) - ($insurance + $union_fund) - $improvised;
            $received_salary = number_format($received_salary, 0, '.', ',');

            $data = array();
            $data['employee_id'] = $employee_id;
            $data['month'] = $request->month;
            $data['year'] = $request->year;
            $data['status'] = isset($request->status) ? $request->status : 0;
            $data['approval_date'] = $approval_date;
            $data['data_salary'] = json_encode([
                'total_salary_l1' => $total_salary_l1,
                'work_day' => $work_day,
                'paid_leave' => $paid_leave,
                'unpaid_leave' => $unpaid_leave,
                'overtime_pay' => $overtime_pay,
                'project_manager_salary' => $project_manager_salary,
                'other_benefits' => $other_benefits,
                'other_benefits_note' => $request->other_benefits_note??'',
                'improvised' => $improvised,
                'bonus_work_result' => $bonus_work_result,
                'note_bonus_work_result' => $note_bonus_work_result,
                'month_salary' => $month_salary,
                'total_salary' => $total_salary,
                'total_subsidy' => $total_subsidy,
                'leave_salary' => $leave_salary,
                //'holiday_salary' => $holiday_salary,
                'note_l1' => $note_l1,
                'insurance' => $insurance,
                'union_fund' => $union_fund,
                'received_salary' => $received_salary,
                'salary_last_year' => $salary_last_year,
                'fixed_number_of_days_off' => $fixedNumberOfDaysOff,
            ]);
            // dd($data);
            $db = Salary::find($id)->update($data);
            if ($db) {
                return redirect()->back()->with('success', 'Cập nhật thành công');
            } else {
                return redirect()->back()->with('error', 'Cập nhật không thành công');
            }
        } else {
            return redirect()->back()->with('error', 'Chưa có nhật ký lương nhân viên');
        }
    }

    /**
     * Remove the specified resource from storage.
     *
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function destroy($id) {
        $user = Auth::user();
        if (!$user->isAdmin() && !$user->isAccountant()) {
            return view('errors.403');
        }
        $delete = Salary::find($id)->delete();
        if ($delete) {
            return Redirect()->back()->with('success', 'Xóa thành công');
        } else {
            return Redirect()->back()->with('error', 'Xóa không thành công');
        }
    }

    // Change status button
    public function changeStatus(Request $request) {
        $salary = Salary::find($request->salary_id);
        $month = $salary->month;
        $year = $salary->year;
        $employee = $salary->employee->name;
        try {
            $salary->status = $request->status;
            $salary->approval_date = date('Y-m-d');
            $salary->save();
            if ($request->status == 1) {
                return response()->json("Lương tháng [$month]/[$year] của $employee đã được duyệt");
            } else {
                return response()->json("Lương tháng [$month]/[$year] của $employee đã tắt duyệt");
            }
        } catch (\Exception $e) {
            //throw $e;
            return response()->json($e);
        }
    }

    public function deleteAll(Request $request) {

        $user = Auth::user();
        if(!$user->isAdmin() && !$user->isAccountant()){
            return view('errors.403');
        }

        $ids = $request->options;
        $salary = Salary::find($ids);
        try {
            foreach ($salary as $sa) {
                  $sa->delete();
            }
            return response()->json("Xóa thành công lương của một nhóm nhân viên được chọn");
        } catch (\Exception $e) {
            throw $e;
        }
    }

    // export excel
    public function export(Request $request) {
        return Excel::download(new ExportSalary($request), 'salary.xlsx');
    }

    protected function validator(array $data)
    {
        $message = array(
            'number_days_month.min' => 'Tổng số ngày công phải lớn hơn 0',
        );

        return Validator::make($data, [
            'number_days_month' => 'required|integer|min:1'
        ],$message);
    }

}
