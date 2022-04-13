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

class SendMailController extends Controller
{
    //
    public function sendAndSave(Request $request)
    {
        // dd(env('EMAIL_SENDER', 'fgct.test@gmail.com'));
        if ($request->recipients == 1 || $request->recipients == 0) {
            $customers = Customer::where('potential', $request->recipients)->get();
        } else if ($request->recipients == 2) {
            $customers = Customer::all();
        }
        // dd($customers);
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
                        $message->from(env('EMAIL_SENDER', 'fgct.test@gmail.com'), env('EMAIL_NAME_TITLE', 'Fgct mail test'))
                        ->to($customer->email)
                            ->subject($request->title);
                    });
                }
            }
            return Redirect()->back()->with('success', 'Email sent successfully');

        } catch (\Exception $e) {
            throw $e;
            // return Redirect()->back()->with('error', 'Email sent fail');
        }
    }

    public function sendOldMail($id)
    {
        // dd($id);
        $email = Email::find($id);
        if ($email->recipients == 2) {
            $customers = Customer::all();
        }
        // với đối tượng khách hàng là "Tất cả"

        if ($email->recipients == 0) {
            $customers = Customer::where('potential', 0)->get();
        }
        // với đối tượng khách hàng là trong nước

        if ($email->recipients == 1) {
            $customers = Customer::where('potential', 1)->get();
        }
        // đối tượng khách hàng là quốc tê

        try {
            $data['content'] = $email->content;
            $data['title'] = $email->title;

            foreach ($customers as $customer) {
                $data['mails'] = $customer->email;
                $data['name'] = $customer->name;
                Mail::send('admin.mails.send', $data, function ($message) use ($customer) {
                    $message->from('hoangbachdeveloper@gmail.com', 'Fgct Mail')
                        ->to($customer->email)
                        ->subject('Fgct Mail');
                });
            }
            return Redirect()->back()->with('sent', 'Gửi mail thành công');
        } catch (\Exception $e) {
            throw $e;
            // return Redirect()->back()->with('error', 'Email sent fail');
        }

    }
}
