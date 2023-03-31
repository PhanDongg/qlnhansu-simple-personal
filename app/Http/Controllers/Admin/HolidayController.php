<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\HolidayRequest;
use App\Models\Category;
use App\Models\Holiday;
use Carbon\Carbon;
use DateTime;
use Exception;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class HolidayController extends Controller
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

        if ($request->year) {
            $year = $request->year;
        } else {
            $year = Carbon::now()->year;
        }
        $holidays = Holiday::WhereYear('applicable_date', '=', $year)
            ->OrWhereYear('end_date', '=', $year)
            ->get();
        $category = Category::select(['id', 'name'])->get();
        return view('admin.holiday.list', compact('holidays', 'category'));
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
    }

    /**
     * Store a newly created resource in storage.
     *
     * @param \Illuminate\Http\Request $request
     * @return \Illuminate\Http\Response
     */
    public function store(HolidayRequest $request)
    {
        $user = Auth::user();
        if (!$user->isAdmin() && !$user->isAccountant()) {
            return view('errors.403');
        }
        $applicable_date = Carbon::create($request->applicable_date);
        $applicableDateAddDay = Carbon::create($request->applicable_date)->addDay();
        $end_date = Carbon::create($request->end_date);
        $endDateSubDay = Carbon::create($request->end_date)->subDay();

        // Lấy ngày cuối tháng cũ
        $date = new DateTime($applicable_date->year . '-' . $applicable_date->month . '-1');
        $date->modify('last day of this month');
        $last_day_old_month = Carbon::create($date->format('Y-m-d'));

        // Lấy ngày đầu tháng 1 mới
        $newDate = new DateTime($end_date->year . '-' . $end_date->month . '-1');
        $newDate->modify('first day of this month');
        $first_day_new_month = Carbon::create($newDate->format('Y-m-d'));

        // Lấy thứ của ngày bắt đầu và ngày kết thúc tách ra trong 2 năm
        $fistApplica = Holiday::getDayOfWeek($applicable_date->dayOfWeek);
        $lastApplica = Holiday::getDayOfWeek($last_day_old_month->dayOfWeek);
        $fistEnd = Holiday::getDayOfWeek($first_day_new_month->dayOfWeek);
        $lastEnd = Holiday::getDayOfWeek($end_date->dayOfWeek);

        //  Lấy thứ của ngày bắt đầu và ngày kết thúc
        $firstDay = Holiday::getDayOfWeek($applicable_date->dayOfWeek);
        $lastDay = Holiday::getDayOfWeek($end_date->dayOfWeek);

        $checkdate = Holiday::Where([['applicable_date', '<', $applicableDateAddDay], ['end_date', '>', $endDateSubDay]])
            ->OrWhereBetween('applicable_date', [$request->applicable_date, $request->end_date])
            ->OrWhereBetween('end_date', [$request->applicable_date, $request->end_date])
            ->exists();
        if ($checkdate) {
            return response()->json(['error' => 'Lịch nghỉ lễ đã tồn tại trong khoảng thời gian này!']);
        } else {
            // kiểm tra năm ngày bắt đầu và năm kết thúc
            if ($applicable_date->year != $end_date->year) {
                $day_of_week = "Nghỉ từ : $fistApplica -  $lastApplica : $applicable_date->year đến $fistEnd - $lastEnd : $end_date->year ";
            } else {
                $day_of_week = "Nghỉ từ : $firstDay -  $lastDay";
            }
            $applicable_date = strtotime($request->applicable_date);
            $end_date = strtotime($request->end_date);
            $diff = round($end_date - $applicable_date) / 86400;
            $number_day = $diff + 1;
            $data = $request->all();
            $data['number_day'] = $number_day;
            $data['status'] = isset($data['status']) ? $data['status'] : 0;
            $data['day_of_week'] = $day_of_week;
            try {
                $category = Holiday::create($data);
                if ($category) {
                    return response()->json(['success' => 'Tạo mới thành công']);
                } else {
                    return response()->json(['error' => 'Tạo mới thất bại']);
                }
            } catch (Exception $e) {
                throw $e;
            }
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

        $holiday = Holiday::findOrFail($id);
        return response()->json(['data' => $holiday]);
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
    }

    /**
     * Update the specified resource in storage.
     *
     * @param \Illuminate\Http\Request $request
     * @param int $id
     * @return \Illuminate\Http\Response
     */
    public function update(HolidayRequest $request, $id)
    {
        $user = Auth::user();
        if (!$user->isAdmin() && !$user->isAccountant()) {
            return view('errors.403');
        }

        $applicable_date = Carbon::create($request->applicable_date);
        $applicableDateAddDay = Carbon::create($request->applicable_date)->addDay();
        $end_date = Carbon::create($request->end_date);
        $endDateSubDay = Carbon::create($request->end_date)->subDay();

        // Lấy ngày cuối tháng cũ
        $date = new DateTime($applicable_date->year . '-' . $applicable_date->month . '-1');
        $date->modify('last day of this month');
        $last_day_old_month = Carbon::create($date->format('Y-m-d'));

        // Lấy ngày đầu tháng 1 mới
        $newDate = new DateTime($end_date->year . '-' . $end_date->month . '-1');
        $newDate->modify('first day of this month');
        $first_day_new_month = Carbon::create($newDate->format('Y-m-d'));

        // Lấy thứ của ngày bắt đầu và ngày kết thúc tách ra trong 2 năm
        $fistApplica = Holiday::getDayOfWeek($applicable_date->dayOfWeek);
        $lastApplica = Holiday::getDayOfWeek($last_day_old_month->dayOfWeek);
        $fistEnd = Holiday::getDayOfWeek($first_day_new_month->dayOfWeek);
        $lastEnd = Holiday::getDayOfWeek($end_date->dayOfWeek);

        //  Lấy thứ của ngày bắt đầu và ngày kết thúc
        $firstDay = Holiday::getDayOfWeek($applicable_date->dayOfWeek);
        $lastDay = Holiday::getDayOfWeek($end_date->dayOfWeek);

//        $check = Holiday::where([['id', '!=', $id], ['category_id', '=', $request->category_id]])
//            ->whereYear('applicable_date', '=', $request->applicable_date)
//            ->get();
//
//        $checkdate = Holiday::Where([['applicable_date', '<', $applicableDateAddDay], ['end_date', '>', $endDateSubDay]])
//            ->OrWhereBetween('applicable_date',[$applicableDateAddDay,$endDateSubDay])
//            ->OrWhereBetween('end_date',[$applicableDateAddDay,$endDateSubDay])
//            ->exists();

        $checkdate = Holiday::where([['id', '!=', $id], ['category_id', '!=', $request->category_id]])
            ->where(function ($query) use ($applicableDateAddDay, $endDateSubDay) {
                $query->where([
                    ['applicable_date', '<', $applicableDateAddDay],
                    ['end_date', '>', $endDateSubDay]
                ])
                    ->orWhereBetween('applicable_date', [$applicableDateAddDay, $endDateSubDay])
                    ->orWhereBetween('end_date', [$applicableDateAddDay, $endDateSubDay]);
            })
            ->exists();
        if ($checkdate) {
            return response()->json(['error' => 'Lịch nghỉ lễ đã tồn tại trong khoảng thời gian này!']);
        } else {

            // kiểm tra năm ngày bắt đầu và năm kết thúc
            if ($applicable_date->year != $end_date->year) {
                $day_of_week = "Nghỉ từ : $fistApplica -  $lastApplica : $applicable_date->year đến $fistEnd - $lastEnd : $end_date->year ";
            } else {
                $day_of_week = "Nghỉ từ : $firstDay -  $lastDay";
            }
            $applicable_date = strtotime($request->applicable_date);
            $end_date = strtotime($request->end_date);
            $diff = round($end_date - $applicable_date) / 86400;
            $number_day = $diff + 1;
            $data = $request->all();
            $data['number_day'] = $number_day;
            $data['status'] = isset($data['status']) ? $data['status'] : 0;
            $data['day_of_week'] = $day_of_week;
            try {
                $category = Holiday::find($id)->update($data);
                if ($category) {
                    return response()->json(['success' => 'Cập nhật thành công']);
                } else {
                    return response()->json(['error' => 'Cập nhật thất bại']);
                }
            } catch (Exception $e) {
                throw $e;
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

        $delete = Holiday::find($id)->delete($id);
        if ($delete) {
            return redirect()->back()->with('success', 'Xóa thành công');
        } else {
            return redirect()->back()->with('error', 'Xóa thất bại');
        }
    }

    public function deleteAll(Request $request)
    {
        $user = Auth::user();
        if (!$user->isAdmin() && !$user->isAccountant()) {
            return view('errors.403');
        }
        $ids = $request->options;
        $holiday = Holiday::find($ids);
        try {
            foreach ($holiday as $hol) {
                $hol->delete();
            }
            return response()->json("Xóa thành công một nhóm bản ghi được chọn");
        } catch (\Exception $e) {
            throw $e;
        }
    }

}
