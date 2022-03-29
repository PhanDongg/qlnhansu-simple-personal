<?php

namespace App\Http\Controllers;

use App\Http\Requests\DebtRequest;
use App\Models\Customers;
use App\Models\Debts;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class DebtController extends Controller
{

    public function index(Request $request)
    {
        //
        $customer_id = $request->customer;
        $pay_type = $request->pay_type;
        $start_date = $request->start_date;
        $end_date = $request->end_date;
        $status = $request->status;
        //Where filter được định nghĩa trong đây /app/Models/BaseModel.php. Sử dụng Scope được hỗ trợ trong Laravel
        //https://viblo.asia/p/scope-trong-laravel-jvElamGAlkw
        $debts = Debts::filterWhere('customer_id','=', $customer_id) //filter where thay cho việc check if end_date có giá trị hay ko
            ->filterWhere('pay_type','=', $pay_type)
            ->filterWhere('status','=', $status)
            ->filterWhere('start_date','=', $start_date)
            ->filterWhere('end_date','=', $end_date)->orderBy('id', 'desc')
            ->paginate(20); // Xử lý phân trang
        $customers = Customers::all();
        return view('admin.debts.list')->with(['debts' => $debts, 'customers' => $customers]);
    }

    public function create()
    {
        //
        $customers = Customers::all();
        return view('admin.debts.add')->with(['customers' => $customers]);;
    }

    public function store(DebtRequest $request)
    {
        // dd($request->all());
        $request->validated();
        $data = array();
        $data = $request->all();
        $debt = Debts::create($data);
        if ($debt) {
            return Redirect()->back()->with('success', 'Tạo mới thành công');
        } else {
            return Redirect()->back()->with('error', 'Tạo mới thất bại');
        }
    }

    public function show($id)
    {
        //
    }

    public function edit($id)
    {
        //
        $customers = Customers::all();
        $debt = Debts::find($id);
        return view('admin.debts.edit')->with(['customers' => $customers, 'debt' => $debt]);
    }

    public function update(DebtRequest $request, $id)
    {
        $request->validated();
        $data = array();
        $data = $request->all();
        $debt = Debts::find($id)->update($data);
        if ($debt) {

            return Redirect()->back()->with('success', 'Cập nhật thành công');
        } else {
            return Redirect()->back()->with('error', 'Cập nhật thất bại');
        }
    }

    public function destroy($id)
    {
        $debt = Debts::find($id)->delete();
        if ($debt) {
            return Redirect()->back()->with('success', 'Xóa thành công');
        } else {
            return Redirect()->back()->with('fail', 'Xóa không thành công');
        }
    }
}
