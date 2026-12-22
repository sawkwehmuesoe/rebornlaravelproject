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

        return response()->json(["message"=>"OTP generated successfully","otp"=>$getotp]);

    }

    public function verify(Request $request){
        $userid = $request->input("otpuser_id");
        $otp = $request->input("otpcode");

        $isvalidotp = $this->otpservice->verfiyotp($userid,$otp);

        if($isvalidotp){
            return response()->json(["message"=>"Valid OTP"]);
        }else{
            return response()->json(["message"=>"Invalid OTP"],400);
        }
    }
}
