<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Mail;
use Illuminate\Support\Facades\Validator;
use Illuminate\Support\Facades\URL;
use Illuminate\Support\Facades\Session;
use App\Models\User;
use Illuminate\Support\Str;
use App\Http\Controllers\Controller;
use Illuminate\Support\Facades\Auth;

class OtpController extends Controller
{
    public function index()
    {
        $user = User::find(session('otp_user_id'));

        $otp = strtoupper(Str::random(6));

        $user->update([
            'otp' => $otp
        ]);

        Mail::raw("Kode OTP anda: $otp", function ($msg) use ($user) {
            $msg->to($user->email)
                ->subject('Kode OTP Login');
        });

        return view('auth.otp');
    }

    public function verify(Request $request)
    {
        $request->validate([
            'otp' => 'required|size:6'
        ]);

        $user = User::find(session('otp_user_id'));

        if ($user && $user->otp === $request->otp) {
            $user->update(['otp' => null]);

            
            Auth::loginUsingId($user->id);
            session()->forget('otp_user_id');
            // dd(Auth::check(), Auth::user());
            return redirect('/home');
        }

        return back()->withErrors(['otp' => 'OTP salah']);
    }
}
