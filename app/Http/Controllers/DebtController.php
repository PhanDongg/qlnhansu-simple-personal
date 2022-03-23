<?php

namespace App\Http\Controllers;

use App\Http\Requests\DebtRequest;
use App\Models\Customers;
use App\Models\Debts;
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

            $debts = Debts::where('customer_id', $customer_id)
                ->where('pay_type', $pay_type)
                ->where('end_date', $end_date)
                ->take(20)
                ->get();
            $customers = Customers::all();
            if (count($debts) == 0) {
                return Redirect()->back()->with('fail', 'Không tìm thấy kết quả phù hợp');
            } else {
                return view('pages.debts.list')->with(['debts' => $debts, 'customers' => $customers]);
            }
        }
        if ($end_date == null && $start_date != null) {
            $debts = Debts::where('customer_id', $customer_id)
                ->where('pay_type', $pay_type)
                ->where('start_date', $end_date)
                ->take(20)
                ->get();
            $customers = Customers::all();
            if (count($debts) == 0) {
                return Redirect()->back()->with('fail', 'Không tìm thấy kết quả phù hợp');
            } else {
                return view('pages.debts.list')->with(['debts' => $debts, 'customers' => $customers]);
            }
        }
        if ($end_date == null && $start_date == null) {
            $debts = Debts::where('customer_id', $customer_id)
                ->where('pay_type', $pay_type)
                ->take(20)
                ->get();
            // dd($debts);
            $customers = Customers::all();
            if (count($debts) == 0) {
                return Redirect()->back()->with('fail', 'Không tìm thấy kết quả phù hợp');
            } else {
                return view('pages.debts.list')->with(['debts' => $debts, 'customers' => $customers]);
            }

        }
    }

    public function index()
    {
        //
        $customers = Customers::all();
        $debts = Debts::orderBy('id', 'desc')->paginate(20);
        return view('pages.debts.list')->with(['debts' => $debts, 'customers' => $customers]);
    }

    public function create()
    {
        //
        $customers = Customers::all();
        return view('pages.debts.add')->with(['customers' => $customers]);;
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
        return view('pages.debts.edit')->with(['customers' => $customers, 'debt' => $debt]);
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
        $delete = Debts::find($id)->delete();
        if ($delete) {
            return Redirect()->back()->with('success', 'Xóa thành công');
        } else {
            return Redirect()->back()->with('fail', 'Xóa không thành công');
        }
    }
}
