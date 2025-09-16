<?php
namespace App\Http\Controllers;

use App\Http\Requests\RegisterRequest;
use App\Mail\SendOtpMail;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Mail;
use Illuminate\Support\Facades\Auth;


class AuthController extends Controller
{
    public function showRegisterForm()
    {
        return view('auth.register');
    }
    public function register(RegisterRequest $request)
    {
        // Validate the request data
        $data = $request->validated();
        // Create the user
        $user = User::create([
            'name' => $data['name'],
            'email' => $data['email'],
            'password' => $data['password'],
            'phone' => $data['phone'],
            'role' => $data['role']

        ]);


        echo $user;
        //send otp mail
        $otp = $user->generateOtp();
        // if ($user->email) {
        //     Mail::to($user->email)->send(new SendOtpMail($otp, $user->name));
        // }
        //create a session for the user
        session(['demo_otp' => $otp]);
        session(['user_id_for_verify' => $user->id]);

        return redirect()->route('verify.form')->with('status', 'Registration successful! Please verify your email using the OTP sent to you.');
    }

    public function showVerifyForm()
    {
        return view('auth.verify');
    }
    public function verify(Request $request)
    {
        $request->validate([
            'otp' => 'required|string|max:10'
        ]);

        $userId = session('user_id_for_verify');
        if (!$userId) {
            return redirect()->route('register.form')->withErrors(['error' => 'Session expired. Please register again.']);
        }
        $user = User::find($userId);
        if (!$user) {
            return redirect()->route('register.form')->withErrors(['error' => 'User not found. Please register again.']);
        }

        if ($user->verifyOtp($request->otp)) {
            Auth::login($user);

            session()->forget('user_id_for_verify');
            session()->forget('demo_otp');

            return redirect()->route('home')->with('success', 'Account verified successfully!');

        }
        return back()->withErrors(['otp' => 'Invalid or expired OTP, please try again.']);
    }

}