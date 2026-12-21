<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use App\Services\OtpService;

class OtpsController extends Controller
{

    protected $otpservice;

    public function __construct(OtpService $otpservice){
        $this->otpservice = $otpservice;
    }

    public function generate(){

        $userid = Auth::id();
        $getotp = $this->otpservice->generateotp($userid);

        return true;

    }

    public function verify(Request $request){
        $userid = $request->input("otpuser_id");
        $otp = $request->input("otpcode");

        $this->otpservice->verfiyotp($userid,$otp);

        if($isvalidotp){
            return true;
        }else{
            return false;
        }
    }
}
