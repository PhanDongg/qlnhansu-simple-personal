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
    public function searchAjax(Request $request)
    {
        return parent::searchTitleAjax($request);
    }

    public function dropAjax(Request $request)
    {
        $success = [];
        $error = [];
        foreach ($request->itemsCheck as $item) {
            try {
                $email = Email::find($item);
                $email->delete();
                array_push($success, $email);
            } catch (\Exception $e) {
                array_push($error, $email);
            }
        }
        return Response([
            'success' => $success,
            'error' => $error
        ]);
    }

    public function getCustomerIds(Request $request)
    {
        return parent::searchGroupCustomers($request);
    }

    public function getCustomerName(Request $request)
    {
        return parent::searchNameAjax($request);
    }

    public function index(Request $request)
    {
        //
        $email_title = $request->search_title;
        $email_recipients = $request->search_recipients;
        $emails = Email::whereFullLike('title', $email_title)
                ->filterWhere('recipients', '=', $email_recipients)
                ->orderBy('id', 'desc')
        ->paginate(env('LIMIT_RECORD_PAGE', 10));
        return view('admin.mails.list')->with(['mails' => $emails]);
    }

    public function create() {
        $user = Auth::user();
        if (!$user->isAdmin() && !$user->isAccountant()) {
            return view('errors.403');

        }
        $customers = Customer::take(10)->select('name', 'id')->get();
        return view('admin.mails.add')->with(['customers' => $customers]);
    }

    public function store(Request $request) {
        $data = array();
        $data = $request->all();
        $data['content'] = isset($data['editordata']) ? $data['editordata'] : '';
        unset($data['editordata']);
        $mail = Email::create($data);
        if ($mail) {
            return Redirect()->back()->with('success', 'Tạo mới thành công');
        } else {
            return Redirect()->back()->with('error', 'Tạo mới thất bại');
        }
    }

    public function show($id) {
        //
    }

    public function edit($id) {
        $mail = Email::find($id);
        if ($mail->customer_ids != "null" && $mail->customer_ids != null) {

            $customer_selected = Customer::whereIn('id', json_decode($mail->customer_ids, true))->get();

            $customers = Customer::wherenotIn('id', json_decode($mail->customer_ids, true))->orwherenotIn('id', json_decode($mail->customer_ids, true))->take(10)->get();
        } else {
            $customer_selected = null;
            $customers = Customer::take(10)->get();
        }
        return view('admin.mails.edit')->with(['mail' => $mail, 'customers' => $customers, 'customer_selected' =>  $customer_selected]);
    }

    public function update(Request $request, $id) {
        $data = array();
        $data = $request->all();
        $data['content'] = isset($data['editordata']) ? $data['editordata'] : '';
        $data['customer_ids'] = json_encode($request->customer_ids);
        unset($data['editordata']);
        // dd($request->recipients);
        $mail = Email::find($id)->update($data);
        if ($mail) {
            return Redirect()->back()->with('success', 'Cập nhật thành công');
        } else {
            return Redirect()->back()->with('fail', 'Cập nhật thất bại');
        }
    }

    public function destroy($id) {
        //
        $mail = Email::find($id)->delete();
        if ($mail) {
            return Redirect()->back()->with('drop_success', 'Xóa thành công');
        } else {
            return Redirect()->back()->with('error', 'Xóa không thành công');
        }
    }

}
