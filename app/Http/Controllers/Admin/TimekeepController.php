<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Employee;
use App\Models\Timekeep;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Carbon\Carbon;

class TimekeepController extends Controller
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
        if($request->input())

        {
            // dd($request->all());
            $employee = Employee::all();
            $count = 0;
            $currentYear = Carbon::now();

            // Hiện thì danh sách theo tháng
            if($request->month ) {
                $timekeeps = Timekeep::whereMonth('break_time' , '=', $request->month)
                ->whereYear('break_time', '=', $currentYear->year)
                ->whereHas('employee', function($q) use($request){
                    $q->where('name','like','%'.$request->input('name').'%');
                })
                ->orderby('id','desc')
                ->get();
                $count = "Không xác định";
                return view('admin.timekeep.list', compact('timekeeps','employee','count'))->with('count', $count);
            }

             // Hiện thì danh sách theo năm
            else if($request->year ) {
                $timekeeps = Timekeep::whereYear('break_time', '=', $request->year)
                ->whereHas('employee', function($q) use($request){
                    $q->where('name','like','%'.$request->input('name').'%');
                })
                ->orderby('id','desc')
                ->get();
                $count = "Không xác định";
                return view('admin.timekeep.list', compact('timekeeps','employee','count'))->with('count', $count);
            }

            // Hiện thì danh sách theo tên
            else if($request->name ) {
            $timekeeps = Timekeep::whereYear('break_time', '=', $currentYear->year)
            ->whereHas('employee', function($q) use($request){
                $q->where('name','like','%'.$request->input('name').'%');
            })
            ->orderby('id','desc')
            ->get();
            $count = $timekeeps->sum('number_days_off');
            return view('admin.timekeep.list', compact('timekeeps','employee','count'))->with('count', $count);
            }

            // Hiện thị danh sách theo tên, tháng, năm
            else if($request->month and $request->year and $request->name) {
                $timekeeps = Timekeep::whereMonth('break_time' , '=', $request->month)
                ->whereYear('break_time', '=', $request->year)
                ->whereHas('employee', function($q) use($request){
                    $q->where('name','like','%'.$request->input('name').'%');
                })
                ->orderby('id','desc')
                ->get();
                $count = $timekeeps->sum('number_days_off');
                return view('admin.timekeep.list', compact('timekeeps','employee','count'))->with('count', $count);
            }

            // Hiện thị danh sách theo tên, tháng
            else if($request->month and $request->name) {
                $timekeeps = Timekeep::whereMonth('break_time' , '=', $request->month)
                ->whereYear('break_time', '=', $currentYear->year)
                ->whereHas('employee', function($q) use($request){
                    $q->where('name','like','%'.$request->input('name').'%');
                })
                ->orderby('id','desc')
                ->get();
                $count = $timekeeps->sum('number_days_off');
                return view('admin.timekeep.list', compact('timekeeps','employee','count'))->with('count', $count);
            }

            // Hiện thị theo năm, tên
            else if($request->year and $request->name) {
                return 1;
                //  $timekeeps = Timekeep::whereYear('break_time', '=', $request->year)
                // ->whereHas('employee', function($q) use($request){
                //     $q->where('name','like','%'.$request->input('name').'%');
                // })
                // ->orderby('id','desc')
                // ->get();
                // $count = $timekeeps->sum('number_days_off');
                // return view('admin.timekeep.list', compact('timekeeps','employee','count'))->with('count', $count);
            }
        }
        else {
            $employee = Employee::all();
            $timekeeps = Timekeep::orderby('id','desc')->get();
            return view('admin.timekeep.list', compact('timekeeps','employee'));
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

        $todayDate = Carbon::today();
        $todayDate =  $todayDate->toDateString();

        $employee = Employee::all();
        return view('admin.timekeep.add', compact('employee','todayDate'));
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
        try {
            Timekeep::create($request->all());
            return redirect()->back()->with('success', 'Tạo mới thành công');
        }
        catch(\Exception $e) {
            throw $e;
            return redirect()->back()->with('errors', $e);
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
        $employee = Employee::all();
        $itemTk = Timekeep::find($id);
        return view('admin.timekeep.edit', compact('itemTk', 'employee'));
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
        if(!$user->isAdmin() && !$user->isAccountant()){
            return view('errors.403');
        }
        try {
            Timekeep::find($id)->update($request->all());
            return redirect()->back()->with('success', 'Cập nhật thành công');;
        }
        catch(\Exception $e) {
            throw $e;
            return redirect()->back()->with('errors', $e);;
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
            Timekeep::find($id)->delete($id);
            return redirect()->back()->with('success', 'Xóa thành công');;
        }
        catch(\Exception $e) {
            throw $e;
            return redirect()->back()->with('errors', $e );;
        }
    }
}
