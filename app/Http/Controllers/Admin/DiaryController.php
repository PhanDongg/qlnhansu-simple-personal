<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Diary;
use App\Models\Employee;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class DiaryController extends Controller
{
    /**
     * Display a listing of the resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function index()
    {
        $user = Auth::user();
        if(!$user->isAdmin() && !$user->isAccountant()){
            return view('errors.403');
        }
        $diary = Diary::orderBy('id', 'desc')->get();
        return view('admin.diary.list', ['diary' => $diary]);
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
        return view('admin.diary.add');
    }

    // Lấy nhân viên
    public function getEmployee(Request $request) {
        $user = Auth::user();
        if(!$user->isAdmin() && !$user->isAccountant()){
            return view('errors.403');
        }
        // dd($request->all());
        $employee = Employee::select(['id', 'name'])->whereDoesntHave('diary', function ($q) use($request) {
                    $q->whereDate('applicable_date', '<=' , $request->applicable_date )
                    ->whereDate('end_date','>=' ,$request->end_date );
                })->orderBy('name', 'DESC')->get();
        if ($employee) {
            return response()->json($employee);
        }else{
            return response()->json([]);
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
        if(!$user->isAdmin() && !$user->isAccountant()){
            return view('errors.403');
        }

        $request->validate([
            'applicable_date' => ' required |date',
            'end_date' => 'date | after_or_equal:applicable_date',
        ],
        [
            'end_date.after_or_equal' => 'Ngày kết thúc không hợp lệ',
            'applicable_date.required' => 'Không được để trống'
        ]);

        $old_date = Diary::latest('applicable_date')->where('employee_id', $request->employee_id)->first('applicable_date');

        $flag = true;
        if($old_date) {
            $old_date = strtotime($old_date->applicable_date);
            $new_date = strtotime ( '-1 month' , strtotime ( $request->applicable_date ) ) ;

            if($new_date < $old_date) $flag = false;
        }

        if($flag) {
            $diary = Diary::create($request->all());

            if ($diary) {
                return redirect()->back()->with('success', 'Tạo mới thành công');
            } else {
                return redirect()->back()->with('errors', 'Tạo mới không thành công');
            }
        }
        return redirect()->back()->with('errors', 'Ngày áp dụng không hợp lệ');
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
        $diary = Diary::find($id);
        return view('admin.diary.edit', compact('diary'));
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

        $request->validate([
            'applicable_date' => 'date',
            'end_date' => 'date | after_or_equal:applicable_date',
        ],
        [
            'end_date.after_or_equal' => 'Ngày kết thúc không hợp lệ'
        ]);

        // Lấy ngày áp dụng gần nhất của nv
        $old_date = Diary::latest('applicable_date')
        ->where(
            [
                ['employee_id', $request->employee_id],
                ['id', '<>', $id]
            ]
        )
        ->first('applicable_date');

        $flag = true;

        // Kiểm tra ngày áp dụng nếu tồn tại nhật ký cũ
        if($old_date) {
            $old_date = strtotime($old_date->applicable_date);
            $new_date = strtotime ( '-1 month' , strtotime($request->applicable_date) ) ;

            // kiểm tra thời gian thỏa mãn
            if($new_date < $old_date) {
                $flag = false;
            }
        }

        // Cập nhật nhật ký lương
        if($flag) {
            $editDiary = Diary::find($id)->update($request->all());

            if($editDiary) {
                return redirect()->back()->with('success', 'Cập nhật thành công');
            } else {
                return redirect()->back()->with('errors', 'Cập nhật không thành công');
            }
        }
        return redirect()->back()->with('errors', 'Ngày áp dụng không hợp lệ');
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
            Diary::find($id)->delete();
            return Redirect()->back()->with('success', 'Xóa thành công');
        }
        catch(\Exception $e) {
            throw $e;
            return redirect()->back()->with('errors',  $e);;
        }
    }
}
