<?php

namespace App\Http\Controllers;

use App\Exports\ExportDebt;
use App\Http\Requests\DebtRequest;
use App\Models\Customer;
use App\Models\Debt;
use App\Models\DebtPaymentLogProduct;
use Illuminate\Http\Request;
use Maatwebsite\Excel\Facades\Excel;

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
        $ids = [];

        foreach ($request->itemsCheck as $item) {
            try {
                $debt = Debt::find($item);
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
        $pay_type = $request->pay_type;
        $start_date = $request->from;
        $end_date = $request->to;
        $status = $request->status;
        $paid = $request->paid;

        $send_mail = false;
        if ($search_name != "" && $paid == '0') {
            $send_mail = true;
        }

        $debts = Debt::with('customer')
            ->whereHas('customer', function ($query) use ($search_name) {
                $query->filterWhere('id', '=', $search_name);
            }) //filter where thay cho việc check if end_date có giá trị hay ko
            ->filterWhere('pay_type', '=', $pay_type)
            ->filterWhere('status', '=', $status)
            ->filterWhere('paid', '=', $paid)
            ->filterWhere('start_date', '>=', $start_date)
            ->filterWhere('start_date', '<=', $end_date)
            ->orderBy('id', 'desc')
            ->paginate(env('LIMIT_RECORD_PAGE', 20)); // Xử lý phân trang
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
//        dd($request);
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
            $request->total_price = str_replace(',', "", $request->total_price);
            $data['total_price'] = str_replace(',', "", $request->total_price);
            $data['recurring_payments'] = $request->total_price;
            if ($request->hasFile('build_image')){
                $data['build_image'] = $this->upload($request);
            }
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
        if ($debt) {
            return view('admin.debts.edit')->with(['customers' => $customers, 'debt' => $debt]);
        } else {
            return redirect()->back()->with('notFound', '');
        }
    }

    public function update(DebtRequest $request, $id)
    {
        // dd($request->all());
        $request->validated();
        $data = array();
        $data = $request->all();
        $data['total_price'] = str_replace(',', "", $request->total_price);
        $data['recurring_payments'] = str_replace(',', "", $request->recurring_payments);
        if ($request->hasFile('build_image')){
            $data['build_image'] = $this->upload($request);
        }
        if ($request->get('check_uploaded') == 'null'){
            $data['build_image'] = '';
        }
        $debt = Debt::find($id);
        if ($debt) {
            if ($debt->update($data)) {
                return Redirect()->back()->with('success', '');
            } else {
                return Redirect()->back()->with('error', '');
            }
        } else {
            return redirect()->back()->with('notFound', '');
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
            $debt = Debt::find($id);
            if ($debt) {
                if ($debt->delete()) {
                    return response([
                        'status' => "success"
                    ]);
                } else {
                    return response([
                        'status' => "error"
                    ]);
                }
            } else {
                return redirect()->back()->with('notFound', '');
            }
        }
    }

    public function export($ids)
    {
        try {
            return Excel::download(new ExportDebt($ids), 'debt.xlsx');
            \Session::flash('success', 'Download successfully.');
        } catch (\Exception $exception) {
            \Session::flash('error', $exception->getMessage());
        }

    }

    private function upload(Request $request)
    {
        if ($request->hasFile('build_image')) {
            $originName = $request->file('build_image')->getClientOriginalName();
            $fileName = pathinfo($originName, PATHINFO_FILENAME);
            $extension = $request->file('build_image')->getClientOriginalExtension();
            $fileName = $fileName . '_' . time() . '.' . $extension;

            $request->file('build_image')->move(public_path('media'), $fileName);

            $url = asset('media/' . $fileName);
            return $url;
        }
    }
}
