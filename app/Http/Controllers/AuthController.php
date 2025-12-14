<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth; // Tambahan untuk mengakses fitur autentikasi
use Illuminate\Support\Facades\Hash; // Tambahan untuk mengakses fitur hashing password
use Illuminate\Countainer\Attributes\Auth as AttributesAuth;
use Illuminate\Support\Facades\Password;



class AuthController extends Controller
{
    // Menampilkan halaman login
    public function showLogin()
    {
        return view('auth.login');
    }   
    // Memproses login
    public function login(Request $request)
    {
        // Validasi input dari user
        $credentials = $request->validate([
            'email' => ['required', 'email'],
            'password' => ['required'],
        ]);

        // Mencoba login dengan kredensial yang diberikan
        if (Auth::attempt($credentials)) {
            // Jika berhasil, redirect ke halaman yang diinginkan
            $request->session()->regenerate();// Mencegah serangan session fixation 
            return redirect()->route('dashboard');// Arahkan ke halaman dashboard atau halaman sebelumnya
        }

        // Jika gagal, kembali ke halaman login dengan pesan error
        return back()->withErrors([
            'email' => 'The provided credentials do not match our records.',
        ]);
    }
    // Memproses logout
    public function logout(Request $request){
        Auth::logout(); // Logout user
        // invalidasi session dan regenerate token CSRF
        $request->session()->invalidate(); // Invalidasi session
        $request->session()->regenerateToken(); // Regenerate token CSRF
        return redirect('/login'); // Redirect ke halaman login
    }

// Menampilkan halaman forgot password
public function showForgotPassword()
{
    return view('auth.forgot-password');
}

// Memproses forgot password
public function forgotPassword(Request $request)
{
    $request->validate(['email' => 'required|email']);

    $status = Password::sendResetLink(
        $request->only('email')
    );

    return $status === Password::RESET_LINK_SENT
        ? back()->with(['status' => __($status)])
        : back()->withErrors(['email' => __($status)]);
}

// Menampilkan halaman reset password
public function showResetPassword($token)
{
    return view('auth.reset-password', ['token' => $token]);
}

// Memproses reset password
public function resetPassword(Request $request)
{
    $request->validate([
        'token' => 'required',  // Token reset password
        'email' => 'required|email', // Email user
        'password' => 'required|min:8|confirmed', // Password baru dengan konfirmasi
    ]);

    $status = Password::reset(
        $request->only('email', 'password', 'password_confirmation', 'token'),
        function ($user, $password) {
            $user->forceFill([
                'password' => Hash::make($password)
            ])->setRememberToken(Str::random(60));

            $user->save();

            event(new PasswordReset($user));
        }
    );

    return $status === Password::PASSWORD_RESET
        ? redirect()->route('login')->with('status', __($status)) 
        : back()->withErrors(['email' => [__($status)]]);
}
}