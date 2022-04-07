<?php

namespace App\Http\Controllers;

use App\Mail\SendMail;
use App\Models\Customer;
// use Illuminate\Mail;
use Illuminate\Http\Request;
use App\Models\Email;
use Illuminate\Support\Facades\Session;
// use Illuminate\Support\Facades\Mail;
use Illuminate\Support\Facades\Mail;
use Illuminate\Support\Facades\Redirect;

class SendMailController extends Controller {

    //
    public function sendAndSave(Request $request)
    {
        // dd(env('EMAIL_SENDER', 'fgct.test@gmail.com'));
        if ($request->recipients == 1 || $request->recipients == 0) {
            $customers = Customer::where('potential', $request->recipients)->get();
        } else if ($request->recipients == 2) {
            $customers = Customer::all();
        }
        try {
            $data['content'] = $request->content;
            $data['title'] = $request->title;
            $data['recipients'] = $request->recipients;
            $mail = Email::create($data);
            if ($mail) {
                foreach ($customers as $customer) {
                    $data['mails'] = $customer->email;
                    $data['name'] = $customer->name;
                    Mail::send('admin.mails.send', $data, function ($message) use ($customer, $request) {
                        $message->from(env('ADMIN_SENDER_EMAIL','test.fgc@gmail.com'), env('ADMIN_SENDER_NAME','Admin'))
                                ->to($customer->email)
                                ->subject($request->title);
                    });
                }
            }
                return Redirect()->back()->with('success', 'Email sent successfully');
            }
        } catch (\Exception $e) {
            // return Redirect()->back()->with('error', 'Email sent fail');
        }
    }

    public function sendOldMail($id) {
        $email = Email::find($id);
        // đối tượng khách hàng là quốc tê
        if ($email->recipients == 1 || $email->recipients == 0) {
            //Quốc tế hoặc trong nước
            $customers = Customer::where('potential', $email->recipients)->get();
        } else {
            //Tất cả
            $customers = Customer::all();
        }

        try {
            $data['content'] = $email->content;
            $data['title'] = $email->title;

            foreach ($customers as $customer) {
                $data['mails'] = $customer->email;
                $data['name'] = $customer->name;
                Mail::send('admin.mails.send', $data, function ($message) use ($customer) {
                    $message->from(env('ADMIN_SENDER_EMAIL','test.fgc@gmail.com'), env('ADMIN_SENDER_NAME','Admin'))
                            ->to($customer->email)
                            ->subject('Fgct Mail');
                });
            }
            return Redirect()->back()->with('sent', 'Gửi mail thành công');
        } catch (\Exception $e) {
            return Redirect()->back()->with('error', 'Email sent fail');
        }
    }

}
