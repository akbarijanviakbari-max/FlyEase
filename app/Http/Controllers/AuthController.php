<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Log;
use Carbon\Carbon;
use App\Models\User;
use App\Models\AuditLog;

class AuthController extends Controller
{
    public function login()
    {
        return view('login');
    }

    public function loginProcess(Request $req)
    {
        $req->validate([
            'Email' => 'required|email',
            'Password' => 'required|string',
        ]);

        if (Auth::attempt(['email' => $req->Email, 'password' => $req->Password])) {
            $user = Auth::user();

            if (in_array(strtolower($user->status ?? 'active'), ['blocked', 'inactive'])) {
                Auth::logout();
                $req->session()->invalidate();
                $req->session()->regenerateToken();

                return redirect()->route('login')
                    ->withInput($req->only('Email'))
                    ->with('error', 'Your account is currently ' . strtolower($user->status) . '. Please contact FlyEase administration.');
            }

            $req->session()->regenerate();

            if ($user->user_type == 1) {
                return redirect('/user-dashboard')->with('msg', 'User Login Successful');
            } elseif ($user->user_type == 2) {
                return redirect('/manager-dashboard')->with('msg', 'Manager Login Successful');
            } else {
                return redirect('/admin-dashboard')->with('msg', 'Admin Login Successful');
            }
        }

        return redirect()->route('login')
            ->withInput($req->only('Email'))
            ->with('error', 'Invalid Email or Password!');
    }

    public function register()
    {
        return view('register');
    }

    public function registerProcess(Request $req)
    {
        $req->validate([
            'name' => 'required|string|max:255',
            'contact' => 'required|string|max:30',
            'email' => 'required|email|max:255|unique:users,email',
            'password' => 'required|string|min:6',
            'user_type' => 'required|in:1,2',
        ]);

        User::create([
            'name' => $req->name,
            'contact' => $req->contact,
            'email' => $req->email,
            'password' => Hash::make($req->password),
            'user_type' => $req->user_type,
            'status' => 'Active',
        ]);

        return redirect('/login')->with('msg', 'Registration Successful! Please sign in.');
    }

    public function forgotPassword()
    {
        return view('forgot_password');
    }

    public function sendResetCode(Request $req)
    {
        $req->validate([
            'email' => 'required|email|exists:users,email',
        ], [
            'email.exists' => 'No FlyEase account found with this email address.',
        ]);

        $user = User::where('email', $req->email)->firstOrFail();

        if (in_array(strtolower($user->status ?? 'active'), ['blocked', 'inactive'])) {
            return back()->withInput()->with('error', 'This account is currently ' . strtolower($user->status) . '. Please contact FlyEase administration.');
        }

        $otp = (string) random_int(100000, 999999);

        DB::table('password_reset_tokens')->updateOrInsert(
            ['email' => $user->email],
            [
                'token' => Hash::make($otp),
                'created_at' => now(),
            ]
        );

        Log::info("FlyEase Password Reset OTP for {$user->email}: {$otp}");

        AuditLog::create([
            'actor' => $user->name,
            'action_category' => 'PASSWORD_RESET_REQUEST',
            'description' => "Requested password reset verification code for {$user->email}",
            'ip_address' => $req->ip(),
        ]);

        return redirect()->route('password.reset', ['email' => $user->email])
            ->with('demo_otp', $otp)
            ->with('msg', 'A 6-digit verification code has been dispatched for your account.');
    }

    public function showResetForm(Request $req)
    {
        $email = $req->query('email', old('email', ''));
        return view('reset_password', compact('email'));
    }

    public function resetPassword(Request $req)
    {
        $req->validate([
            'email' => 'required|email|exists:users,email',
            'token' => 'required|digits:6',
            'password' => 'required|string|min:6|confirmed',
        ], [
            'email.exists' => 'No FlyEase account found with this email address.',
            'token.digits' => 'Please enter the valid 6-digit verification code.',
        ]);

        $record = DB::table('password_reset_tokens')->where('email', $req->email)->first();

        if (!$record) {
            return back()->withInput($req->only('email'))
                ->with('error', 'No active reset request found. Please request a new code.');
        }

        if ($record->created_at && Carbon::parse($record->created_at)->addMinutes(15)->isPast()) {
            DB::table('password_reset_tokens')->where('email', $req->email)->delete();
            return redirect()->route('password.request')
                ->with('error', 'Verification code has expired. Please request a fresh code.');
        }

        if (!Hash::check($req->token, $record->token)) {
            return back()->withInput($req->only('email'))
                ->with('error', 'Invalid 6-digit verification code. Please check and try again.');
        }

        $user = User::where('email', $req->email)->firstOrFail();
        $user->update([
            'password' => Hash::make($req->password),
        ]);

        DB::table('password_reset_tokens')->where('email', $req->email)->delete();

        AuditLog::create([
            'actor' => $user->name,
            'action_category' => 'PASSWORD_RESET_SUCCESS',
            'description' => "Successfully reset account password for {$user->email}",
            'ip_address' => $req->ip(),
        ]);

        return redirect()->route('login')
            ->with('msg', 'Password reset successful! You can now sign in with your new password.');
    }

    public function logout()
    {
        Auth::logout();
        request()->session()->invalidate();
        request()->session()->regenerateToken();
        return redirect('/login')->with('msg', 'Logged out successfully');
    }
}
