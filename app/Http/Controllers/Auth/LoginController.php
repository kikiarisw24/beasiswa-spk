<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class LoginController extends Controller
{
    public function show()
    {
        // Jika sudah login, redirect ke dashboard sesuai role
        if (Auth::check()) {
            return $this->redirectToDashboard(Auth::user());
        }

        return view('auth.login');
    }

    public function login(Request $request)
    {
        $credentials = $request->validate([
            'email' => 'required|email',
            'password' => 'required',
        ]);

        if (!Auth::attempt($credentials)) {
            return back()->withErrors([
                'email' => 'Email atau password salah.',
            ])->onlyInput('email');
        }

        $request->session()->regenerate();

        return $this->redirectToDashboard(Auth::user());
    }

    public function logout(Request $request)
    {
        Auth::logout();
        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return redirect('/login')->with('success', 'Berhasil logout.');
    }

    /**
     * Redirect user to dashboard based on their role
     */
    private function redirectToDashboard($user)
    {
        // Load relasi role jika belum di-load
        $user->loadMissing('role');

        // Pastikan user punya role
        if (!$user->role) {
            Auth::logout();
            return redirect('/login')->withErrors([
                'email' => 'Akun Anda belum memiliki role. Hubungi administrator.',
            ]);
        }

        return match ($user->role->name) {
            'admin' => redirect('/admin'),
            'mahasiswa' => redirect('/mahasiswa'),
            'staf' => redirect('/staf'),
            'pimpinan' => redirect('/pimpinan'),
            default => redirect('/login')->withErrors([
                'email' => 'Role tidak dikenali. Hubungi administrator.',
            ]),
        };
    }
}
