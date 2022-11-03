<?php

namespace App\Http\Controllers\Admin;

use app\core\Person;
use App\Exports\ExportEmployee;
use App\Exports\ExportLeaveDiary;
use app\Helper\Export\DeslFobPriceExport;
use App\Http\Controllers\Controller;
use App\Http\Requests\EmployeeRequest;
use App\Models\Employee;
use Illuminate\Validation\Rule;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\Validation\Rules\Password;
use Maatwebsite\Excel\Facades\Excel;

//use Illuminate\Support\Facades\DB;

class EmployeeController extends Controller {

    /**
     * Display a listing of the resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function index(Request $request) {
        //
        $user = Auth::user();
        if (!$user->isAdmin() && !$user->isAccountant()) {
            return view('errors.403');
        }

        $builder = Employee::filterWhere('status', '=', $request->status);

        if ($request->name) {
            $builder->where('name', 'like', '%' . $request->name . '%');
        }

        $listsStaff = $builder->orderby('name', 'asc')->paginate(env('LIMIT_RECORD_PAGE', 20));
        $employee = Employee::select(['id', 'name'])->get();

        return view('admin.employee.list', compact('listsStaff','employee'));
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
        return view('admin.employee.add');
    }

    /**
     * Store a newly created resource in storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @return \Illuminate\Http\Response
     */
    public function store(EmployeeRequest $request) {
        $user = Auth::user();
        if (!$user->isAdmin() && !$user->isAccountant()) {
            return 1;
            return view('errors.403');
        }
        $request->validated();
        $check = Employee::where('username', $request->username)->get();

        if (count($check)) {
            return redirect()->back()->with('error', "Tài khoản đăng nhập đã tồn tại!");
        } else {
            try {
                $data = array();
                $data = request()->all();
                $employee = new Employee();
                $employee->fill($data);
                $employee->password = Hash::make(request()->input('password'));
                $employee->save();
                return redirect()->back()->with('success', 'Tạo mới thành công');
            } catch (\Exception $e) {
                //throw $e;
                return redirect()->back()->with('error', $e->getMessage());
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
        $employee = Employee::find($id);
        return view('admin.employee.edit', ['employee' => $employee]);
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

        $request->validate(
            [
                'name' => 'not_regex:/[!@#$%^&*_+,.\/<>?)]/u',
                'phone' => 'regex:/^([0-9\s\-\+\(\)]*)$/|min:10',
                'account_number' => 'regex:/^([0-9\s\-\+\(\)]*)$/',
                'password' => [ 'nullable','not_regex:/[!@#$%^&*_+,.\/<>?)]/u',
                        Password::min(8)->letters()->numbers()->mixedCase(),
                        function($attribute, $value, $fail) {
                            if(Person::is_characters($value)) {
                                return $fail(__(" Mật khẩu không chứa các ký tự có dấu và khoảng trắng!"));
                            }
                        }
                    ],
                'password_confirmation' => 'same:password',
                'username' => [Rule::unique('employees')->ignore($id),'not_regex:/[!@#$%^&*_+,.\/<>?)]/u',
                        function($attribute, $value, $fail) {
                            if(Person::is_characters($value)) {
                                return $fail(__(" Tài khoản không chứa các ký tự có dấu và khoảng trắng!"));
                            }
                        }
                    ],
                'email' => [Rule::unique('employees')->ignore($id)],
            ],
            [
                "name.not_regex" => 'Lỗi kí tự',
                'phone.regex' => 'Chỉ được nhập chữ số',
                'phone.min' => 'Nhập tối thiểu 10 số',
                'account_number.regex' => 'Chỉ được nhập chữ số',
                'same' => 'Mật khẩu không trùng khớp',
                'username.unique' => 'Tài khoản đã tồn tại',
                'username.not_regex' => 'Tài khoản không chứa kí tự đặc biệt',
                'password.not_regex' => ' Mật khẩu không chứa kí tự đặc biệt',
                'password.min' => ' Mật khẩu phải có ít nhất 8 ký tự.',
                'email.unique' => 'Email đã tồn tại'
            ]
        );
        $employee = Employee::findOrFail($id);
        try {
            $data = array();
            $data = $request->all();
            $employee->fill($data);

            if ($request->input('password') != null) {
                $employee->password = Hash::make(request()->input('password'));
            }

            $employee->save();
            return redirect()->back()->with('success', 'Cập nhật thành công');
        } catch (\Exception $e) {
            //throw $e;
            return redirect()->back()->with('error', $e->getMessage());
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
        //$id = intval($id);
        //DB::connection()->enableQueryLog();
        /* $nhatky = Employee::find($id)->diary()->get();
          $luongthang = Employee::find($id)->salary()->get();
          $chamcong = Employee::find($id)->timekeep()->get(); */
        $employ = Employee::find(intval($id));
        $nhatky = $employ->diary()->get();
        $luongthang = $employ->salary()->get();
        $chamcong = $employ->timekeep()->get();
        //echo "<pre>";
        //print_r(DB::getQueryLog());
        //dd($nhatky);
        if (count($nhatky)) {
            return Redirect()->back()->with('error', 'Không thể xóa vì đang được sử dụng ở bảng nhật ký');
        } else if (count($luongthang)) {
            return Redirect()->back()->with('error', 'Không thể xóa vì đang được sử dụng ở bảng lương tháng');
        } else if (count($chamcong)) {
            return Redirect()->back()->with('error', 'Không thể xóa vì đang được sử dụng ở bảng chấm công');
        } else {
            Employee::find($id)->delete();
            return Redirect()->back()->with('success', 'Xóa thành công');
        }
    }

    public function deleteAll(Request $request) {
        $user = Auth::user();
        if (!$user->isAdmin() && !$user->isAccountant()) {
            return view('errors.403');
        }
        $ids = $request->options;
        $employee = Employee::find($ids);
        $er = [];
        $suc = [];
        try {
            foreach ($employee as $emp) {
                //$id = intval($emp->id);
                $employeeInfo = Employee::find($id);
                $nhatky = $employeeInfo->diary()->get();
                $luongthang = $employeeInfo->salary()->get();
                $chamcong = $employeeInfo->timekeep()->get();
                if (count($nhatky) || count($luongthang) || Count($chamcong)) {
                    array_push($er, $emp->name);
                } else {
                    $emp->delete();
                    array_push($suc, $emp->name);
                }
            }
            $string = implode(",", $er);
            $string_suc = implode(",", $suc);
            if (count($er) && count($suc)) {
                return response()->json("Xóa thành công: $string_suc  - Xóa không thành công: $string :[Những nhân viên này đang được sử dụng]");
            } elseif (count($er)) {
                return response()->json("Xóa không thành công: $string :[Những nhân viên này đang được sử dụng]");
            } else {
                return response()->json("Xóa thành công: $string_suc");
            }
        } catch (\Exception $e) {
            throw $e;
        }
    }

    public function export(){
        try {
            return Excel::download(new ExportEmployee(), 'employee.xlsx');
            \Session::flash('success', 'Download successfully.');
        } catch (\Exception $exception) {
            \Session::flash('error', $exception->getMessage());
        }
        return back();
    }

    public function exportLeaveDiary($year){
        try {
            return Excel::download(new ExportLeaveDiary($year), 'export-leave-diary.xlsx');
            \Session::flash('success', 'Download successfully.');
        } catch (\Exception $exception) {
            \Session::flash('error', $exception->getMessage());
        }
        return back();
    }

}
