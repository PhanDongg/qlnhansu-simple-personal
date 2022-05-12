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
        $ids = [];
        foreach ($request->itemsCheck as $item) {
            try {
                $email = Email::find($item);
                if ($email) {
                    $email->delete();
                    array_push($success, $email);
                } else {
                    array_push($ids, $item);
                }
            } catch (\Exception $e) {
                array_push($error, $email);
            }
        }
        return Response([
            'success' => $success,
            'error' => $error,
            'ids' => $ids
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

    public function store(Request $request)
    {
        $data = $request->all();
        $data['content'] = isset($data['editordata']) ? $data['editordata'] : '';
        unset($data['editordata']);
        if ($request->customer_ids) {
            $data['customer_ids'] = json_encode($request->customer_ids);
        }


        // dd($request->customer_ids);
        $mail = Email::create($data);
        if ($mail) {
            return Redirect()->back()->with('success', 'Tạo mới thành công');
        } else {
            return Redirect()->back()->with('error', 'Tạo mới thất bại');
        }
    }

    public function show($id)
    {
    }

    public function edit($id) {
        $mail = Email::find($id);

        if ($mail) {
            $customer_ids = $mail->customer_ids;
            if ($customer_ids !== null) {
                $customer_selected = Customer::whereIn('id', json_decode($mail->customer_ids, true))->take(10)->get();

                $customers = Customer::whereNotIn('id', json_decode($mail->customer_ids, true))->take(10)->select('name', 'id');
                if ($mail->recipients != 2) {
                    $customers = $customers->where('file', $mail->recipients);
                }
                $customers = $customers->get();

            } else {
                if ($mail->recipients != 2) {
                    $customers = Customer::where('file', $mail->recipients)->select('name', 'id')->take(10)->get();
                } else {
                    $customers = Customer::take(10)->select('name', 'id')->get();
                }
                $customer_selected =  [];
            }
            return view('admin.mails.edit')->with(['mail' => $mail, 'customers' => $customers, 'customer_selected' =>  $customer_selected]);
        } else {
            return redirect()->back()->with('notFound', '');
        }
    }


    public function update(Request $request, $id) {
        $data = array();
        $data = $request->all();
        $data['content'] = isset($data['editordata']) ? $data['editordata'] : '';
        if ($request->customer_ids) {
            $data['customer_ids'] = json_encode($request->customer_ids);
        } else {
            $data['customer_ids'] = null;
        }
        unset($data['editordata']);
        $mail = Email::find($id);
        if ($mail) {
            if ($mail->update($data)) {
                return Redirect()->back()->with('success', 'Cập nhật thành công');
            } else {
                return Redirect()->back()->with('fail', 'Cập nhật thất bại');
            }
        } else {
            return redirect()->back()->with('notFound', '');
        }
    }

    public function destroy($id) {
        //
        $mail = Email::find($id);
        if ($mail) {
            if ($mail->delete()) {
                return Redirect()->back()->with('drop_success', 'Xóa thành công');
            } else {
                return Redirect()->back()->with('error', 'Xóa không thành công');
            }
        } else {
            return redirect()->back()->with('notFound', '');
        }
    }

}
