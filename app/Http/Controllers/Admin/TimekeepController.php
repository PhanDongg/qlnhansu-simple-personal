<?php

namespace App\Http\Controllers\Admin;

use App\Exports\ExportSalary;
use App\Exports\ExportTimekeep;
use App\Http\Controllers\Controller;
use App\Models\Employee;
use App\Models\Timekeep;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Carbon\Carbon;
use Maatwebsite\Excel\Facades\Excel;
use RealRashid\SweetAlert\Facades\Alert;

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

        if (!$user->isAdmin() && !$user->isAccountant()) {
            return view('errors.403');
        }
        //Chỉ lấy những trường cần thiết
        $employee = Employee::select(['id','name'])
            ->orderBy('status', 'desc')
            ->orderBy('name', 'asc')
            ->get();

        //Sử dụng được filterWhere là do đã định nghĩa scope trong BaseModel và include basemodel vào Timekeep model
        //Xem thêm: https://viblo.asia/p/scope-trong-laravel-jvElamGAlkw
        $builder = Timekeep::filterWhereMonth('break_time', '=', $request->month)//Lọc theo month nếu chọn month không chọn month nó sẽ bỏ qua
            ->filterWhereYear('break_time', '=', $request->year);//Lọc theo year nếu chọn year

        if ($request->name) {//Nối thêm query khi có thêm điều kiện lọc
            $builder->whereHas('employee', function ($q) use ($request) {
                $q->where('name', 'like', '%' . $request->name . '%');
            });
        }
        $timekeeps = $builder->orderby('id', 'desc')->paginate(env('LIMIT_RECORD_PAGE',20));

        $count = $builder->sum('number_days_off');

        return view('admin.timekeep.list', compact('timekeeps', 'employee', 'count'))->with('count', $count);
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

        $employee = Employee::active()->get();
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
            $timekeep =  Timekeep::create($request->all());
            if($timekeep) {
                return redirect()->back()->with('success', 'Tạo thành công');
            }
            else {
                return redirect()->back()->with('error', 'Tạo thất bại');
            }

        }
        catch(\Exception $e) {
            //throw $e;
            return redirect()->back()->with('error', $e->getMessage());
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
        $employee = Employee::active()->get();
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
            //throw $e;
            return redirect()->back()->with('error', $e->getMessage());;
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
            return redirect()->back()->with('success', 'Xóa thành công');
        }
        catch(\Exception $e) {
            return redirect()->back()->with('error', $e->getMessage() );
           // throw $e;

        }
    }

    public function deleteAll(Request $request) {
        $user = Auth::user();
        if(!$user->isAdmin() && !$user->isAccountant()){
            return view('errors.403');
        }
        $ids = $request->options;
        $timekeep = Timekeep::find($ids);
        try {
            foreach ($timekeep as $time) {
                  $time->delete();
            }
            return response()->json("Xóa thành công một nhóm bản ghi được chọn");
        } catch (\Exception $e) {
            throw $e;
        }
    }

    public function export(Request $request){
        $user = Auth::user();

        if (!$user->isAdmin() && !$user->isAccountant()) {
            return view('errors.403');
        }

        return Excel::download(new ExportTimekeep($request), 'time_keep.xlsx');

    }

}
