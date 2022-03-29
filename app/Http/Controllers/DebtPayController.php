<?php

namespace App\Http\Controllers;

use App\Models\Customer;
use App\Models\DebtPay;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class DebtPayController extends Controller
{

    public function searchAjax(Request $request)
    {
        if ($query = $request->get('query')) {

            $search_data = Customer::where('name', 'like', "%$query%")->with('debtPay')->get();
            $response = '';
            foreach ($search_data as $row) {
                $response .= '<option value="' . $row->name . '">';
            }
            echo $response;
        }
    }

    public function search(Request $request)
    {
        $search_data = DB::table('debt_pays')
            ->join('customers', 'customer_id', '=', 'customers.id')
            ->where('name', 'like', "%$request->search_name%")
            ->where('pay_type', $request->search_pay_type)
            ->where('pay_date', $request->pay_date)
            ->paginate(10);
        // $customers = Customer::all();
        return view('admin.debt-pay.list')->with(['list_pay' => $search_data]);
    }

    public function index()
    {
        // $customers = Customer::all();
        $search_data = DB::table('debt_pays')
        ->join('customers', 'customer_id', '=', 'customers.id')
        ->select('*')
            ->paginate(10);
        // dd($search_data);
        return view('admin.debt-pay.list')->with(['list_pay' => $search_data]);
    }

    public function create()
    {
        $customers = Customer::all();
        return view('admin.debt-pay.add')->with(['customers' => $customers]);
    }

    public function store(Request $request)
    {
        $data = array();
        $data = $request->all();
        $pay = DebtPay::create($data);
        if ($pay) {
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
        $customers = Customer::all();
        $pay = DebtPay::find($id);
        return view('admin.debt-pay.edit')->with(['pay' => $pay, 'customers' => $customers]);
    }


    public function update(Request $request, $id)
    {
        $data = array();
        $data = $request->all();
        $pay = DebtPay::find($id)->update($data);
        if ($pay) {

            return Redirect()->back()->with('success', 'Cập nhật thành công');
        } else {
            return Redirect()->back()->with('fail', 'Cập nhật thất bại');
        }
    }

    public function destroy($id)
    {
        $pay = DebtPay::find($id)->delete();
        if ($pay) {
            return Redirect()->back()->with('success', 'Xóa thành công');
        } else {
            return Redirect()->back()->with('fail', 'Xóa không thành công');
        }
    }
}
