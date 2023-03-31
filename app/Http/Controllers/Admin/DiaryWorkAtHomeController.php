<?php

namespace App\Http\Controllers\Admin;

use App\Exports\ExportDiaryWorkAtHome;
use App\Http\Controllers\Controller;
use App\Models\DiaryWorkAtHome;
use App\Models\Employee;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Maatwebsite\Excel\Facades\Excel;

class DiaryWorkAtHomeController extends Controller
{
    /**
     * Display a listing of the resource.
     *
     * @return \Illuminate\Http\Response
     */

    const ALL_COMPANY = 0;

    public function index(Request $request)
    {
        $user = Auth::user();
        if (!$user->isAdmin() && !$user->isAccountant()) {
            return view('errors.403');
        }
        //
        $builder = DiaryWorkAtHome::select();

        $employee = Employee::select(['id', 'name'])->get();

        if ($request->start_date and $request->end_date) {
            $start_date = date("Y-m-d", strtotime($request->start_date));
            $end_date = date("Y-m-d", strtotime($request->end_date));
            $builder->where([['start_date', '>=', $start_date], ['end_date', '<=', $end_date]]);
        }
        if ($request->name && $request->name != 'allCompany') {
            $builder->whereHas('employee', function ($q) use ($request) {
                $q->where('name', 'like', '%' . $request->name . '%');
            });
        } elseif ($request->name && $request->name == 'allCompany') {
            $builder->where('employee_id', self::ALL_COMPANY);
        }

        $diary = $builder->orderBy('end_date', 'desc')->paginate(env('LIMIT_RECORD_PAGE', 20));
        // dd(DB::getQueryLog());
        return view('admin.diary-work-at-home.list', compact('diary', 'employee'));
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

        return view('admin.diary-work-at-home.add');
        //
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

        $diary = $request->all();
        $diary['start_date'] = date("Y-m-d", strtotime(str_replace('/', '-', $request->get('start_date'))));
        $diary['end_date'] = date("Y-m-d", strtotime(str_replace('/', '-', $request->get('end_date'))));

        $diary = DiaryWorkAtHome::create($diary);

        if ($diary) {
            return redirect()->back()->with('success', 'Tạo mới thành công');
        } else {
            return redirect()->back()->with('error', 'Tạo mới xin phép không thành công');
        }
//        }
//        return redirect()->back()->with('error', '');
        //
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
        $diary = DiaryWorkAtHome::find($id);
        $employee = Employee::active()->get();
        return view('admin.diary-work-at-home.edit', compact('diary', 'employee'));
        //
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
        //
        $user = Auth::user();
        if (!$user->isAdmin() && !$user->isAccountant()) {
            return view('errors.403');
        }

        $diary = $request->all();
        $diary['start_date'] = date("Y-m-d", strtotime(str_replace('/', '-', $request->get('start_date'))));
        $diary['end_date'] = date("Y-m-d", strtotime(str_replace('/', '-', $request->get('end_date'))));

        $diary = DiaryWorkAtHome::findOrFail($id)->update($diary);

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
        $user = Auth::user();
        if (!$user->isAdmin() && !$user->isAccountant()) {
            return view('errors.403');
        }

        try {
            DiaryWorkAtHome::find($id)->delete();
            return Redirect()->back()->with('success', 'Xóa thành công');
        } catch (\Exception $e) {
            //throw $e;
            return redirect()->back()->with('error', $e->getMessage());
        }
        //
    }

    // Lấy nhân viên
    public function getEmployee(Request $request)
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
        $diary = DiaryWorkAtHome::find($ids);
        try {
            foreach ($diary as $dia) {
                $dia->delete();
            }
            return response()->json("Xóa thành công một nhóm bản ghi được chọn");
        } catch (\Exception $e) {
            throw $e;
        }
    }

    public function export($ids)
    {
        try {
            return Excel::download(new ExportDiaryWorkAtHome($ids), 'diary_work_at_home.xlsx');
            \Session::flash('success', 'Download successfully.');
        } catch (\Exception $exception) {
            \Session::flash('error', $exception->getMessage());
        }
    }

}
