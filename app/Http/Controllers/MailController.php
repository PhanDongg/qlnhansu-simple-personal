<?php

namespace App\Http\Controllers;

use App\Models\Customers;
use App\Models\Mails;
// use App\Models\User\Auth;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Redirect;

class MailController extends Controller
{

    public function search(Request $request)
    {
        $user = Auth::user();
        if (!$user->isAdmin() && !$user->isAccountant()) {
            return view('errors.403');
            // checking account
            // if account of admin then continue
            // else return error.403
        }

        $search_title = $request->search_title;
        $search_id = $request->search_id;
        if ($search_title == null && $search_id == 2) {
            $mails = Mails::orderBy('id', 'desc')->paginate(20);
            return Redirect()->back();
        } else if ($search_title == null && $search_id != 2) {

            $mails = Mails::where('recipients', $search_id)
                ->take(20)
                ->get();
            if (count($mails) == 0) {
                return Redirect()->back()->with('fail', 'Không tìm thấy kết quả phù hợp');
            } else {
                $customers = Customers::all();
                return view('admin.mails.list')->with(['mails' => $mails, 'customers' => $customers]);
            }
        } else if ($search_title != null && $search_id == 2) {
            $mails = Mails::where('title', 'like', '%' . $search_title . '%')
                ->take(20)
                ->get();
            if (count($mails) == 0) {
                return Redirect()->back()->with('fail', 'Không tìm thấy kết quả phù hợp');
            } else {
                $customers = Customers::all();
                return view('admin.mails.list')->with(['mails' => $mails, 'customers' => $customers]);
            }
        } else if ($search_title != null && $search_id != 2) {
            $mails = Mails::where('recipients', $search_id)
                ->where('title', 'like', '%' . $search_title . '%')
                ->where('recipients', $search_id)
                ->take(20)
                ->get();
            if (count($mails) == 0) {
                return Redirect()->back()->with('fail', 'Không tìm thấy kết quả phù hợp');
            } else {
                $customers = Customers::all();
                return view('admin.mails.list')->with(['mails' => $mails, 'customers' => $customers]);
            }
        }
    }

    public function index()
    {
        //
        $user = Auth::user();
        if (!$user->isAdmin() && !$user->isAccountant()) {
            return view('errors.403');
        }
        $customers = Customers::all();
        $mails = Mails::orderBy('id', 'desc')->paginate(20);
        // dd($mail[0]->title);
        return view('admin.mails.list')->with(['mails' => $mails, 'customers' => $customers]);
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
        $user = Auth::user();
        if (!$user->isAdmin() && !$user->isAccountant()) {
            return view('errors.403');
        }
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
        $user = Auth::user();
        if (!$user->isAdmin() && !$user->isAccountant()) {
            return view('errors.403');
        }
        $mail = Mails::find($id);
        $customers = Customers::all();
        return view('admin.mails.edit')->with(['mail' => $mail, 'customers' => $customers]);
    }

    public function update(Request $request, $id)
    {
        $user = Auth::user();
        if (!$user->isAdmin() && !$user->isAccountant()) {
            return view('errors.403');
        }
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
        $user = Auth::user();
        if (!$user->isAdmin() && !$user->isAccountant()) {
            return view('errors.403');
        }
        $mail = Mails::find($id)->delete();
        if ($mail) {
            return Redirect()->back()->with('success', 'Xóa thành công');
        } else {
            return Redirect()->back()->with('fail', 'Xóa không thành công');
        }
    }
}
