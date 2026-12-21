<?php

namespace App\Http\Controllers;

use App\Mail\ComposeMail;
use App\Jobs\ComposeMailJob;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Mail;

class ComposeMailController extends Controller
{
    public function mail(Request $request){

        // => Method 1 (Send Without Job)
        // $to = $request["cmpemail"];
        // $subject = $request["cmpsubject"];
        // $content = $request["cmpcontent"];


        // (Send Without job)
        // Mail::to($to)->send(new ComposeMail($subject,$content));
        // Mail::to($to)->cc("admin@dlt.com")->send(new ComposeMail($subject,$content));
        // Mail::to($to)->cc("admin@dlt.com")->bcc("info@dlt.com")->send(new ComposeMail($subject,$content));

        // (Send With Job)
        // dispatch(new ComposeMailJob($to,$subject,$content));
        // return redirect()->back();


        // => Method 2 (Send Without Job)

        // (i)
        // $datas["to"] = $request["cmpemail"];
        // $datas["subject"] = $request["cmpsubject"];
        // $datas["content"] = $request["cmpcontent"];

        // (ii)
        $datas = [
            "to"=>$request["cmpemail"],
            "subject"=>$request["cmpsubject"],
            "content"=>$request["cmpcontent"]
        ];
    

        // // (Send Without job)
        // Mail::to($datas['to'])->send(new ComposeMail($datas));
        // Mail::to($datas['to'])->cc("admin@dlt.com")->send(new ComposeMail($datas));
        // Mail::to($datas['to'])->cc("admin@dlt.com")->bcc("info@dlt.com")->send(new ComposeMail($datas));

        // // (Send With Job)
        dispatch(new ComposeMailJob($datas));
        return redirect()->back();
    }
}
