<?php

namespace App\Http\Controllers;

use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\Validation\ValidationException;

class AuthController extends Controller
{
    public function showLogin()
    {
        return view('auth.login');
    }

    public function login(Request $request)
    {
        $credentials = $request->validate([
            'email'    => ['required', 'email'],
            'password' => ['required'],
        ]);

        $user = User::where('email', $credentials['email'])->first();

        if ($user) {
            // Cek apakah akun sedang terkunci
            if ($user->isLocked()) {
                $minutesLeft = now()->diffInMinutes($user->locked_until) + 1;
                throw ValidationException::withMessages([
                    'email' => "Akun Anda sedang dikunci. Silakan coba lagi dalam {$minutesLeft} menit.",
                ]);
            }

            // Cek password
            if (Hash::check($credentials['password'], $user->password)) {
                $user->resetLoginAttempts();
                Auth::login($user, $request->boolean('remember'));
                $request->session()->regenerate();

                if ($user->isHR()) {
                    return redirect()->intended(route('hr.dashboard'));
                }

                return redirect()->intended('/');
            }

            // Password salah -> increment attempts
            $user->incrementLoginAttempts();
            $user->refresh();

            if ($user->isLocked()) {
                throw ValidationException::withMessages([
                    'email' => "Akun Anda telah dikunci selama 30 menit setelah " . User::MAX_LOGIN_ATTEMPTS . " kali percobaan gagal.",
                ]);
            }

            $remainingAttempts = User::MAX_LOGIN_ATTEMPTS - $user->login_attempts;
            throw ValidationException::withMessages([
                'email' => "Email atau password salah. Sisa percobaan login Anda: {$remainingAttempts}.",
            ]);
        }

        // User tidak ditemukan
        throw ValidationException::withMessages([
            'email' => 'Akun dengan email tersebut tidak ditemukan.',
        ]);
    }

    public function showRegister()
    {
        return view('auth.register');
    }

    public function register(Request $request)
    {
        $data = $request->validate([
            'name'     => ['required', 'string', 'max:255'],
            'email'    => ['required', 'string', 'email', 'max:255', 'unique:users'],
            'password' => ['required', 'string', 'min:8', 'confirmed'],
            'role'     => ['required', 'in:pelamar,hr'], // Biarkan user memilih role untuk keperluan demo/testing
        ]);

        $user = User::create([
            'name'     => $data['name'],
            'email'    => $data['email'],
            'password' => Hash::make($data['password']),
            'role'     => $data['role'],
        ]);

        Auth::login($user);
        $request->session()->regenerate();

        if ($user->isHR()) {
            return redirect()->route('hr.dashboard');
        }

        return redirect('/');
    }

    public function logout(Request $request)
    {
        Auth::logout();
        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return redirect('/');
    }
}
