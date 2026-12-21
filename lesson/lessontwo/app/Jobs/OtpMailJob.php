<?php

namespace App\Jobs;

use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Foundation\Queue\Queueable;

use Illuminate\Support\Facades\Mail;
use App\Mail\OtpMail;

class OtpMailJob implements ShouldQueue
{
    use Queueable;

    protected $datas;

    public function __construct($datas)
    {
        $this->datas = $datas;
    }

    public function handle(): void
    {
        Mail::to($this->datas["to"])->send(new OtpMail($this->datas));
    }
}


//  php artisan make:job OtpMailJob
