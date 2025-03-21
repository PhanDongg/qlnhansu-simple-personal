<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Diary;
use App\Models\Employee;
use App\Models\ManageReview;
use App\Models\Settings;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Validator;

class DiaryController extends Controller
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

        $employee = Employee::select(['id','name'])
            ->orderBy('status', 'desc')
            ->orderBy('name', 'asc')
            ->get();
        DB::enableQueryLog();
        $builder = Diary::select();

        if($request->start_date and $request->end_date) {
            $start_date = date( "Y-m-d", strtotime($request->start_date));
            $end_date = date( "Y-m-d", strtotime($request->end_date));
            $builder->where([ [ 'applicable_date', '>=', $start_date ], ['applicable_date', '<=', $end_date] ] );
        }
        if($request->name) {
            $builder->whereHas('employee', function($q) use($request) {
                $q->where('name', 'like', '%'.$request->name.'%');
            });
        }

        $diary = $builder->orderBy('end_date', 'desc')->paginate(env('LIMIT_RECORD_PAGE',20));
        // dd(DB::getQueryLog());
        return view('admin.diary.list', compact('diary','employee'));
    }

    /**
     * Show the form for creating a new resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function create(Request $request)
    {
        $user = Auth::user();
        if(!$user->isAdmin() && !$user->isAccountant()){
            return view('errors.403');
        }

        $diary = [];

        if (!empty($request->review_id)){
            $manageReview = ManageReview::find($request->review_id);

            $diary['applicable_date'] = $manageReview->apply_from_date;
            $diary['management_allowance'] = $manageReview->management_allowance;
            $diary['average_annual_salary'] = $manageReview->average_annual_salary;
            $diary['total_annual_leave'] = $manageReview->total_annual_leave;
            $diary['employee_id'] = $manageReview->employee_id;
            $diary['month_salary'] = (int)str_replace(',','',$manageReview->salary) + (int)str_replace(',','',$manageReview->management_allowance);
            $diary['end_date'] = $request->end_date??'';

            $oldDiary = Diary::where('employee_id', $manageReview->employee_id)
                ->latest('applicable_date')
                ->first();

            if (!empty($oldDiary)){
                $insurance = $oldDiary->insurance;
                $union_fund = $oldDiary->union_fund;
            }else{
                $insurance = Settings::where('key','INSURANCE_DEFAULT')->active()->first()->value;
                $union_fund = Settings::where('key','UNION_FOUND_DEFAULT')->active()->first()->value;
            }


            str_replace(',','',$manageReview->salary);
            $diary['insurance'] = $insurance;
            $diary['union_fund'] = $union_fund;
        }

        return view('admin.diary.add',compact('diary'));
    }

    // Lấy nhân viên
    public function getEmployee(Request $request) {
        $user = Auth::user();
        if(!$user->isAdmin() && !$user->isAccountant()){
            return view('errors.403');
        }

        $employee = Employee::select(['id', 'name'])->whereDoesntHave('diary', function ($q) use($request) {
                    $q->where([ ['applicable_date', '<=' , $request->applicable_date],
                    ['end_date', '>=' , $request->applicable_date]])
                    ->orWhere([ ['applicable_date', '<=' , $request->end_date],
                    ['end_date', '>=' , $request->end_date] ]);
                })->active()->orderBy('name', 'DESC')->get();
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
        $this->validator($request->all())->validate();
        $builder = Diary::where('employee_id', $request->employee_id)->where('applicable_date','>=',$request->applicable_date);
        if($request->end_date){
            $builder->where('end_date','<=',$request->end_date);
        }
        $oldDiary = $builder->get();

        if(!count($oldDiary)) {
            $diary = Diary::create($request->all());

            if ($diary) {
                return redirect()->back()->with('success', 'Tạo mới thành công');
            } else {
                return redirect()->back()->with('error', 'Tạo mới không thành công');
            }
        }
        return redirect()->back()->with('error', 'Khoảng lương này đã tồn tại với nhân viên này.');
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


    public function getEditEmployee(Request $request) {
        $user = Auth::user();
        if(!$user->isAdmin() && !$user->isAccountant()){
            return view('errors.403');
        }
        // return $request->id;

        $employee = Employee::select(['id', 'name'])->whereDoesntHave('diary', function ($q) use($request) {
                    $q->where([  ['applicable_date', '<=' , $request->applicable_date],
                    ['end_date', '>=' , $request->applicable_date]])
                    ->orWhere([  ['applicable_date', '<=' , $request->end_date],
                    ['end_date', '>=' , $request->end_date] ]);
                })->orWhere('id', '=', $request->id)->orderBy('name', 'asc')->get();

        if ($employee) {
            return response()->json($employee);
        }else{
            return response()->json([]);
        }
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
        $this->validator($request->all())->validate();

        // dd($id);
        $builder = Diary::where([ ['employee_id', $request->employee_id],
        ['applicable_date','<=',$request->applicable_date],
        ['end_date','>=',$request->applicable_date], ['id', '!=', $id] ])
        ->orWhere([ ['employee_id', $request->employee_id],
        ['applicable_date','<=',$request->end_date],
        ['end_date','>=',$request->end_date], ['id', '!=', $id] ]);

        $oldDiary = $builder->get();

        if(count($oldDiary)) {
            return redirect()->back()->with('error', 'Khoảng lương này đã tồn tại với nhân viên này.');
        }
        else {
            $diary = Diary::findOrFail($id)->update($request->all());

            if ($diary) {
                return redirect()->back()->with('success', 'Cập nhật thành công');
            } else {
                return redirect()->back()->with('error', 'Cập nhật không thành công');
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
            Diary::find($id)->delete();
            return Redirect()->back()->with('success', 'Xóa thành công');
        }
        catch(\Exception $e) {
            //throw $e;
            return redirect()->back()->with('error',  $e->getMessage());
        }
    }

    protected function validator(array $data)
    {
        $message = array(
            'required' => 'Thông tin bắt buộc',
            'end_date.after_or_equal' => 'Ngày kết thúc không hợp lệ'
        );
        return Validator::make($data, [
            'applicable_date' => ' required |date',
            'end_date' => 'date | after_or_equal:applicable_date',
        ],$message);
    }

    public function deleteAll(Request $request) {
        $user = Auth::user();
        if(!$user->isAdmin() && !$user->isAccountant()){
            return view('errors.403');
        }
        $ids = $request->options;
        $diary = Diary::find($ids);
        try {
            foreach ($diary as $dia) {
                  $dia->delete();
            }
            return response()->json("Xóa thành công một nhóm bản ghi được chọn");
        } catch (\Exception $e) {
            throw $e;
        }
    }

    public function getBenefitsInfo(Request $request)
    {
        $diaryList = Diary::getListSalaryOfTheMonthOfEmployee($request->employee_id, $request->month, $request->year);
        $benefitsInfo = [];
        foreach ($diaryList as $diary) {
            $benefitsInfo['other_benefits'] = $diary->other_benefits;
            $benefitsInfo['other_benefits_note'] = $diary->other_benefits_note;
        }

        return response()->json($benefitsInfo);
    }
}
