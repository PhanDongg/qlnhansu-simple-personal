<?php

namespace App\Http\Controllers;

use App\Http\Requests\CustomersRequest;
use App\Models\Customers;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Redirect;

class CustomerController extends Controller
{
    /**
     * Display a listing of the resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function index(Request $request)
    {
        //

        if ($request->input()) {
            $search_key = $request->search_key;
            $search_for = $request->search_for;
            $potential = $request->potential;
            $file = $request->file;
            if ($search_for == "name") {
                $customers = Customers::where('name', 'like', '%' . $search_key . '%')
                    ->where('potential', $potential)
                    ->where('file', $file)
                    ->take(20)
                    ->get();
                return view('pages.customers.list')->with(['customers' => $customers]);
            }
            if ($search_for == "phone") {
                // dd($search_key);
                $customers = Customers::where('phone', 'like', '%' . $search_key . '%')
                    ->where('potential', $potential)
                    ->where('file', $file)
                    ->take(20)
                    ->get();
                return view('pages.customers.list')->with(['customers' => $customers]);
            }
        } else {
            $customers = Customers::orderBy('id', 'desc')->paginate(20);;
            return view('pages.customers.list')->with(['customers' => $customers]);
        }
    }

    /**
     * Show the form for creating a new resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function create()
    {
        //
        return view('pages.customers.add');
    }

    /**
     * Store a newly created resource in storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @return \Illuminate\Http\Response
     */
    public function store(CustomersRequest $request)
    {
        //
        $request->validated();
        // @dd($request);
        $data = array();
        $data = $request->all();
        $customer = new Customers();
        $customer->fill($data);
        $customer->save();
        return Redirect()->back();
    }

    /**
     * Display the specified resource.
     *
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function show($id)
    {
        //
    }

    /**
     * Show the form for editing the specified resource.
     *
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function edit($id)
    {
        //
        $customer = Customers::find($id);
        return view('pages.customers.edit')->with(['customer' => $customer]);
    }

    /**
     * Update the specified resource in storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function update(Request $request, $id)
    {
        //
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
        $customer = Customers::findOrFail($id);
        $customer->fill($data);
        $customer->save();
        return Redirect()->back();
    }

    /**
     * Remove the specified resource from storage.
     *
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function destroy($id)
    {
        //
        $customer = Customers::find($id);
        $customer->delete();
        return Redirect()->back();
    }
}
