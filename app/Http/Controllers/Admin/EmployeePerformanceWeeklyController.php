<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Imports\EmployeePerformanceWeeklyImport;
use App\Models\EmployeePerformanceWeekly;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Maatwebsite\Excel\Facades\Excel;

class EmployeePerformanceWeeklyController extends Controller
{

    public function index(Request $request)
    {
        $builder = EmployeePerformanceWeekly::select();

        if($request->name) {
            $builder->where('name', 'like', '%'.$request->name.'%');
        }

        if($request->year) {
            $builder->whereHas('employee', function($q) use($request) {
                $q->where('year',$request->year);
            });
        }

        if($request->month) {
            $builder->whereHas('employee', function($q) use($request) {
                $q->where('month',$request->month);
            });
        }

        if($request->week) {
            $builder->whereHas('employee', function($q) use($request) {
                $q->where('week',$request->week);
            });
        }

        $employeePerformanceWeeklyList =  $builder->paginate(env('LIMIT_RECORD_PAGE',10));
        $namesArray = array_unique($employeePerformanceWeeklyList->pluck('name')->toArray());
        return view('admin.employee-performance-weekly.list',compact('employeePerformanceWeeklyList','namesArray'));
    }

    public function import(Request $request)
    {
        $file = $request->file('file');
        $week = $request->get('week');
        $month = $request->get('month');
        $year = $request->get('year');
        $customerType = $request->get('customer_type')=='outsource'?'out':'pro';
        $reportCreator = $request->get('report_creator')=='dev'?'reporttime':'spenttime';
        $request->validate([
            'file' => 'required|mimes:xlsx|max:10240',
        ]);

        try {
            Excel::import(new EmployeePerformanceWeeklyImport($week, $month, $year,$customerType,$reportCreator), $file);
        }catch (\Exception $exception){
            return redirect()->back()->with('error', 'File uploaded không đúng định dạng.');
        }

        return redirect()->back()->with('success', 'File uploaded successfully.');
    }

    public function edit($id){
        $user = Auth::user();
        if (!$user->isAdmin() && !$user->isAccountant()) {
            return view('errors.403');
        }
        $employeePerformanceWeekly = EmployeePerformanceWeekly::find($id);
        return view('admin.employee-performance-weekly.edit', compact('employeePerformanceWeekly'));
    }

    public function update(Request $request, $id){
        $user = Auth::user();
        if (!$user->isAdmin() && !$user->isAccountant()) {
            return view('errors.403');
        }

        $employeePerformanceWeekly = $request->all();

        $employeePerformanceWeekly = EmployeePerformanceWeekly::findOrFail($id)->update($employeePerformanceWeekly);

        if ($employeePerformanceWeekly) {
            return redirect()->back()->with('success', 'Cập nhật thành công');
        } else {
            return redirect()->back()->with('error', 'Cập nhật không thành công');
        }
    }

    public function destroy($id){
        $user = Auth::user();
        if (!$user->isAdmin() && !$user->isAccountant()) {
            return view('errors.403');
        }

        try {
            EmployeePerformanceWeekly::find($id)->delete();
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
        $employeePerformanceWeekly = EmployeePerformanceWeekly::find($ids);
        try {
            foreach ($employeePerformanceWeekly as $record) {
                $record->delete();
            }
            return response()->json("Xóa thành công một nhóm bản ghi được chọn");
        } catch (\Exception $e) {
            throw $e;
        }
    }
}
