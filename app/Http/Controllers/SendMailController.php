<?php

namespace App\Http\Controllers;

use App\Mail\SendMail;
use App\Models\Customers;
// use Illuminate\Support\Facades\Mail;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Session;
use Illuminate\Support\Facades\Mail;
use Illuminate\Support\Facades\Redirect;
use App\Models\Mails;

class SendMailController extends Controller
{
    //
    public function send_mail(Request $request)
    {
        if ($request->recipients == 0) {
            $customers = Customers::all();
        }
        // với đối tượng khách hàng là "Tất cả"

        if ($request->recipients == 1) {
            $customers = Customers::where('potential', 0)->get();
        }
        // với đối tượng khách hàng là trong nước

        if ($request->recipients == 2) {
            $customers = Customers::where('potential', 1)->get();
        }
        // đối tượng khách hàng là quốc tế
        $customers = Customers::all();

        try {
            foreach ($customers as $customer) {
                $data['mails'] = $customer->email;
                $data['name'] = $customer->name;
                $data['content'] = $request->content;
                $data['title'] = $request->title;
                $mail = Mails::create($data);
                Mail::send('pages.mails.send', $data, function ($message) use ($customer) {
                    $message->from('hoangbachdeveloper@gmail.com', 'Fgct Mail')
                        ->to($customer->email)
                        ->subject('Fgct Mail');
                });
            }
            return Redirect()->back()->with('success', 'Email sent successfully');
        } catch (\Exception $e) {
            throw $e;
            return Redirect()->back()->with('fail', 'Email sent fail');
        }
    }
}
