<?php

namespace App\Http\Controllers;

use App\Exports\ExportDebtPay;
use App\Models\Customer;
use App\Models\DebtPay;
use App\Models\DebtPaymentLogProduct;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Maatwebsite\Excel\Facades\Excel;

class DebtPayController extends Controller
{

    public function searchAjax(Request $request)
    {
        return parent::searchNameAjax($request);
    }

    public function dropAjax(Request $request)
    {
        $success = [];
        $error = [];
        $ids = [];

        foreach ($request->itemsCheck as $item) {
            try {
                $debt = DebtPay::find($item);
                if ($debt) {
                    $debt->delete();
                    array_push($success, $debt->customer);
                } else {
                    array_push($ids, $item);
                }
            } catch (\Exception $e) {
                array_push($error, $debt->customer);
            }
        }
        return Response([
            'success' => $success,
            'error' => $error,
            'ids' => $ids
        ]);
    }

    public function index(Request $request)
    {
        $search_name = $request->search_name;
        $pay_type = $request->search_pay_type;
        $pay_from = $request->from;
        $pay_to = $request->to;
        $search_data = DB::table('customers')
            ->join(
                'debt_pays',
                'customers.id',
                '=',
                'customer_id'
            );
        if ($search_name) {
            $search_data = $search_data->where('customers.id',  $search_name);
        }
        if ($pay_type != null) {
            $search_data = $search_data->where('pay_type', $pay_type);
        }
        if ($pay_from != null) {
            $search_data = $search_data->where('pay_date', '>=', $pay_from);
        }
        if ($pay_to != null) {
            $search_data = $search_data->where('pay_date', '<=', $pay_to);
        }
        $search_data = $search_data->orderBy('debt_pays.id', 'desc')->paginate(env('LIMIT_RECORD_PAGE', 20));
        $customers = Customer::take(env('LIMIT_RECORD_PAGE', 10))->get();
        return view('admin.debt-pay.list')->with(['list_pay' => $search_data, 'total_share' => 0, 'customers' => $customers, 'search_name' => $search_name]);
    }

    public function create()
    {
        $customers = Customer::take(10)->select('id', 'name')->get();
        return view('admin.debt-pay.add')->with(['customers' => $customers]);
    }

    public function store(Request $request)
    {
        $data = array();
        $data = $request->all();
        $data['money'] = str_replace(',', "", $request->money);
        if ($request->hasFile('build_image')){
            $data['build_image'] = $this->upload($request);
        }
        $pay = DebtPay::create($data);
        if ($pay) {
            return Redirect()->back()->with('success', '');
        } else {
            return Redirect()->back()->with('error', '');
        }
    }

    public function show($id)
    {
        //
    }

    public function edit($id)
    {
        $customers = Customer::take(10)->select('id', 'name')->get();
        $pay = DebtPay::find($id);
        if ($pay) {
            return view('admin.debt-pay.edit')->with(['pay' => $pay, 'customers' => $customers]);
        } else {
            return redirect()->back()->with('notFound', '');
        }
    }

    public function update(Request $request, $id)
    {
        $data = array();
        $data = $request->all();
        $data['money'] = str_replace(',', "", $request->money);
        if ($request->hasFile('build_image')){
            $data['build_image'] = $this->upload($request);
        }
        if ($request->get('check_uploaded') == 'null'){
            $data['build_image'] = '';
        }
        $pay = DebtPay::find($id);
        if ($pay) {
            if ($pay->update($data)) {
                return Redirect()->back()->with('success', '');
            } else {
                return Redirect()->back()->with('error', '');
            }
        } else {
            return redirect()->back()->with('notFound', '');
        }
    }

    public function quickUpdate(Request $request)
    {
        // dd($request->id);
        $pay = DebtPay::find($request->id);
        if ($pay) {
            $pay->status = '1';
            $process = $pay->save();
            if ($process) {
                return Redirect()->back()->with('process_success', '');
            } else {
                return Redirect()->back()->with('process_error', '');
            }
        } else {
            return redirect()->back()->with('notFound', '');
        }
    }

    public function destroy($id)
    {
        // dd($id);
        $exist = DebtPaymentLogProduct::where('debt_pay_id', $id)->get();
        // dd($exist);
        if (count($exist) > 0) {
            // dd('ok ạ');
            return Redirect(route('debt-pay.index'))->with('exist', '');
        }

        $pay = DebtPay::find($id);
        if ($pay) {
            if ($pay->delete()) {
                return Redirect()->back()->with('success', '');
            } else {
                return Redirect()->back()->with('error', '');
            }
        } else {
            return redirect()->back()->with('notFound', '');
        }
    }

    public function export($ids){
        try {
            return Excel::download(new ExportDebtPay($ids), 'debt-pay.xlsx');
            \Session::flash('success', 'Download successfully.');
        } catch (\Exception $exception) {
            \Session::flash('error', $exception->getMessage());
        }
    }
}
