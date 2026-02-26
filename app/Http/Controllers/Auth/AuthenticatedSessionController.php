<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use App\Http\Requests\Auth\LoginRequest;
use App\Mail\SendOtpMail;
use App\Models\User;
use App\Providers\RouteServiceProvider;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Mail;

class AuthenticatedSessionController extends Controller
{
    /**
     * Display the login view.
     *
     * @return \Illuminate\View\View
     */
    public function create()
    {
        return view('auth.login');
    }

    /**
     * Handle an incoming authentication request.
     *
     * @param  \App\Http\Requests\Auth\LoginRequest  $request
     * @return \Illuminate\Http\RedirectResponse
     */
    public function store(LoginRequest $request)
    {
        $user = User::where('email', $request->email)->first();
        $credentials = $request->only('email', 'password');
 
        if (Auth::attempt($credentials)) {
            $user = Auth::user();
            $otp_verification_status = config('constant.MAIL_SETTING.EMAIL_OTP_VERIFICATION');
 
            if ($user && $otp_verification_status == 'enable') {
                $otp = rand(100000, 999999);
                $user->otp = $otp;
                $user->save();
 
                Mail::to($user->email)->send(new SendOtpMail($otp));
 
                Auth::logout();
 
                return redirect()->route('auth.otp-form')->with('email', $user->email);
            }
 
 
            return redirect()->route('home');
        }
        $request->authenticate();

        $user = auth()->user();
        if ($user->status !== 'active') {
            Auth::logout();
            return redirect()->route('login')->withErrors([
                'email' => 'Your account is not active. Please contact support.',
            ]);
        }
        $request->session()->regenerate();
        $auth_user = auth()->user();
        $auth_user->last_actived_at = now();
        $auth_user->save();
        return redirect(RouteServiceProvider::HOME);
    }

    /**
     * Destroy an authenticated session.
     *
     * @param  \Illuminate\Http\Request  $request
     * @return \Illuminate\Http\RedirectResponse
     */
    public function destroy(Request $request)
    {
        Auth::guard('web')->logout();

        $request->session()->invalidate();

        $request->session()->regenerateToken();

        return redirect('/');
    }
}
