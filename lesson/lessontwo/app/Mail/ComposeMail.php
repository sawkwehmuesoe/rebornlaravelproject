<?php

namespace App\Mail;

use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Mail\Mailable;
use Illuminate\Mail\Mailables\Attachment;
use Illuminate\Mail\Mailables\Content;
use Illuminate\Mail\Mailables\Envelope;
use Illuminate\Queue\SerializesModels;

class ComposeMail extends Mailable
{
    use Queueable, SerializesModels;

    public $subject,$content;


    public $datas;


    // Method 1 

    // public function __construct($subject,$content)
    // {
    //     $this->subject = $subject;
    //     $this->content = $content;
    // }

    // public function envelope(): Envelope
    // {
    //     return new Envelope(
    //         subject: $this->subject,
    //     );
    // }

    // public function content(): Content
    // {
    //     return new Content(
    //         view: 'emails.composemail',
    //     );
    // }

 
    // public function attachments(): array
    // {
    //     return [];
    // }



    // Method 2 

    public function __construct($datas)
    {
        $this->datas = $datas;
    }

    public function envelope(): Envelope
    {
        return new Envelope(
            subject: $this->datas["subject"],
        );
    }

    public function content(): Content
    {
        return new Content(
            view: 'emails.composemail',
        );
    }

    public function attachments(): array
    {
        return [];
    }
}

// php artisan make:mail ComposeMail