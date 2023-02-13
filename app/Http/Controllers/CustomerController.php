<?php

namespace App\Http\Controllers;

use App\Exports\ExportCustomer;
use App\Http\Requests\CustomersRequest;
use App\Models\Customer;
use App\Models\Debt;
use App\Models\DebtPay;
use App\Models\Email;
use Facade\FlareClient\Http\Response;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Redirect;
use Maatwebsite\Excel\Facades\Excel;

// use App\Http\Controllers\Exception;

class CustomerController extends Controller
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
                $customer = Customer::find($item);
                if ($customer) {
                    $customer->delete();
                    array_push($success, $customer);
                } else {
                    array_push($ids, $item);
                }
            } catch (\Exception $e) {
                array_push($error, $customer);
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
        $customer_name = $request->search_name;
        $customer_phone = $request->search_phone;
        $customer_potential = $request->search_potential;
        $customer_file = $request->search_file;
        $customers = Customer::filterWhere('id', '=', $customer_name)
            ->whereFullLike('phone', $customer_phone)
            ->filterWhere('potential', '=', $customer_potential)
            ->filterWhere('file', '=', $customer_file)
            ->orderBy('name')
            ->paginate(env('LIMIT_RECORD_PAGE', 20));
        return view('admin.customers.list')->with(['customers' => $customers, 'search_name' => $customer_name]);
    }

    public function create()
    {
        //
        return view('admin.customers.add');
    }

    public function store(CustomersRequest $request)
    {
        //
        $request->validated();
        $exits = Customer::where('name', $request->name)
        ->where('phone', $request->phone)
        ->where('email', $request->email)
        ->where('skype', $request->skype)
        ->where('address', $request->address)
        ->where('potential', $request->potential)
        ->where('file', $request->file)->get();
        if (count($exits) == 0) {
            $data = array();
            $data = $request->all();
            $customer = Customer::create($data);
            if ($customer) {
                return Redirect()->back()->with('success', '');
            } else {
                return Redirect()->back()->with('error', '');
            }
        } else {
            return Redirect()->back()->with('exits', '');
        }
    }

    public function show($id)
    {
        //
    }

    public function edit($id)
    {
        $customer = Customer::find($id);
        if ($customer) {
            return view('admin.customers.edit')->with(['customer' => $customer]);
        } else {
            return redirect()->back()->with('notFound', '');
        }
    }

    public function update(Request $request, $id)
    {

        $request->validate(
            [
                'name' =>  'bail|required|regex:/^[^!@#\$%\^\&*\)\(+=._-]{2,}$/|max: 30|min:4',
                'phone' => 'bail|required|regex:/^([0-9\s\-\+]*)$/|min:6|max:15',
                'email' => 'bail|required|unique:customers,email,' . $request->route('customer') . '|email',
                'address' => 'required'
            ],
            [
                'name.required' => 'Không được để trống trường này.',
                'name.regex' => 'Tên chỉ chấp nhận các kí tự là chữ và khoảng trắng',
                'name.max' => 'Độ dài tên không được vươt quá 30 kí tự',
                'name.min' => 'Độ dài tối thiếu không được ít hơn 4 ký tự',
                'email.required' => 'Không được để trống trường này',
                'email.email' => 'Bạn phải nhập đúng định dạng e-mail',
                'phone.required' => 'Không được để trống trường này',
                'phone.regex' => 'Định dạng không chính xác',
                'phone.max' => 'Số điện thoại không được vượt quá 15 kí tự',
                'phone.min' => "Số điện thoại không được ít hơn 10 kí tự",
                'address.required' => 'Không được để trống trường',
            ]
        );

        $data = array();
        $data = $request->all();
        $customer = Customer::find($id);
        if ($customer) {
            if ($customer->update($data)) {
                return Redirect()->back()->with('success', '');
            } else {
                return Redirect()->back()->with('error', '');
            }
        } else {
            return Redirect()->back()->with('notFound', '');
        }
    }

    public function destroy($id)
    {
        $debt = Debt::where('customer_id', $id)->get();
        $pay = DebtPay::where('customer_id', $id)->get();
        if (count($debt) > 0) {
            return Redirect()->back()->with('exist', '');
        }
        if (count($pay) > 0) {
            return Redirect()->back()->with('exist', '');
        } else {
            $customer = Customer::find($id);
            if ($customer) {
                if ($customer->delete()) {
                    return Redirect()->back()->with('success', '');
                } else {
                    return Redirect()->back()->with('error', '');
                }
            } else {
                return Redirect()->back()->with('notFound', '');
            }
        }
    }

    public function export($ids){
        try {
            return Excel::download(new ExportCustomer($ids), 'customers.xlsx');
            \Session::flash('success', 'Download successfully.');
        }catch (\Exception $exception){
            \Session::flash('error', $exception->getMessage());
        }
    }
}
