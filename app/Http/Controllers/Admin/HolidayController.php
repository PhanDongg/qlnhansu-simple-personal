<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Category;
use App\Models\Holiday;
use Carbon\Carbon;
use Exception;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class HolidayController extends Controller {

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
        $holidays = Holiday::filterWhereYear('applicable_date', '=', $request->year)->get();
        $category = Category::select(['id', 'name'])->get();
        return view('admin.holiday.list', compact('holidays', 'category'));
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

        $request->validate([
            'applicable_date' => 'date',
            'end_date' => 'date | after_or_equal:applicable_date',
                ], [
            'end_date.after_or_equal' => 'Ngày kết thúc không hợp lệ',
        ]);

        $applicable_date = Carbon::create($request->applicable_date);
        $end_date = Carbon::create($request->end_date);

        $applicateDay = $applicable_date->dayOfWeek;
        $endDay = $end_date->dayOfWeek;

        $fistDay = Holiday::getDayOfWeek($applicateDay);
        $lastDay = Holiday::getDayOfWeek($endDay);

        $check = Holiday::where('category_id', '=', $request->category_id)
        ->orWhere([ ['applicable_date', '<=', $request->applicable_date], ['end_date', '>=', $request->applicable_date] ])
        ->orWhere([ ['applicable_date', '<=', $request->end_date], ['end_date', '>=', $request->end_date] ])
        ->whereYear('applicable_date', '=', $request->applicable_date)->get();

        if(count($check)) {
            return response()->json(['error' => 'Lịch nghỉ lễ đã tồn tại trong năm này!']);
        }
        else {
            $applicable_date = strtotime($request->applicable_date);
            $end_date = strtotime($request->end_date);
            $diff = round($end_date - $applicable_date) / 86400;
            $number_day = $diff + 1;
            $data = $request->all();
            $data['number_day'] = $number_day;
            $data['status'] = isset($data['status']) ? $data['status'] : 0;
            $data['day_of_week'] = "Nghỉ từ : $fistDay -  $lastDay";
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
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function show($id) {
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
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function edit($id) {
        $user = Auth::user();
        if (!$user->isAdmin() && !$user->isAccountant()) {
            return view('errors.403');
        }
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

        $request->validate([
            'applicable_date' => 'date',
            'end_date' => 'date | after_or_equal:applicable_date',
                ], [
            'end_date.after_or_equal' => 'Ngày kết thúc không hợp lệ',
        ]);

        $applicable_date = Carbon::create($request->applicable_date);
        $end_date = Carbon::create($request->end_date);

        $applicateDay = $applicable_date->dayOfWeek;
        $endDay = $end_date->dayOfWeek;

        $fistDay = Holiday::getDayOfWeek($applicateDay);
        $lastDay = Holiday::getDayOfWeek($endDay);

        $check = Holiday::where( [ ['id', '!=', $id],['category_id', '=', $request->category_id]])
        ->orWhere([ ['id', '!=', $id], ['applicable_date', '<=', $request->applicable_date], ['end_date', '>=', $request->applicable_date] ])
        ->orWhere([ ['id', '!=', $id], ['applicable_date', '<=', $request->end_date], ['end_date', '>=', $request->end_date] ])
        ->whereYear('applicable_date', '=', $request->applicable_date)
        ->get();

        if(count($check)){
            return response()->json(['error' => 'Lịch nghỉ lễ đã tồn tại trong năm này!']);
        }
        else {
            $applicable_date = strtotime($request->applicable_date);
            $end_date = strtotime($request->end_date);
            $diff = round($end_date - $applicable_date) / 86400;
            $number_day = $diff + 1;
            $data = $request->all();
            $data['number_day'] = $number_day;
            $data['status'] = isset($data['status']) ? $data['status'] : 0;
            $data['day_of_week'] = "Nghỉ từ : $fistDay -  $lastDay";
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
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function destroy($id) {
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

    public function deleteAll(Request $request) {
        $user = Auth::user();
        if(!$user->isAdmin() && !$user->isAccountant()){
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
