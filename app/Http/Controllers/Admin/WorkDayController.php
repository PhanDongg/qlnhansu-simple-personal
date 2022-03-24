<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\WorkDay;
use Illuminate\Http\Request;
use Illuminate\Queue\Worker;
use Illuminate\Support\Facades\Auth;
use Carbon\Carbon;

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
                ->orderby('id', 'desc')->get();
                $count = $workday->sum('number_day');
                return view('admin.workday.list', compact('workday', 'count'));
            }

            elseif($request->month and $request->week == null and $request->year == null) {
                $workday = WorkDay::where('month', '=', $request->month)
                ->where('year', '=', $currentYear->year)
                ->orderby('id', 'desc')->get();
                $count = $workday->sum('number_day');
                return view('admin.workday.list', compact('workday', 'count'));
            }

            elseif($request->year and $request->month == null and $request->week == null) {
                $workday = WorkDay::where('year', '=', $request->year)
                ->orderby('id', 'desc')->get();
                $count = $workday->sum('number_day');
                return view('admin.workday.list', compact('workday', 'count'));
            }

            elseif($request->year and $request->week) {
                $workday = WorkDay::where('week', '=', $request->week)
                ->where('year', '=', $request->year)
                ->orderby('id', 'desc')->get();
                $count = $workday->sum('number_day');
                return view('admin.workday.list', compact('workday', 'count'));
            }

            elseif($request->year and $request->month) {
                $workday = WorkDay::where('month', '=', $request->month)
                ->where('year', '=', $request->year)
                ->orderby('id', 'desc')->get();
                $count = $workday->sum('number_day');
                return view('admin.workday.list', compact('workday', 'count'));
            }

            elseif($request->month and $request->week ) {
                $workday = WorkDay::where('week', '=', $request->week)
                ->where('month', '=', $request->month)
                ->where('year', '=', $currentYear->year)
                ->orderby('id', 'desc')->get();
                $count = $workday->sum('number_day');
                return view('admin.workday.list', compact('workday', 'count'));
            }

            else {
                $count = "Không xác định";
                $workday = WorkDay::orderby('id', 'desc')->get();
                return view('admin.workday.list', compact('workday','count'));
            }
        }
        $workday = WorkDay::orderby('id', 'desc')->get();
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
            return response()->json($diff);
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

        $check = WorkDay::where('week','=', $request->week)
        ->where('month','=', $request->month)
        ->where('year','=', $request->year)
        ->get();
        // dd($check);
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
            // dd($data);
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
