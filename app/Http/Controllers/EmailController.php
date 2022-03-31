<?php

namespace App\Http\Controllers;

use App\Models\Customer;
use App\Models\Email;
// use App\Models\User\Auth;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Redirect;

class EmailController extends Controller
{

    public function search(Request $request)
    {
        $search_title = $request->search_title;
        $search_id = $request->search_id;
        if ($search_title == null && $search_id == 2) {
            $mails = Email::orderBy('id', 'desc')->paginate(20);
            return Redirect()->back();
        } else if ($search_title == null && $search_id != 2) {

            $mails = Email::where('recipients', $search_id)
                ->paginate(20);
            if (count($mails) == 0) {
                return Redirect()->back()->with('fail', 'Không tìm thấy kết quả phù hợp');
            } else {
                $customers = Customer::all();
                return view('admin.mails.list')->with(['mails' => $mails, 'customers' => $customers]);
            }
        } else if ($search_title != null && $search_id == 2) {
            $mails = Email::where('title', 'like', '%' . $search_title . '%')
                ->paginate(20);
            if (count($mails) == 0) {
                return Redirect()->back()->with('fail', 'Không tìm thấy kết quả phù hợp');
            } else {
                $customers = Customer::all();
                return view('admin.mails.list')->with(['mails' => $mails, 'customers' => $customers]);
            }
        } else if ($search_title != null && $search_id != 2) {
            $mails = Email::where('recipients', $search_id)
                ->where('title', 'like', '%' . $search_title . '%')
                ->where('recipients', $search_id)
                ->paginate(20);
            if (count($mails) == 0) {
                return Redirect()->back()->with('fail', 'Không tìm thấy kết quả phù hợp');
            } else {
                $customers = Customer::all();
                return view('admin.mails.list')->with(['mails' => $mails, 'customers' => $customers]);
            }
        }
    }

    public function index(Request $request)
    {
        //
        $email_title = $request->search_title;
        $email_recipients = $request->search_recipients;
        $emails = Email::whereFullLike('title', $email_title)
            ->filterWhere('recipients', '=', $email_recipients)
            ->orderBy('id', 'desc')
            ->paginate(10);
        $customers = Customer::all();
        // dd($mail[0]->title);
        return view('admin.mails.list')->with(['mails' => $emails, 'customers' => $customers]);
    }

    public function create()
    {
        $user = Auth::user();
        if (!$user->isAdmin() && !$user->isAccountant()) {
            return view('errors.403');
        }
        return view('admin.mails.add');
    }

    public function store(Request $request)
    {
        $data = array();
        $data = $request->all();
        $mail = Email::create($data);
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
        $mail = Email::find($id);
        $customers = Customer::all();
        return view('admin.mails.edit')->with(['mail' => $mail, 'customers' => $customers]);
    }

    public function update(Request $request, $id)
    {
        $data = array();
        $data = $request->all();
        $mail = Email::find($id)->update($data);
        if ($mail) {
            return Redirect()->back()->with('success', 'Cập nhật thành công');
        } else {
            return Redirect()->back()->with('fail', 'Cập nhật thất bại');
        }
    }


    public function destroy($id)
    {
        //
        $mail = Email::find($id)->delete();
        if ($mail) {
            return Redirect()->back()->with('success', 'Xóa thành công');
        } else {
            return Redirect()->back()->with('fail', 'Xóa không thành công');
        }
    }
}
