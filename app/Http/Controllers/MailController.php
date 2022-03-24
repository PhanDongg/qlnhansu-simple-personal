<?php

namespace App\Http\Controllers;

use App\Models\Customers;
use App\Models\Mails;
use Illuminate\Http\Request;

class MailController extends Controller
{

    public function search(Request $request)
    {
        $search_title = $request->search_title;
        $search_id = $request->search_id;
        if ($search_title == null) {
            // dd($search_id);
            $mails = Mails::where('customer_id', $search_id)
                ->take(20)
                ->get();
            if (count($mails) == 0) {
                return Redirect()->back()->with('fail', 'Không tìm thấy kết quả phù hợp');
            } else {
                $customers = Customers::all();
                return view('pages.mails.list')->with(['mails' => $mails, 'customers' => $customers]);
            }
        } else if ($search_title != null) {
            $mails = Mails::where('customer_id', $search_id)
                ->where('title', 'like', '%' . $search_title . '%')
                ->take(20)
                ->get();
            if (count($mails) == 0) {
                return Redirect()->back()->with('fail', 'Không tìm thấy kết quả phù hợp');
            } else {
                $customers = Customers::all();
                return view('pages.mails.list')->with(['mails' => $mails, 'customers' => $customers]);
            }
        }
    }

    public function index()
    {
        //
        $customers = Customers::all();
        $mails = Mails::orderBy('id', 'desc')->paginate(20);
        // dd($mail[0]->title);
        return view('pages.mails.list')->with(['mails' => $mails, 'customers' => $customers]);
    }

    public function create()
    {
        //
        return view('pages.mails.edit');
    }

    public function store(Request $request)
    {
        //
        $data = array();
        $data = $request->all();
        $mail = Mails::create($data);
        if ($mail) {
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
        $mail = Mails::find($id);
        $customers = Customers::all();
        return view('pages.mails.edit')->with(['mail' => $mail, 'customers' => $customers]);
    }

    public function update(Request $request, $id)
    {
        //
        $data = array();
        $data = $request->all();
        $mail = Mails::find($id)->update($data);
        if ($mail) {

            return Redirect()->back()->with('success', 'Cập nhật thành công');
        } else {
            return Redirect()->back()->with('fail', 'Cập nhật thất bại');
        }
    }


    public function destroy($id)
    {
        //
        $mail = Mails::find($id)->delete();
        if ($mail) {
            return Redirect()->back()->with('success', 'Xóa thành công');
        } else {
            return Redirect()->back()->with('fail', 'Xóa không thành công');
        }
    }
}
