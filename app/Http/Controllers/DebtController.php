<?php

namespace App\Http\Controllers;

use App\Http\Requests\DebtRequest;
use App\Models\Customer;
use App\Models\Debt;
use App\Models\DebtPaymentLogProduct;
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

        $debts = Debt::filterWhere('customer_id', '=', $customer_id) //filter where thay cho việc check if end_date có giá trị hay ko
            ->filterWhere('pay_type', '=', $pay_type)
            ->filterWhere('status', '=', $status)
            ->filterWhere('start_date', '=', $start_date)
        ->filterWhere('end_date', '=', $end_date)
        ->orderBy('id', 'desc')
        ->paginate(10); // Xử lý phân trang
        $customers = Customer::all();
        $payments = DebtPaymentLogProduct::all();
        // dd($debts->debtPaymentLogProduct);
        return view('admin.debts.list')->with(['debts' => $debts, 'customers' => $customers, 'payments' => $payments]);
        //
    }

    public function create()
    {
        $customers = Customer::all();
        return view('admin.debts.add')->with(['customers' => $customers]);;
    }

    public function store(DebtRequest $request)
    {
        $request->validated();
        $exist = Debt::where('customer_id', $request->customer_id)
        ->where('product_name', $request->product_name)
        ->where('total_price', $request->total_price)
        ->where('pay_type', $request->pay_type)
        ->where('start_date', $request->start_date)
        ->where('end_date', $request->end_date)
        ->where('note', $request->note)
        ->where('status', $request->status)
        ->get();
        if (count($exist) == 0) {
            $data = array();
            $data = $request->all();
            $request->total_price =  str_replace(',', "", $request->total_price);
            $data['total_price'] = str_replace(',', "", $request->total_price);
            $debt = Debt::create($data);
            if ($debt) {
                return Redirect()->back()->with('success', 'Tạo mới thành công');
            } else {
                return Redirect()->back()->with('error', 'Tạo mới thất bại');
            }
        } else {
            return Redirect()->back()->with('exist', 'Bản ghi đã tồn tại');
        }
    }

    public function show($id)
    {
        //
    }

    public function edit($id)
    {
        //
        $customers = Customer::all();
        $debt = Debt::find($id);
        return view('admin.debts.edit')->with(['customers' => $customers, 'debt' => $debt]);
    }

    public function update(DebtRequest $request, $id)
    {
        $request->validated();
        $data = array();
        $data = $request->all();
        $data['total_price'] = str_replace(',', "", $request->total_price);
        $debt = Debt::find($id)->update($data);
        if ($debt) {

            return Redirect()->back()->with('success', 'Cập nhật thành công');
        } else {
            return Redirect()->back()->with('error', 'Cập nhật thất bại');
        }
    }

    public function destroy($id)
    {
        $exist = DebtPaymentLogProduct::where('debt_id', $id)->get();
        if (count($exist) > 0) {
            return Redirect()->back()->with('exist', 'Bản ghi này đang được sử dụng');
        } else {
            $debt = Debt::find($id)->delete();
            if ($debt) {
                return Redirect()->back()->with('success', 'Xóa thành công');
            } else {
                return Redirect()->back()->with('fail', 'Xóa không thành công');
            }
        }
    }
}
