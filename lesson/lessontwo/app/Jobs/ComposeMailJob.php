<?php

namespace App\Jobs;

use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Foundation\Queue\Queueable;
use Illuminate\Support\Facades\Mail;
use App\Mail\ComposeMail;

class ComposeMailJob implements ShouldQueue
{
    use Queueable;


    protected $to;
    protected $subject;
    protected $content;

    public $datas;

    /**
     * Create a new job instance.
     */

    // Method 1 
    // public function __construct($to,$subject,$content)
    // {
    //     $this->to = $to;
    //     $this->subject = $subject;
    //     $this->content = $content;
    // }

    /**
     * Execute the job.
     */
    // public function handle(): void
    // {
    //     // Mail::to($this->to)->send(new ComposeMail($this->subject,$this->content));
    //     // Mail::to($to)->cc("admin@dlt.com")->send(new ComposeMail($subject,$content));
    //     // Mail::to($to)->cc("admin@dlt.com")->bcc("info@dlt.com")->send(new ComposeMail($subject,$content));
    // }


    // Method 2 

    public function __construct($datas)
    {
        $this->datas = $datas;
    }

    /**
     * Execute the job.
     */
    public function handle(): void
    {
        Mail::to($this->datas["to"])->send(new ComposeMail($this->datas));
        // Mail::to($datas["to"])->cc("admin@dlt.com")->send(new ComposeMail($$this->$datas));
        // Mail::to($datas["to"])->cc("admin@dlt.com")->bcc("info@dlt.com")->send(new ComposeMail($$this->$datas));
    }
}


//  php artisan make:job ComposeMailJob