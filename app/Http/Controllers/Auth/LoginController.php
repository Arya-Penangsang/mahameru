<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\RateLimiter;
use Illuminate\Support\Str;
use Illuminate\Validation\ValidationException;

class LoginController extends Controller
{
    public function showLoginForm()
    {
        if (Auth::check()) {
            return redirect()->route('admin.dashboard');
        }

        return view('auth.login');
    }

    public function generateCaptcha(Request $request)
    {
        // Karakter unik yang tidak membingungkan (tanpa 0/O, 1/I/l)
        $characters = '23456789ABCDEFGHJKLMNPQRSTUVWXYZ';
        $code = '';
        $max = strlen($characters) - 1;
        for ($i = 0; $i < 5; $i++) {
            $code .= $characters[random_int(0, $max)];
        }

        // Simpan versi lowercase di session
        $request->session()->put('login_captcha', strtolower($code));

        $width = 150;
        $height = 42;
        $img = imagecreatetruecolor($width, $height);

        // Background
        $bg = imagecolorallocate($img, 241, 245, 249); // #f1f5f9
        imagefill($img, 0, 0, $bg);

        // Garis acak untuk keamanan
        for ($i = 0; $i < 4; $i++) {
            $lineColor = imagecolorallocate($img, random_int(180, 210), random_int(180, 210), random_int(220, 240));
            imageline($img, random_int(0, $width), random_int(0, $height), random_int(0, $width), random_int(0, $height), $lineColor);
        }

        // Titik bising (noise dots)
        for ($i = 0; $i < 60; $i++) {
            $dotColor = imagecolorallocate($img, random_int(160, 200), random_int(160, 200), random_int(200, 230));
            imagesetpixel($img, random_int(0, $width), random_int(0, $height), $dotColor);
        }

        // Palet warna karakter
        $textColors = [
            imagecolorallocate($img, 15, 23, 42),   // Navy
            imagecolorallocate($img, 2, 132, 199),  // Blue
            imagecolorallocate($img, 14, 116, 144), // Cyan
            imagecolorallocate($img, 30, 41, 59),   // Slate
        ];

        $font = 5; // Built-in font 5 (tajam dan bersih)
        $charHeight = imagefontheight($font);
        $spacing = 25;
        $startX = 18;

        for ($i = 0; $i < 5; $i++) {
            $char = $code[$i];
            $color = $textColors[$i % count($textColors)];
            $x = $startX + ($i * $spacing) + random_int(-2, 2);
            $y = (int)(($height - $charHeight) / 2) + random_int(-3, 3);
            imagechar($img, $font, $x, $y, $char, $color);
        }

        // Bingkai luar
        $borderColor = imagecolorallocate($img, 203, 213, 225);
        imagerectangle($img, 0, 0, $width - 1, $height - 1, $borderColor);

        ob_start();
        imagepng($img);
        $imageData = ob_get_clean();
        imagedestroy($img);

        return response($imageData, 200, [
            'Content-Type' => 'image/png',
            'Cache-Control' => 'no-cache, no-store, must-revalidate',
            'Pragma' => 'no-cache',
            'Expires' => '0',
        ]);
    }

    public function login(Request $request)
    {
        $request->validate([
            'email' => ['required', 'string'],
            'password' => ['required', 'string'],
            'captcha' => ['required', 'string'],
        ], [
            'email.required' => 'Email atau Username wajib diisi.',
            'password.required' => 'Kata sandi wajib diisi.',
            'captcha.required' => 'Kode keamanan CAPTCHA wajib diisi.',
        ]);

        // Verifikasi Kode CAPTCHA
        $sessionCaptcha = $request->session()->get('login_captcha');
        $inputCaptcha = strtolower(trim($request->input('captcha')));

        if (!$sessionCaptcha || $inputCaptcha !== $sessionCaptcha) {
            $request->session()->forget('login_captcha');
            throw ValidationException::withMessages([
                'captcha' => 'Kode keamanan CAPTCHA salah atau telah kadaluarsa. Silakan ketik ulang.',
            ]);
        }

        // Hapus kode captcha setelah berhasil diverifikasi (mencegah replay attack)
        $request->session()->forget('login_captcha');

        $throttleKey = Str::transliterate(Str::lower($request->input('email')).'|'.$request->ip());

        // Anti Brute-Force: Max 5 attempts per minute
        if (RateLimiter::tooManyAttempts($throttleKey, 5)) {
            $seconds = RateLimiter::availableIn($throttleKey);
            throw ValidationException::withMessages([
                'email' => "Terlalu banyak percobaan gagal. Silakan coba lagi dalam $seconds detik.",
            ]);
        }

        $loginInput = trim($request->input('email'));
        if (filter_var($loginInput, FILTER_VALIDATE_EMAIL)) {
            $email = $loginInput;
        } else {
            // Temukan user berdasarkan name atau awalan email (misal: 'admin' cocok dengan 'admin@wonosobokab.go.id')
            $matchedUser = \App\Models\User::where('name', $loginInput)
                ->orWhere('email', 'like', $loginInput . '@%')
                ->first();
            $email = $matchedUser ? $matchedUser->email : $loginInput;
        }

        $credentials = [
            'email' => $email,
            'password' => $request->input('password'),
            'is_active' => true,
        ];

        if (Auth::attempt($credentials, $request->boolean('remember'))) {
            RateLimiter::clear($throttleKey);
            $request->session()->regenerate();

            // Update last login
            $user = Auth::user();
            $user->update(['last_login_at' => now()]);

            return redirect()->intended(route('admin.dashboard'));
        }

        RateLimiter::hit($throttleKey, 60);

        throw ValidationException::withMessages([
            'email' => 'Kombinasi email dan kata sandi salah, atau akun Anda dinonaktifkan.',
        ]);
    }

    public function logout(Request $request)
    {
        Auth::logout();

        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return redirect()->route('login');
    }
}
