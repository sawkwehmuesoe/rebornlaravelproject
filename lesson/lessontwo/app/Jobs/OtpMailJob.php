<?php

namespace App\Jobs;

use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Foundation\Queue\Queueable;

use Illuminate\Support\Facades\Mail;
use App\Mail\OtpMail;

class OtpMailJob implements ShouldQueue
{
    use Queueable;
 
    protected $to;
    protected $otp;

    public function __construct($to,$otp)
    {
        $this->to = $to;
        $this->otp = $otp;
    }

    public function handle(): void
    {
        Mail::to($this->to)->send(new OtpMail($this->otp));
    }
}


//  php artisan make:job OtpMailJob
