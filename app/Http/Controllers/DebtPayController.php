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

    // public function search(Request $request)
    // {
    //     $search_data = DB::table('debt_pays')
    //         ->join('customers', 'customer_id', '=', 'customers.id')
    //         ->where('name', 'like', "%$request->search_name%")
    //         ->where('pay_type', $request->search_pay_type)
    //         ->where('pay_date', $request->pay_date)
    //         ->paginate(10);
    //     return view('admin.debt-pay.list')->with(['list_pay' => $search_data]);
    // }

    public function index(Request $request)
    {
        $customer_name = $request->search_name;
        $pay_type = $request->search_pay_type;
        $pay_date = $request->search_pay_date;
        // dd($request->search_pay_date);
        //     $data = Customer::with('debtPay');
        //     if ($customer_name) {
        //         $data = $data->where('name', 'like', '%' . $customer_name . '%');
        //     }
        //     if ($request->search_pay_type != null) {
        //         $data = $data->whereHas('debtPay', function ($q) use ($request) {
        //             $q->where('pay_type', $request->search_pay_type);
        //         });
        //     }
        //     if ($request->pay_date) {
        //         $data = $data->whereHas('debtPay', function ($q) use ($request) {
        //             $q->where('pay_date', $request->pay_date);
        //         });
        //     }
        //     $data = $data->paginate(10);
        //     // @dd($data);

        $search_data = DB::table('debt_pays')
        ->join(
            'customers',
            'customer_id',
            '=',
            'customers.id'
        );
        if ($customer_name) {
            $search_data = $search_data->where('name', 'like', "%$customer_name%");
        }
        if ($pay_type != null) {
            // dd('cós');
            $search_data = $search_data->where('pay_type', $pay_type);
        }
        if ($pay_date != null) {
            $search_data = $search_data->where('pay_date', $pay_date);
        }

        $search_data = $search_data->paginate(10);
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
            return Redirect()->back()->with('error', 'Tạo mới thất bại ');
        }

    }

    public function show($id)
    {
        //
    }


    public function edit($id)
    {
        $customers = Customer::all();
        // dd($customers);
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
