<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Validator;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Log;

class RegisterController extends Controller
{
    /**
     * Show the registration form.
     *
     * @return \Illuminate\View\View
     */
    public function showRegisterForm()
    {
        return view('auth.register'); // Menampilkan halaman registrasi
    }

    /**
     * Handle a registration request for the application.
     *
     * @param  \Illuminate\Http\Request  $request
     * @return \Illuminate\Http\JsonResponse
     */
    public function register(Request $request)
    {
        // Validate registration data
        $validator = Validator::make($request->all(), [
            'name' => 'required|string|max:255',
            'email' => 'required|string|email|max:255|unique:users',
            'password' => 'required|string|min:8|confirmed',
            'password_confirmation' => 'required|string|min:8',
            'terms' => 'accepted',
        ], [
            'name.required' => 'Nama lengkap wajib diisi', // Name is required
            'email.required' => 'Alamat email wajib diisi', // Email is required
            'email.email' => 'Format email tidak valid', // Email format is invalid
            'email.unique' => 'Email sudah terdaftar', // Email already registered
            'password.required' => 'Password wajib diisi', // Password is required
            'password.min' => 'Password minimal 8 karakter',    // Password minimum length
            'password.confirmed' => 'Konfirmasi password tidak cocok',  // Password confirmation does not match
            'terms.accepted' => 'Anda harus menyetujui syarat dan ketentuan',   // Terms must be accepted
        ]);

        if ($validator->fails()) {
            return response()->json([
                'success' => false,     
                'message' => 'Validasi gagal',
                'errors' => $validator->errors()
            ], 422);
        }

        try {
            // Create new user
            $user = User::create([
                'name' => $request->name,
                'email' => $request->email,
                'password' => Hash::make($request->password),
            ]);

            // Optionally send email verification
            // $user->sendEmailVerificationNotification();

            // Log the registration
            Log::info('New user registered', [
                'user_id' => $user->id,
                'email' => $user->email,
                'ip' => $request->ip(),
                'user_agent' => $request->userAgent()
            ]);

            // Auto login after registration (optional)
            // Auth::login($user);

            return response()->json([
                'success' => true,
                'message' => 'Akun berhasil dibuat! Silakan login.',
                'redirect' => route('login')
            ]);

        } catch (\Exception $e) {
            Log::error('Registration error: ' . $e->getMessage(), [
                'email' => $request->email,
                'exception' => $e
            ]);

            return response()->json([
                'success' => false,
                'message' => 'Terjadi kesalahan sistem. Silakan coba lagi nanti.'
            ], 500);
        }
    }

    /**
     * Check if email is available
     *
     * @param  \Illuminate\Http\Request  $request
     * @return \Illuminate\Http\JsonResponse
     */
    public function checkEmail(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'email' => 'required|email',
        ]);

        if ($validator->fails()) {
            return response()->json([
                'available' => false,
                'message' => 'Format email tidak valid'
            ]);
        }

        $exists = User::where('email', $request->email)->exists();

        return response()->json([
            'available' => !$exists,
            'message' => $exists ? 'Email sudah terdaftar' : 'Email tersedia'
        ]);
    }
}