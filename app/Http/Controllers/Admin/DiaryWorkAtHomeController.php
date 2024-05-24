<?php

namespace App\Http\Controllers\Admin;

use App\Exports\ExportDiaryWorkAtHome;
use App\Http\Controllers\Controller;
use App\Models\DiaryWorkAtHome;
use App\Models\Employee;
use App\Models\Settings;
use Carbon\Carbon;
use DateTimeZone;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Http;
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

        $employee = Employee::select(['id', 'name'])
            ->orderBy('status', 'desc')
            ->orderBy('name', 'asc')
            ->get();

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

        $diaryList = $builder->get();

        $totalHoliday = 0;
        foreach ($diaryList as $dry){
            $timeEndDate = strtotime($dry->end_date);
            $timeStartDate = strtotime($dry->start_date);
            $seconds_diff = -1;
            if($timeEndDate>=$timeStartDate){
                $seconds_diff  = $timeEndDate - $timeStartDate;
            }
            $days_diff = $seconds_diff > -1 ? round($seconds_diff / (60 * 60 * 24)) + 1 : 0;

            switch ($dry->time) {
                case 0:
                    break;
                case 2:
                case 1:
                    $days_diff /= 2;
                    break;
            }
            $totalHoliday += $days_diff;
        }

        $diary = $builder->orderBy('end_date', 'desc')->paginate(env('LIMIT_RECORD_PAGE', 20));
        // dd(DB::getQueryLog());
        return view('admin.diary-work-at-home.list', compact('diary', 'employee','totalHoliday'));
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

    public function export(Request $request)
    {
        try {
            return Excel::download(new ExportDiaryWorkAtHome($request->get('name'),$request->get('start_date'),$request->get('end_date')), 'diary_work_at_home.xlsx');
            \Session::flash('success', 'Download successfully.');
        } catch (\Exception $exception) {
            \Session::flash('error', $exception->getMessage());
        }
    }

    public function syncClickup(Request $request)
    {

        $employeeId = $request->get('employee_id');
        $startDate = $request->get('start_date');
        $endDate = $request->get('end_date');

        $allCompany = 0;
        if (empty($startDate) || empty($endDate)) {
            return response()->json(['error' => 'Bạn cần nhập ngày bắt đầu và ngày kết thúc'], 404);
        }

        $employeeEmail = array();
        if ($employeeId == $allCompany) {
            $listEmployee = Employee::active()->get();
            if (empty($listEmployee)) {
                return response()->json(['error' => 'Không tìm thấy nhân viên trong công ty'], 404);
            }

            foreach ($listEmployee as $employee) {
                if (!empty($employee->email_click_up)) {
                    $employeeEmail[] = $employee->email_click_up;
                }
            }
        } else {
            $employee = Employee::find($employeeId);
            $employeeEmail[] = $employee->email_click_up;
            if (empty($employeeEmail)) {
                return response()->json(['error' => 'Nhân viên không tồn tại email click up'], 404);
            }
        }

        $code = '316339_c09efaba135d45b354a898448dd042622b0df61fc383a69c054de2a867a84d52';
        $codeFromDB = Settings::where('key','CODE_CLICK_UP')->active()->first()->value;

        if(!empty($codeFromDB)){
            $code = $codeFromDB;
        }

        $teamInfo = $this->getClickUpUserId($employeeEmail,$code);

        $startDateTimestamp = Carbon::createFromFormat('d/m/Y', $startDate, new DateTimeZone('Asia/Ho_Chi_Minh'))->startOfDay()->timestamp * 1000;
        $endDateTimestamp = Carbon::createFromFormat('d/m/Y', $endDate, new DateTimeZone('Asia/Ho_Chi_Minh'))
                ->addDays(1)->startOfDay()->timestamp * 1000;
        error_log($endDateTimestamp);
        $getTimeOnClickup = $this->exportTime($teamInfo, $startDateTimestamp, $endDateTimestamp,$code);

        return response()->json([
            'time' => $getTimeOnClickup,
            'list_employee' => implode(',', $employeeEmail)
        ]);
    }

    public function getClickUpUserId($employeeEmail,$code)
    {

        $response = Http::withHeaders([
            'Authorization' => $code,
            'Content-Type' => 'application/json'
        ])->get('https://api.clickup.com/api/v2/team');

        $dataResponse = $response->object()->teams;
        $members = $dataResponse[0]->members;

        $responseTeamId = $dataResponse[0]->id;

        $teamInfo = array();
        $teamInfo['team_id'] = $responseTeamId;

        foreach ($members as $member) {

            if (in_array($member->user->email, $employeeEmail)) {
                $teamInfo['user_id'][] = $member->user->id;
            }
        }

        return $teamInfo;
    }

    public function exportTime($teamInfo, $startDateTimestamp, $endDateTimestamp,$code)
    {

        $teamId = $teamInfo['team_id'];
        $query = array(
            "start_date" => $startDateTimestamp,
            "end_date" => $endDateTimestamp,
            "assignee" => implode(',', $teamInfo['user_id'])
        );

        $response = Http::withHeaders([
            'Authorization' => $code,
            'Content-Type' => 'application/json'
        ])->get('https://api.clickup.com/api/v2/team/' . $teamId . '/time_entries?' . http_build_query($query));

        $dataResponse = $response->object()->data;
        $countTimestamp = 0;
        foreach ($dataResponse as $data) {
            if (!empty($data->start) && !empty($data->end)) {
                $countTimestamp += ($data->end - $data->start);
            }
        }

        return round($countTimestamp / 3600000, 2);

    }
}
