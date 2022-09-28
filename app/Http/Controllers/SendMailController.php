<?php

namespace App\Http\Controllers;

use App\Jobs\SendEmail;
use App\Mail\SendMail;
use App\Models\Customer;
use App\Models\Debt;
// use Illuminate\Mail;
use Illuminate\Http\Request;
use App\Models\Email;
use Illuminate\Support\Facades\Session;
// use Illuminate\Support\Facades\Mail;
use Illuminate\Support\Facades\Mail;
use Illuminate\Support\Facades\Redirect;
use App\Http\Controllers\DB;
use Illuminate\Support\Facades\DB as FacadesDB;

class SendMailController extends Controller {

    public function sendAndSave(Request $request)
    {


        if (count($request->customer_ids ?: [])) {
            $customers = Customer::whereIn('id', $request->customer_ids)->select('id', 'email')->get();
        } else if ($request->recipients == 1 || $request->recipients == 0) {
            $customers = Customer::where('file', $request->recipients)->get();
        } else if ($request->recipients == 2) {
            $customers = Customer::all();
        }
        try {
            $data['content'] = $request->content;
            $data['title'] = $request->title;
            $data['recipients'] = $request->recipients;
            $data['customer_ids'] = json_encode($request->customer_ids);
            $mail = Email::create($data);
            if ($mail) {
                foreach ($customers as $customer) {
                    $data['mails'] = $customer->email;
                    $data['name'] = $customer->name;
//                    Mail::send('admin.mails.send', $data, function ($message) use ($customer, $request) {
//                        $message->from(env('ADMIN_SENDER_EMAIL', 'test.fgc@gmail.com'), env('ADMIN_SENDER_NAME', 'Admin'))
//                                ->to($customer->email)
//                            ->subject($request->title);
//                    });
                    $this->dispatch(new SendEmail($data,$customer,$request->title));
                }
            }
            return Redirect()->back()->with('success', 'Email sent successfully');
        } catch (\Exception $e) {
            dd($e->getMessage());
            return Redirect()->back()->with('error', 'Email sent fail');
        }
    }

    public function sendOldMail($id) {
//         dd(1);

        $email = Email::find($id);
        if ($email->customer_ids != null && $email->customer_ids != "null") {
            $customer_ids = json_decode($email->customer_ids, true);
            $customers = Customer::whereIn('id', $customer_ids)->select('id', 'email')->get();
        } else if ($email->recipients == 1 || $email->recipients == 0) {
            $customers = Customer::where('file', $email->recipients)->get();
        } else if ($email->recipients == 2) {

            $customers = Customer::all();
        }

        try {
            $data['content'] = $email->content;
            $data['title'] = $email->title;
            foreach ($customers as $customer) {
                $data['mails'] = $customer->email;
                $data['name'] = $customer->name;
//                Mail::send('admin.mails.send', $data, function ($message) use ($customer) {
//                    $message->from(env('ADMIN_SENDER_EMAIL', 'test.fgc@gmail.com'), env('ADMIN_SENDER_NAME', 'Admin'))
//                            ->to($customer->email)
//                            ->subject('Fgct Mail');
//                });
                $this->dispatch(new SendEmail($data,$customer,'Fgct Mail'));
            }
            return Redirect()->back()->with('sent', 'Gửi mail thành công');
        } catch (\Exception $e) {
            // return Redirect()->back()->with('error', 'Email sent fail');
        }
    }

    public function sendDebtMail(Request $request)
    {
        $customer = Customer::find($request->id);
        if ($customer) {
            $customer_name = $customer->name;
            $customer_mail = $customer->email;
            $debts = Debt::where('customer_id', $request->id)->where('paid', 0)->get();
            $total_debt = $debts->sum('total_price');
            $total_paid = 0;
            foreach ($debts as $debt) {
                $total_paid +=  $debt->debtPaymentLogProduct->sum('money');
            }
            $data = [
                'mail' => $customer_mail,
                'name' => $customer_name,
                'debts' => $debts,
                'total_debt' => $total_debt,
                'total_paid' => $total_paid
            ];
            Mail::send('admin.mails.sendDebtMail', $data, function ($message) use ($data) {
                $message->from(env('ADMIN_SENDER_EMAIL', 'test.fgc@gmail.com'), env('ADMIN_SENDER_NAME', 'Admin'))
                ->to($data['mail'])
                ->subject(env('ADMIN_SUBJECT_DEBT', 'Công nợ FGC'));
            });
        } else {
            return Redirect()->back()->with('send_error', 'Email sent fail');
        }
    }

}
