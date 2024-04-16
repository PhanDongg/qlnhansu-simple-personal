<?php

namespace App\Http\Controllers\Admin;

use App\Exports\ExportWorkDay;
use App\Http\Controllers\Controller;
use App\Models\Holiday;
use App\Models\WorkDay;
use Carbon\Carbon;
use Carbon\CarbonPeriod;
use DateTime;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Maatwebsite\Excel\Facades\Excel;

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
        if (!$user->isAdmin() && !$user->isAccountant()) {
            return view('errors.403');
        }
        //sử dụng filterWhere đã được định nghĩa scope trong BaseModel
        $builder = WorkDay::filterWhere('week', '=', $request->week) //lọc theo tuần
        ->filterWhere('month', '=', $request->month) //lọc theo tháng
        ->filterWhere('year', '=', $request->year); //lọc theo năm

        $workday = $builder->orderby('year', 'asc')->orderby('month', 'desc')->orderby('week', 'asc')->paginate(env('LIMIT_RECORD_PAGE', 20));
        $count = $workday->sum('number_day');
        return view('admin.workday.list', compact('workday', 'count'));
    }

    // get workday
    public function getWorkDay(Request $request)
    {
        $user = Auth::user();
        if (!$user->isAdmin() && !$user->isAccountant()) {
            return view('errors.403');
        }

        $applicable_date = strtotime(str_replace('/', '-', $request->applicable_date));
        $end_date = strtotime(str_replace('/', '-', $request->end_date));

        // Tính ra số ngày
        $diff = round($end_date - $applicable_date) / 86400;
        if ($diff) {
            return response()->json($diff + 1);
        } else {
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
        if (!$user->isAdmin() && !$user->isAccountant()) {
            return view('errors.403');
        }

        return view('admin.workday.add');
    }

    /**
     * Store a newly created resource in storage.
     *
     * @param \Illuminate\Http\Request $request
     * @return \Illuminate\Http\Response
     */
    public function store(Request $request)
    {
        $user = Auth::user();
        if (!$user->isAdmin() && !$user->isAccountant()) {
            return view('errors.403');
        }
        $request->validate([
            'applicable_date' => '  date',
            'end_date' => 'date | after_or_equal:applicable_date',
        ], [
            'end_date.after_or_equal' => 'Ngày kết thúc không hợp lệ',
        ]);
        $number_day = $request->number_day;

        $applicableRequest = date("Y-m-d", strtotime(str_replace('/', '-', $request->applicable_date)));
        $endDateRequest = date("Y-m-d", strtotime(str_replace('/', '-', $request->end_date)));

        $applicable_date = Carbon::create($applicableRequest);
        $end_date = Carbon::create($endDateRequest);
        // so sanh ngay bat dau va ngay ket thuc
        if ($number_day <= 7) {
            if ($applicable_date->month != $end_date->month || $applicable_date->year != $end_date->year) {
                // Lấy ngày cuối tháng cũ
                $date = new DateTime($applicable_date->year . '-' . $applicable_date->month . '-1');
                $date->modify('last day of this month');
                $last_day_old_month = $date->format('Y-m-d');
                // Lấy ngày đầu tháng 1 mới
                $newDate = new DateTime($end_date->year . '-' . $end_date->month . '-1');
                $newDate->modify('first day of this month');
                $first_day_new_month = $newDate->format('Y-m-d');
                // Số ngày của tháng cũ
                $number_old_month = round(strtotime($last_day_old_month) - strtotime($applicableRequest)) / 86400;
                // Số ngày của tháng mới
                $number_new_month = round(strtotime($endDateRequest) - strtotime($first_day_new_month)) / 86400;

                // check khi tách
                $check = WorkDay::where([['week', '=', $request->week], ['month', '=', $applicable_date->month], ['year', '=', $applicable_date->year]])
                    ->orWhere([['week', '=', $end_date->weekOfMonth], ['month', '=', $end_date->month], ['year', '=', $end_date->year]])->get();

                if (count($check)) {
                    return redirect()->back()->with('error', 'Không thể tách! Tuần đã tồn tại');
                } else {
                    $data = [
                        [
                            'week' => $request->week,
                            'month' => $applicable_date->month,
                            'year' => $applicable_date->year,
                            'applicable_date' => $applicableRequest,
                            'end_date' => $last_day_old_month,
                            'number_day' => $number_old_month + 1,
                        ],
                        [
                            'week' => $end_date->weekOfMonth,
                            'month' => $end_date->month,
                            'year' => $end_date->year,
                            'applicable_date' => $first_day_new_month,
                            'end_date' => $endDateRequest,
                            'number_day' => $number_new_month + 1,
                        ],
                    ];
                    foreach ($data as $dt) {
                        $data = json_decode(json_encode($dt), true);
                        $workday = WorkDay::create($data);
                    }
                    if ($workday) {
                        return redirect()->back()->with('success', 'Dữ liệu vừa nhập vào đã được tách ra thành 2 tuần');
                    } else {
                        return redirect()->back()->with('error', 'Tạo không thành công');
                    }
                }

            } else {
                $check = WorkDay::where([['week', '=', $request->week],
                    ['month', '=', $request->month], ['year', '=', $request->year]])->get();
                if (count($check)) {
                    return redirect()->back()->with('error', 'Tuần này đã được sử dụng');
                } else {
                    try {

                        $workdayArray = $request->all();
                        $workdayArray['applicable_date'] = date("Y-m-d", strtotime(str_replace('/', '-', $request->applicable_date)));
                        $workdayArray['end_date'] = date("Y-m-d", strtotime(str_replace('/', '-', $request->end_date)));

                        $workday = WorkDay::create($workdayArray);
                        if ($workday) {
                            return redirect()->back()->with('success', 'Tạo thành công');
                        } else {
                            return redirect()->back()->with('error', 'Tạo không thành công');
                        }
                    } catch (\Exception $e) {
                        //throw $e;
                        return redirect()->back()->with('error', $e->getMessage());
                    }
                }
            }
        } else {
            return redirect()->back()->with('error', 'Vượt quá 7 ngày / tuần');
        }
    }

    /**
     * Display the specified resource.
     *
     * @param int $id
     * @return \Illuminate\Http\Response
     */
    public function show($id)
    {
        $user = Auth::user();
        if (!$user->isAdmin() && !$user->isAccountant()) {
            return view('errors.403');
        }
    }

    /**
     * Show the form for editing the specified resource.
     *
     * @param int $id
     * @return \Illuminate\Http\Response
     */
    public function edit($id)
    {
        $user = Auth::user();
        if (!$user->isAdmin() && !$user->isAccountant()) {
            return view('errors.403');
        }

        $workday = WorkDay::findOrFail($id);
        return view('admin.workday.edit', compact('workday'));
    }

    /**
     * Update the specified resource in storage.
     *
     * @param \Illuminate\Http\Request $request
     * @param int $id
     * @return \Illuminate\Http\Response
     */
    public function update(Request $request, $id)
    {
        $request->validate([
            'applicable_date' => '  date',
            'end_date' => 'date | after_or_equal:applicable_date',
        ], [
            'end_date.after_or_equal' => 'Ngày kết thúc không hợp lệ',
        ]);

        // Kiểm tra giá trị tuần tháng năm có bị thay đổi?
        $workday = WorkDay::where([['id', '=', $id], ['week', '=', $request->week], ['month', '=', $request->month],
            ['year', '=', $request->year]])->get();

        $number_day = $request->number_day;

        $applicableRequest = date("Y-m-d", strtotime(str_replace('/', '-', $request->applicable_date)));
        $endDateRequest = date("Y-m-d", strtotime(str_replace('/', '-', $request->end_date)));

        $applicable_date = Carbon::create($applicableRequest);
        $end_date = Carbon::create($endDateRequest);

        // check tồn tại tuần
        $check_week = WorkDay::where([['id', '!=', $id], ['week', '=', $request->week], ['month', '=', $request->month],
            ['year', '=', $request->year]])->get();

        // check khi tách
        $check = WorkDay::where([['week', '=', $request->week], ['month', '=', $applicable_date->month], ['year', '=', $applicable_date->year],
            ['id', '!=', $id]])
            ->orWhere([['week', '=', $end_date->weekOfMonth], ['month', '=', $end_date->month], ['year', '=', $end_date->year],
                ['id', '!=', $id]])->get();

        // Check khoảng thời gian
        $checktime = WorkDay::where([['id', '!=', $id], ['applicable_date', '<=', $applicableRequest], ['end_date', '>=', $applicableRequest]])
            ->orWhere([['id', '!=', $id], ['applicable_date', '<=', $endDateRequest], ['end_date', '>=', $endDateRequest]])->get();

        // Lấy ngày cuối tháng cũ
        $date = new DateTime($applicable_date->year . '-' . $applicable_date->month . '-1');
        $date->modify('last day of this month');
        $last_day_old_month = $date->format('Y-m-d');

        // Lấy ngày đầu tháng 1 mới
        $newDate = new DateTime($end_date->year . '-' . $end_date->month . '-1');
        $newDate->modify('first day of this month');
        $first_day_new_month = $newDate->format('Y-m-d');

        // Số ngày của tháng cũ
        $number_old_month = round(strtotime($last_day_old_month) - strtotime($applicableRequest)) / 86400;

        // Số ngày của tháng mới
        $number_new_month = round(strtotime($endDateRequest) - strtotime($first_day_new_month)) / 86400;

        // Dữ liệu khi tách
        $data = [
            [
                'week' => $applicable_date->weekOfMonth,
                'month' => $applicable_date->month,
                'year' => $applicable_date->year,
                'applicable_date' => $applicableRequest,
                'end_date' => $last_day_old_month,
                'number_day' => $number_old_month + 1,
            ],
            [
                'week' => $end_date->weekOfMonth,
                'month' => $end_date->month,
                'year' => $end_date->year,
                'applicable_date' => $first_day_new_month,
                'end_date' => $endDateRequest,
                'number_day' => $number_new_month + 1,
            ],
        ];

        $workdayArray = $request->all();
        $workdayArray['applicable_date'] = date("Y-m-d", strtotime(str_replace('/', '-', $request->applicable_date)));
        $workdayArray['end_date'] = date("Y-m-d", strtotime(str_replace('/', '-', $request->end_date)));


        // Giá trị tuần tháng năm không thay đổi?
        if (count($workday)) {
            if ($number_day <= 7) {
                if ($applicable_date->month != $end_date->month || $applicable_date->year != $end_date->year) {
                    if (count($check)) {
                        return redirect()->back()->with('error', 'Cập nhật không thành công! Tuần đã tồn tại');
                    } else {
                        foreach ($data as $dt) {
                            $data = json_decode(json_encode($dt), true);
                            $workday = WorkDay::create($workdayArray);
                        }
                        if ($workday) {
                            return redirect()->back()->with('success', 'Cập nhật thành công! Dữ liệu vừa nhập vào đã được tách ra thành 2 tuần');
                        } else {
                            return redirect()->back()->with('error', 'Cập nhật không thành công');
                        }
                    }

                } else {
                    if (count($checktime)) {
                        return redirect()->back()->with('error', 'Cập nhật không thành công! Khoảng ngày đã tồn tại');
                    } else {
                        try {
                            $workday = WorkDay::findOrFail($id)->update($workdayArray);
                            if ($workday) {
                                return redirect()->back()->with('success', 'Cập nhật thành công');
                            } else {
                                return redirect()->back()->with('error', 'Cập nhật không thành công');
                            }
                        } catch (\Exception $e) {
                            throw $e;
                            return redirect()->back()->with('error', $e);
                        }
                    }
                }
            } else {
                return redirect()->back()->with('error', 'Vượt quá 7 ngày / tuần');
            }
        } else {
            // Giá trị tuần tháng và năm có sự thay đổi
            if ($number_day <= 7) {
                if ($applicable_date->month != $end_date->month || $applicable_date->year != $end_date->year) {
                    if (count($check)) {
                        return redirect()->back()->with('error', 'Cập nhật không thành công! Tuần đã tồn tại');
                    } else {
                        foreach ($data as $dt) {
                            $data = json_decode(json_encode($dt), true);
                            $workday = WorkDay::create($dt);
                        }
                        if ($workday) {
                            return redirect()->back()->with('success', 'Cập nhật thành công! Dữ liệu vừa cập nhật vào đã được tách ra thành 2 tuần');
                        } else {
                            return redirect()->back()->with('error', 'Cập nhật không thành công');
                        }
                    }
                } else {
                    if (count($check_week)) {
                        return redirect()->back()->with('error', 'Tuần này đã tồn tại');
                    } else {
                        try {
                            $workday = WorkDay::findOrFail($id)->update($request->all());
                            if ($workday) {
                                return redirect()->back()->with('success', 'Cập nhật thành công');
                            } else {
                                return redirect()->back()->with('error', 'Cập nhật không thành công');
                            }
                        } catch (\Exception $e) {
                            //throw $e;
                            return redirect()->back()->with('error', $e->getMessage());
                        }
                    }
                }
            } else {
                return redirect()->back()->with('error', 'Vượt quá 7 ngày / tuần');
            }
        }
    }

    /**
     * Remove the specified resource from storage.
     *
     * @param int $id
     * @return \Illuminate\Http\Response
     */
    public function destroy($id)
    {
        $user = Auth::user();
        if (!$user->isAdmin() && !$user->isAccountant()) {
            return view('errors.403');
        }

        try {
            WorkDay::find($id)->delete();
            return Redirect()->back()->with('success', 'Xóa thành công');
        } catch (\Exception $e) {
            //throw $e;
            return redirect()->back()->with('error', $e->getMessage());
        }
    }

    public function deleteAll(Request $request)
    {
        $user = Auth::user();
        if (!$user->isAdmin() && !$user->isAccountant()) {
            return view('errors.403');
        }
        $ids = $request->options;
        $workday = WorkDay::find($ids);
        try {
            foreach ($workday as $wk) {
                $wk->delete();
            }
            return response()->json("Xóa thành công một nhóm bản ghi được chọn");
        } catch (\Exception $e) {
            throw $e;
        }
    }

    public function export(Request $request)
    {
        $workDay = $this->getWorkDayByRequest($request);
        return Excel::download(new ExportWorkDay($workDay), 'work-day.xlsx');
    }

    public function autoInsert(Request $request)
    {
        try {
            $workDays = $this->getWorkDayByRequest($request);
            $year = $request->year;
            $record = array();
            foreach ($workDays as $keyMonth => $months) {
                foreach ($months as $keyWeek => $week) {

                    WorkDay::where('week' , $keyWeek)
                        ->where('month' , $keyMonth)
                        ->where('year' , $year)
                        ->delete();
                    $record[] = [
                        'week' => $keyWeek,
                        'month' => $keyMonth,
                        'year' => $year,
                        'applicable_date' => $week[array_key_first($week)],
                        'end_date' => end($week),
                        'number_day' => sizeof($week),
                        'created_at' => date("Y-m-d H:i:s"),
                        'updated_at' => date("Y-m-d H:i:s"),
                    ];
                }
            }
            WorkDay::insert($record);
            return response()->json("Sinh Ngày công thành công");
        } catch (\Exception $e) {
            error_log($e->getMessage());
            throw $e;
        }
    }

    public function exportByYear(Request $request){
        $workDay = array();
        if (!empty($request->get('year'))){
            $workDayRecord = WorkDay::where('year',$request->get('year'))->get();
            foreach ($workDayRecord as $record){
                $workDay[$record->month][$record->week][] = Carbon::create($record->applicable_date );
                $workDay[$record->month][$record->week][] = Carbon::create($record->end_date );
            }
        }
        if (!empty($workDay)){
            return Excel::download(new ExportWorkDay($workDay), 'work-day.xlsx');
        }

    }

    public function getWorkDayByRequest(Request $request)
    {
        $yearRequest = $request->year;
        $startMonth = $request->startMonth;
        $endMonth = $request->endMonth;

        $result = array();
        $startDay = new Carbon($request->startDay);
        $checkWorkOnSaturday = true;
        if ($startDay->weekOfMonth % 2 == 1) {
            $checkWorkOnSaturday = false;
        }
        for ($month = $startMonth; $month <= $endMonth; $month++) {
            try {

                if (!empty($request->startDay)) {
                    $workDay = array();
                    $startDate = new Carbon('1-' . $month . '-' . $yearRequest);
                    $endDate = new Carbon('1-' . $month . '-' . $yearRequest);
                    $dayInMonth = $endDate->daysInMonth;
                    $endDate = $endDate->addDays($dayInMonth - 1);
                    $period = CarbonPeriod::create($startDate->format('Y-m-d'), $endDate->format('Y-m-d'));

                    $arrayHolidayList = array();
                    $arrayHoliday = array();
                    $checkHolidayDB = Holiday::whereMonth('applicable_date', '=', $month)
                        ->whereYear('applicable_date', '=', $yearRequest)
                        ->orwhereMonth('end_date', '=', $month)
                        ->whereYear('end_date', '=', $yearRequest)
                        ->get();

                    foreach ($checkHolidayDB as $check) {
                        $arrayHolidayList[] = CarbonPeriod::create($check->applicable_date, $check->end_date)->toArray();
                    }

                    foreach ($arrayHolidayList as $arrayCheck) {
                        foreach ($arrayCheck as $day) {
                            $arrayHoliday[] = $day->format('d/m/Y');
                        }
                    }

                    foreach ($period as $date) {
                        $workOnDay = false;
                        $dayOfWeek = $date->dayOfWeek;
                        switch ($dayOfWeek) {
                            case 6:
                                if ($checkWorkOnSaturday) {
                                    $workOnDay = true;
                                    $checkWorkOnSaturday = !$checkWorkOnSaturday;
                                } else {
                                    $workOnDay = false;
                                    $checkWorkOnSaturday = !$checkWorkOnSaturday;
                                    break;
                                }
                                break;
                            case 0:
                                $workOnDay = false;
                                break;
                            default:
                                $workOnDay = true;

                        }

                        if ($workOnDay && !in_array($date->format('d/m/Y'), $arrayHoliday)) {
                            $weekInMonth = $date->weekNumberInMonth;
                            $workDay[$weekInMonth][] = $date;
                        }

                    }

                    $result[$month] = $this->checkConsecutiveDaysInWeek($workDay);

                }
            } catch (\Exception $exception) {
                error_log($exception->getMessage());
            }
        }

        return $result;
    }

    function checkConsecutiveDaysInWeek($workDays)
    {
        $days = array();
        $lastDate = null;
        $lastWeek = null;
        $checkThisWeek = array();
        foreach ($workDays as $keyWeek => $weeks) {
            foreach ($weeks as $dayInWeek) {
                if ($lastWeek !== null && $lastDate !== null && ($dayInWeek->diffInDays($lastDate) !== 1) && ($keyWeek===$lastWeek) ) {
                    $checkThisWeek[] = $keyWeek;
                }
                $lastDate = $dayInWeek;
                $lastWeek = $keyWeek;
            }
        }

        $lastDate = null;
        $weekIndex = 1;
        foreach ($checkThisWeek as $checkWeek){
            foreach ($workDays[$checkWeek] as $keyWeek => $day) {
                if ($lastWeek !== null && $lastDate !== null && ($day->diffInDays($lastDate) !== 1) ) {
                    $weekIndex+=1;
                }
                $workDays[$checkWeek . '('.$weekIndex.')'][] = $day;
                $lastDate = $day;
            }
            unset($workDays[$checkWeek]);
            $weekIndex = 1;
        }

        return $workDays;
    }
}
