<?php

namespace App\Http\Controllers;

use App\Http\Requests\DebtRequest;
use App\Models\Customer;
use App\Models\Debt;
use App\Models\DebtPaymentLogProduct;
use Facade\FlareClient\Http\Response;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class DebtController extends Controller
{

    public function searchAjax(Request $request)
    {
        return parent::searchNameAjax($request);
    }

    public function dropAjax(Request $request)
    {
        $success = [];
        $error = [];

        foreach ($request->itemsCheck as $item) {
            try {
                $debt = Debt::find($item);
                $debt->delete();
                array_push($success, $debt->customer);
            } catch (\Exception $e) {
                array_push($error, $debt->customer);
            }
        }
        return Response([
            'success' => $success,
            'error' => $error
        ]);
    }

    public function index(Request $request)
    {
        $search_name = $request->search_name;
        $pay_type = $request->pay_type;
        $start_date = $request->start_date;
        $end_date = $request->end_date;
        $status = $request->status;
        $paid = $request->paid;

        $send_mail = false;
        if ($search_name != "" && $paid == 0) {
            $send_mail = true;
        }

        $debts = Debt::with('customer')
        ->whereHas('customer', function ($query) use ($search_name) {
            $query->filterWhere('id', '=', $search_name);
        }) //filter where thay cho việc check if end_date có giá trị hay ko
            ->filterWhere('pay_type', '=', $pay_type)
            ->filterWhere('status', '=', $status)
            ->filterWhere('paid', '=', $paid)
            ->filterWhere('start_date', '=', $start_date)
        ->filterWhere('end_date', '=', $end_date)
        ->orderBy('id', 'desc')
        ->paginate(env('LIMIT_RECORD_PAGE',20)); // Xử lý phân trang
        $customers = Customer::take(env('LIMIT_RECORD_PAGE', 10))->get();
        return view('admin.debts.list')->with(['debts' => $debts, 'customers' => $customers, 'send_mail' => $send_mail, 'search_name' => $search_name]);
        //
    }

    public function create()
    {
        $customers = Customer::take(10)->get();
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
        $customers = Customer::take(10)->select('id', 'name')->get();
        $debt = Debt::find($id);
        return view('admin.debts.edit')->with(['customers' => $customers, 'debt' => $debt]);
    }

    public function update(DebtRequest $request, $id)
    {
        // dd($request->all());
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
            return response([
                'status' => 'exits'
            ]);
        } else {
            $debt = Debt::find($id)->delete();
            if ($debt) {
                return response([
                    'status' => "success"
                ]);
            } else {
                return response([
                    'status' => "error"
                ]);
            }
        }
    }
}
