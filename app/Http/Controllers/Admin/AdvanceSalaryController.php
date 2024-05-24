<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\AdvanceSalary;
use App\Models\Diary;
use App\Models\Employee;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;

class AdvanceSalaryController extends Controller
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

        $employee = Employee::select(['id', 'name'])
            ->orderBy('status', 'desc')
            ->orderBy('name', 'asc')
            ->get();
        DB::enableQueryLog();
        $builder = AdvanceSalary::select();

        if ($request->start_date and $request->end_date) {
            $start_date = date("Y-m-d", strtotime($request->start_date));
            $end_date = date("Y-m-d", strtotime($request->end_date));
            $builder->where([['date', '>=', $start_date], ['date', '<=', $end_date]]);
        }
        if ($request->name && $request->name != 'allCompany') {
            $builder->whereHas('employee', function ($q) use ($request) {
                $q->where('name', 'like', '%' . $request->name . '%');
            });
        }
//elseif($request->name && $request->name == 'allCompany'){
//            $builder->where('employee_id',self::ALL_COMPANY);
//        }

        $advances = $builder->orderBy('date', 'desc')->paginate(env('LIMIT_RECORD_PAGE', 20));
        // dd(DB::getQueryLog());
        return view('admin.advance-salary.list', compact('advances', 'employee'));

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

        return view('admin.advance-salary.add');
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
        $requestData = $request->all();
//        $requestData['status'] = AdvanceSalary::STATUS_WAIT_APPROVE;
        $requestData['amount'] = floatval(str_replace(',','',$requestData['amount']));
        $advance = AdvanceSalary::create($requestData);

        if ($advance) {
            return redirect()->back()->with('success', 'Tạo mới thành công');
        } else {
            return redirect()->back()->with('error', 'Tạo mới xin phép không thành công');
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
        //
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
        $advance = AdvanceSalary::find($id);
        return view('admin.advance-salary.edit', compact('advance'));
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
        $user = Auth::user();
        if (!$user->isAdmin() && !$user->isAccountant()) {
            return view('errors.403');
        }

        $advanceSalaryArray = $request->all();
        $advanceSalaryArray['amount'] = (float) str_replace(',', '', $advanceSalaryArray['amount']);
        $diary = AdvanceSalary::findOrFail($id)->update($advanceSalaryArray);

        if ($diary) {
            return redirect()->back()->with('success', 'Cập nhật thành công');
        } else {
            return redirect()->back()->with('error', 'Cập nhật không thành công');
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
        //
        $user = Auth::user();
        if (!$user->isAdmin() && !$user->isAccountant()) {
            return view('errors.403');
        }

        try {
            AdvanceSalary::find($id)->delete();
            return Redirect()->back()->with('success', 'Xóa thành công');
        } catch (\Exception $e) {
            //throw $e;
            return redirect()->back()->with('error', $e->getMessage());
        }
    }


    // Lấy nhân viên
    public function getEmployee()
    {
        $user = Auth::user();
        if (!$user->isAdmin() && !$user->isAccountant()) {
            return view('errors.403');
        }
        $employee = Employee::select(['id', 'name'])->active()->orderBy('name', 'DESC')->get();
        if ($employee) {
            return response()->json($employee);
        } else {
            return response()->json([]);
        }
    }

    public function deleteAll(Request $request)
    {
        $user = Auth::user();
        if (!$user->isAdmin() && !$user->isAccountant()) {
            return view('errors.403');
        }
        $ids = $request->options;
        $advances = AdvanceSalary::find($ids);
        try {
            foreach ($advances as $advance) {
                $advance->delete();
            }
            return response()->json("Xóa thành công một nhóm bản ghi được chọn");
        } catch (\Exception $e) {
            throw $e;
        }
    }

    public function getTotalAdvance(Request $request)
    {
        $totalAmount = AdvanceSalary::where('employee_id', $request->employee_id)
            ->where('status',AdvanceSalary::STATUS_APPROVE)
            ->whereYear('date','=',$request->year)
            ->whereMonth('date','=',$request->month)
            ->get()->toArray();

        return response()->json($totalAmount);
    }

}
