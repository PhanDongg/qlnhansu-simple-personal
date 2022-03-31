<?php

namespace App\Http\Controllers;

use App\Http\Requests\CustomersRequest;
use App\Models\Customer;
use App\Models\Debt;
use App\Models\DebtPay;
use App\Models\Email;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Redirect;

class CustomerController extends Controller
{

    public function search(Request $request)
    {
        $search_name = $request->search_name;
        $search_phone = $request->search_phone;
        $potential = $request->search_potential;
        $file = $request->search_file;

        if (
            $search_name != null && $search_phone != null
        ) {
            $customers = Customer::where('name', 'like', '%' . $search_name . '%')
                ->where('phone', 'like', '%' . $search_phone . '%')
                ->where('potential', $potential)
                ->where('file', $file)
            ->paginate(10);
            if (count($customers) == 0) {
                // dd('ok');
                return Redirect()->back()->with('fail', 'Không tìm thấy kết quả phù hợp');
            } else {
                return view('admin.customers.list')->with(['customers' => $customers]);
            }
        }
        if (
            $search_name == null && $search_phone == null
        ) {
            // return view('pages.customers.list')->with(['customers' => $customers, 'fail' => 'Không tìm thấy kết quả phù hợp']);
            return Redirect()->back()->with('fail', 'Không tìm thấy kết quả phù hợp');
        }
        if (
            $search_name != null && $search_phone == null
        ) {
            // dd($search_name);
            $customers = Customer::where('name', 'like', '%' . $search_name . '%')
                ->where('potential', $potential)
                ->where('file', $file)
                ->paginate(10);
            if (count($customers) == 0) {
                return Redirect()->back()->with('fail', 'Không tìm thấy kết quả phù hợp');
            } else {
                return view('admin.customers.list')->with(['customers' => $customers]);
            }
            // return Redirect()->back()->with('fail', 'Không tìm thấy kết quả phù hợp');
        }
        if (
            $search_name == null && $search_phone != null
        ) {
            // dd($search_phone);
            $customers = Customer::where('phone', 'like', '%' . $search_phone . '%')
                ->where('potential', $potential)
                ->where('file', $file)
                ->paginate(10);
            if (count($customers) == 0) {
                return Redirect()->back()->with('fail', 'Không tìm thấy kết quả phù hợp');
            } else {
                return view('admin.customers.list')->with(['customers ' => $customers]);
            }
        }

    }

    public function index(Request $request)
    {
        // dd($request->all());

        $customer_name = $request->search_name;
        $customer_phone = $request->search_phone;
        $customer_potential = $request->search_potential;
        $customer_file = $request->search_file;
        $customers = Customer::whereFullLike('name', $customer_name)
            ->whereFullLike('phone', $customer_phone)
            ->filterWhere('potential', '=', $customer_potential)
            ->filterWhere('file', '=', $customer_file)
            ->orderBy('id', 'desc')
            ->paginate(10);
        // dd($customers);
        return view('admin.customers.list')->with(['customers' => $customers]);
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
        $data = array();
        $data = $request->all();
        $customer = Customer::create($data);
        if ($customer) {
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
        $customer = Customer::find($id);
        return view('admin.customers.edit')->with(['customer' => $customer]);
    }

    public function update(Request $request, $id)
    {

        $request->validate(
            [
                'name' =>  'bail|required|regex:/^([a-zA-Z0-9_ ]*)$/|max: 30|min:10',
                'phone' => 'bail|required|regex:/^([0-9\s\-\+]*)$/|min:6|max:15',
                'email' => 'bail|required|email',
                'address' => 'required'
            ],
            [
                'name.required' => 'Không được để trống trường này.',
                'name.regex' => 'Tên chỉ chấp nhận các kí tự là chữ và khoảng trắng',
                'name.max' => 'Độ dài tên không được vươt quá 30 kí tự',
                'name.min' => 'Độ dài tối thiếu không được ít hơn 10 ký tự',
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
        $customer = Customer::find($id)->update($data);
        if ($customer) {

            return Redirect()->back()->with('success', 'Cập nhật thành công');
        } else {
            return Redirect()->back()->with('fail', 'Cập nhật thất bại');
        }
    }

    public function destroy($id)
    {
        //
        // dd($id);
        $debt = Debt::where('customer_id', $id)->get();
        $pay = DebtPay::where('customer_id', $id)->get();
        // $mail = Email::where('customer_id', $id)->get();

        if (count($debt) > 0) {
            return Redirect()->back()->with('fail', 'Bản ghi này đang được sử dụng');
        } else if (count($pay) > 0) {
            return Redirect()->back()->with('fail', 'Bản ghi này đang được sử dụng');
        } else {
            $customer = Customer::find($id);
            $customer->delete();
            return Redirect()->back()->with('success', 'Xóa thành công bản ghi');
        }
    }
}
