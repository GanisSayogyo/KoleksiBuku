<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Laravel\Socialite\Facades\Socialite;
use App\Models\User;
use Illuminate\Support\Str;

class GoogleController extends Controller
{
    public function redirect()
    {
        return Socialite::driver('google')->redirect();
    }

    public function callback()
    {
        // $googleUser = Socialite::driver('google')->user();

        $googleUser = Socialite::driver('google')->stateless()->user();

        $user = User::firstOrCreate(
            ['id_google' => $googleUser->id],
            [
                'name' => $googleUser->name,
                'email' => $googleUser->email,
                'password' => bcrypt(Str::random(16)) // dummy
            ]
        );

        // ⛔ JANGAN LOGIN DULU
        session(['otp_user_id' => $user->id]);
        
        return redirect('/otp');
    }
}
