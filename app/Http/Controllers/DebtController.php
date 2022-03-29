<?php

namespace App\Http\Controllers;

use App\Http\Requests\DebtRequest;
use App\Models\Customer;
use App\Models\Debt;
use Illuminate\Http\Request;

class DebtController extends Controller
{
    public function search(Request $request)
    {
        $customer_id = $request->search_customer;
        $pay_type = $request->search_pay_type;
        $start_date = $request->search_start_date;
        $end_date = $request->search_end_date;
        $status = $request->search_status;

        // dd($request->all());

        if ($start_date == null && $end_date != null) {

            $debts = Debt::where('customer_id', $customer_id)
                ->where('pay_type', $pay_type)
                ->where('end_date', $end_date)
                ->take(20)
                ->get();
            $customers = Customer::all();
            if (count($debts) == 0) {
                return Redirect()->back()->with('fail', 'Không tìm thấy kết quả phù hợp');
            } else {
                return view('admin.debts.list')->with(['debts' => $debts, 'customers' => $customers]);
            }
        }
        if ($end_date == null && $start_date != null) {
            $debts = Debt::where('customer_id', $customer_id)
                ->where('pay_type', $pay_type)
                ->where('start_date', $end_date)
                ->take(20)
                ->get();
            $customers = Customer::all();
            if (count($debts) == 0) {
                return Redirect()->back()->with('fail', 'Không tìm thấy kết quả phù hợp');
            } else {
                return view('admin.debts.list')->with(['debts' => $debts, 'customers' => $customers]);
            }
        }
        if ($end_date == null && $start_date == null) {
            $debts = Debt::where('customer_id', $customer_id)
                ->where('pay_type', $pay_type)
                ->take(20)
                ->get();
            // dd($debts);
            $customers = Customer::all();
            if (count($debts) == 0) {
                return Redirect()->back()->with('fail', 'Không tìm thấy kết quả phù hợp');
            } else {
                return view('admin.debts.list')->with(['debts' => $debts, 'customers' => $customers]);
            }

        }
    }

    public function index()
    {
        $customers = Customer::all();
        $debts = Debt::orderBy('id', 'desc')->paginate(10);
        return view('admin.debts.list')->with(['debts' => $debts, 'customers' => $customers]);
    }

    public function create()
    {
        $customers = Customer::all();
        return view('admin.debts.add')->with(['customers' => $customers]);;
    }

    public function store(DebtRequest $request)
    {
        $request->validated();
        $data = array();
        $data = $request->all();
        $debt = Debt::create($data);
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
        $customers = Customer::all();
        $debt = Debt::find($id);
        return view('admin.debts.edit')->with(['customers' => $customers, 'debt' => $debt]);
    }

    public function update(DebtRequest $request, $id)
    {
        $request->validated();
        $data = array();
        $data = $request->all();
        $debt = Debt::find($id)->update($data);
        if ($debt) {

            return Redirect()->back()->with('success', 'Cập nhật thành công');
        } else {
            return Redirect()->back()->with('error', 'Cập nhật thất bại');
        }
    }

    public function destroy($id)
    {
        $debt = Debt::find($id)->delete();
        if ($debt) {
            return Redirect()->back()->with('success', 'Xóa thành công');
        } else {
            return Redirect()->back()->with('fail', 'Xóa không thành công');
        }
    }
}
