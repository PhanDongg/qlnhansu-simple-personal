<?php

namespace App\Jobs;

use App\Mail\MailNotify;
use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldBeUnique;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Foundation\Bus\Dispatchable;
use Illuminate\Queue\InteractsWithQueue;
use Illuminate\Queue\SerializesModels;
use Illuminate\Support\Facades\Mail;

class SendEmail implements ShouldQueue
{
    use Dispatchable, InteractsWithQueue, Queueable, SerializesModels;

    protected $data;
    protected $users;
    protected $subject;

    /**
     * Create a new job instance.
     *
     * @return void
     */
    public function __construct($data, $users,$subject)
    {
        $this->data = $data;
        $this->users = $users;
        $this->subject = $subject;
    }

    /**
     * Execute the job.
     *
     * @return void
     */
    public function handle()
    {
        $customer = $this->users;
        Mail::send('admin.mails.send', $this->data, function ($message) use ($customer) {
            $message->from(env('ADMIN_SENDER_EMAIL', 'hrm.fgctechlution@gmail.com'), env('ADMIN_SENDER_NAME', 'Admin'))
                ->to($customer->email)
                ->subject($this->subject);
        });
//        foreach ($this->users as $user) {
//            Mail::to($user->email)->send(new MailNotify($this->data));
//        }
    }
}
