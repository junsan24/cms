<?php

namespace App\Http\Controllers;

use App\Mail\VerificationCodeMail;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Mail;

class AdminController extends Controller
{
    public function logout(Request $request) {

        Auth::guard('web')->logout();

        $request->session()->invalidate();

        $request->session()->regenerateToken();

        return redirect('/login');
    }

    public function emailVerification(Request $request) {
        $creds = $request->only('email', 'password');

        if(Auth::attempt($creds)) {
            $user = Auth::user();

            $request->session()->regenerate();

            $code = rand(100000, 999999);

            Mail::to($user->email)->send(new VerificationCodeMail($code));

            session([
                'veriification_code' => $code,
                'user_id' => $user->id
            ]);

            Auth::logout();

            return redirect()->route('verify')->with('status', 'Verification code has sent to your email.');
        }

        return back()->withErrors([
            'email' => 'Invalid credentials.',
        ])->onlyInput('email');
    }

    public function loginVerify() {
        return view('auth.verify');
    }

    public function verify(Request $request) {

        $request->validate(['code' => 'required|numeric']);

        if($request->code == session('veriification_code')) {

            Auth::loginUsingId(session('user_id'));

            session()->forget(['veriification_code', 'user_id']);

            return redirect()->route('dashboard');
        }

        return redirect()->route('verify')->withErrors([
            'code' => 'Incorrect code.'
        ]);
    }
}
