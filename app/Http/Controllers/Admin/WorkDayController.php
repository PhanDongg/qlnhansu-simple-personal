<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\WorkDay;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Carbon\Carbon;
use DateTime;

use function GuzzleHttp\Promise\all;

class WorkDayController extends Controller
{
    /**
     * Display a listing of the resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function index(Request $request)
    {
        $user = Auth::user();
        if(!$user->isAdmin() && !$user->isAccountant()){
            return view('errors.403');
        }

        if($request->input()) {
            $count = '';
            $currentYear = Carbon::now();

            if($request->week and $request->month == null and $request->year == null) {
                $workday = WorkDay::where('week', '=', $request->week)
                ->where('year', '=', $currentYear->year)
                ->orderby('id', 'asc')->get();
                $count = $workday->sum('number_day');
                return view('admin.workday.list', compact('workday', 'count'));
            }

            elseif($request->month and $request->week == null and $request->year == null) {
                $workday = WorkDay::where('month', '=', $request->month)
                ->where('year', '=', $currentYear->year)
                ->orderby('id', 'asc')->get();
                $count = $workday->sum('number_day');
                return view('admin.workday.list', compact('workday', 'count'));
            }

            elseif($request->year and $request->month == null and $request->week == null) {
                $workday = WorkDay::where('year', '=', $request->year)
                ->orderby('id', 'asc')->get();
                $count = $workday->sum('number_day');
                return view('admin.workday.list', compact('workday', 'count'));
            }

            elseif($request->year and $request->week and $request->month == null) {
                $workday = WorkDay::where('week', '=', $request->week)
                ->where('year', '=', $request->year)
                ->orderby('id', 'asc')->get();
                $count = $workday->sum('number_day');
                return view('admin.workday.list', compact('workday', 'count'));
            }

            elseif($request->year and $request->month and $request->week == null) {
                $workday = WorkDay::where('month', '=', $request->month)
                ->where('year', '=', $request->year)
                ->orderby('id', 'asc')->get();
                $count = $workday->sum('number_day');
                return view('admin.workday.list', compact('workday', 'count'));
            }

            elseif($request->month and $request->week and $request->year == null ) {
                $workday = WorkDay::where('week', '=', $request->week)
                ->where('month', '=', $request->month)
                ->where('year', '=', $currentYear->year)
                ->orderby('id', 'asc')->get();
                $count = $workday->sum('number_day');
                return view('admin.workday.list', compact('workday', 'count'));
            }

            elseif($request->month and $request->week  and $request->year) {
                $workday = WorkDay::where('week', '=', $request->week)
                ->where('month', '=', $request->month)
                ->where('year', '=',$request->year)
                ->orderby('id', 'asc')->get();
                $count = $workday->sum('number_day');
                return view('admin.workday.list', compact('workday', 'count'));
            }

            else {
                $count = "Không xác định";
                $workday = WorkDay::orderby('id', 'asc')->get();
                return view('admin.workday.list', compact('workday','count'));
            }
        }
        $workday = WorkDay::orderby('id', 'asc')->get();
        return view('admin.workday.list', compact('workday'));
    }


    // get workday
    public function getWorkDay(Request $request) {
        $user = Auth::user();
        if(!$user->isAdmin() && !$user->isAccountant()){
            return view('errors.403');
        }

        $applicable_date = strtotime($request->applicable_date);
        $end_date = strtotime($request->end_date);

        // Tính ra số ngày
        $diff = round(  $end_date - $applicable_date ) / 86400;
        if($diff) {
            return response()->json($diff + 1);
        }
        else {
            return response()->json([]);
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
        if(!$user->isAdmin() && !$user->isAccountant()){
            return view('errors.403');
        }

        return view('admin.workday.add');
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
        if(!$user->isAdmin() && !$user->isAccountant()){
            return view('errors.403');
        }

        $request->validate([
            'applicable_date' => '  date',
            'end_date' => 'date | after_or_equal:applicable_date',
        ],
        [
            'end_date.after_or_equal' => 'Ngày kết thúc không hợp lệ',
        ]);

        $month = $request->month;
        $year = $request->year;
        $newYear = $year + 1;
        $applicable_date = strtotime($request->applicable_date);
        $end_date = strtotime($request->end_date);

        // Ngày cuối cùng của tháng
        $date = new DateTime($year.'-'.$month.'-1');
        $date->modify('last day of this month');
        $last_day_this_month = strtotime($date->format('Y-m-d'));

        if($end_date > $last_day_this_month) {
            if ($month == 12) {
                $newMonth = 1;

                // Lấy ngày cuối của tháng 12 năm cũ
                $date = new DateTime($year.'-'.$month.'-1');
                $date->modify('last day of this month');
                $last_day_old_month = $date->format('Y-m-d');

                // Lấy ngày đầu tháng 1 năm mới
                $newDate = new DateTime($newYear.'-'.$newMonth.'-1');
                $newDate->modify('first day of this month');
                $first_day_new_month =$newDate->format('Y-m-d');

                // Số ngày tuần 5 tháng cũ
                $number_old_month = round( strtotime($last_day_old_month)- $applicable_date) /86400;

                // Số ngày tuần 1 tháng mới
                $number_new_month =  round($end_date - strtotime($first_day_new_month)) / 86400;
                $data = [
                     [
                        'week' => $request->week,
                        'month' => $request->month,
                        'year' => $request->year,
                        'applicable_date' => $request->applicable_date,
                        'end_date' => $last_day_old_month,
                        'number_day' =>  $number_old_month + 1,
                    ],
                    [
                        'week' => 1,
                        'month' => $newMonth,
                        'year' => $newYear,
                        'applicable_date' => $first_day_new_month,
                        'end_date' => $request->end_date,
                        'number_day' =>   $number_new_month + 1,
                    ],
                ];

                foreach($data as $dt) {
                    $data = json_decode(json_encode($dt), true);
                    $workday =  WorkDay::create($dt);
                }

                if($workday) {
                    return redirect()->back()->with('success', 'Dữ liệu vừa nhập vào đã được tách ra thành 2 tuần');
                }
                else{
                    return redirect()->back()->with('error', 'Tạo không thành công');
                }

            }
            else {

                $newMonth = $month + 1;

                // Lấy ngày cuối của tháng cũ
                $date = new DateTime($year.'-'.$month.'-1');
                $date->modify('last day of this month');
                $last_day_old_month = $date->format('Y-m-d');

                // Lấy ngày đầu tháng mới
                $newDate = new DateTime($year.'-'.$newMonth.'-1');
                $newDate->modify('first day of this month');
                $first_day_new_month =$newDate->format('Y-m-d');

                // Số ngày tuần 5 tháng cũ
                $number_old_month = round( strtotime($last_day_old_month)- $applicable_date) /86400;

                // Số ngày tuần 1 tháng mới
                $number_new_month =  round($end_date - strtotime($first_day_new_month)) / 86400;
                $data = [
                     [
                        'week' => $request->week,
                        'month' => $request->month,
                        'year' => $request->year,
                        'applicable_date' => $request->applicable_date,
                        'end_date' => $last_day_old_month,
                        'number_day' =>  $number_old_month + 1,
                    ],
                    [
                        'week' => 1,
                        'month' => $newMonth,
                        'year' => $request->year,
                        'applicable_date' => $first_day_new_month,
                        'end_date' => $request->end_date,
                        'number_day' =>   $number_new_month + 1,
                    ],
                ];

                foreach($data as $dt) {
                    $data = json_decode(json_encode($dt), true);
                    $workday =  WorkDay::create($dt);
                }

                if($workday) {
                    return redirect()->back()->with('success', 'Dữ liệu vừa nhập vào đã được tách ra thành 2 tuần');
                }
                else{
                    return redirect()->back()->with('error', 'Tạo không thành công');
                }
            }
        }
        else {
            $check = WorkDay::where('week','=', $request->week)
            ->where('month','=', $request->month)
            ->where('year','=', $request->year)
            ->get();

            if(count($check)) {
                return redirect()->back()->with('error', 'Tuần này đã được sử dụng');
            }
            else {
                try {
                    $workday = WorkDay::create($request->all());
                    if($workday) {
                        return redirect()->back()->with('success', 'Tạo thành công');
                    }
                    else{
                        return redirect()->back()->with('error', 'Tạo không thành công');
                    }
                }
                catch(\Exception $e) {
                    throw $e;
                    return redirect()->back()->with('errors',  $e);
                }
            }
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
        if(!$user->isAdmin() && !$user->isAccountant()){
            return view('errors.403');
        }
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
        if(!$user->isAdmin() && !$user->isAccountant()){
            return view('errors.403');
        }

        $workday = WorkDay::findOrFail($id);
        return view('admin.workday.edit', compact('workday'));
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
        $request->validate([
            'applicable_date' => '  date',
            'end_date' => 'date | after_or_equal:applicable_date',
        ],
        [
            'end_date.after_or_equal' => 'Ngày kết thúc không hợp lệ',
        ]);

        $data = array();
        $data = $request->all();
        $workday = WorkDay::findOrFail($id);

        if($workday->week == $request->week) {
            $workday->fill($data);
            $workday->save();
            return redirect()->back()->with('success', 'Cập nhật thành công');
        }
        else {
            $check = WorkDay::where('week','=', $request->week)
            ->where('month','=', $request->month)
            ->where('year','=', $request->year)
            ->get();
            if(count($check)) {
                return redirect()->back()->with('error', 'Tuần này đã được sử dụng');
            }
            else {
                try {
                    $workday->fill($data);
                    $workday->save();
                        return redirect()->back()->with('success', 'Cập nhật thành công');
                }
                catch(\Exception $e) {
                    throw $e;
                    return redirect()->back()->with('errors',  $e);
                }
            }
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
        if(!$user->isAdmin() && !$user->isAccountant()){
            return view('errors.403');
        }

        try {
            WorkDay::find($id)->delete();
            return Redirect()->back()->with('success', 'Xóa thành công');
        }
        catch(\Exception $e) {
            throw $e;
            return redirect()->back()->with('errors',  $e);
        }
    }
}
