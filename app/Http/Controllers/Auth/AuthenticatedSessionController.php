<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Http\RedirectResponse;
use Illuminate\View\View;

class AuthenticatedSessionController extends Controller
{
    /**
     * Tampilkan halaman login.
     */
    public function create(): View
    {
        return view('auth.login');
    }

    /**
     * Tangani proses login.
     */
    public function store(Request $request): RedirectResponse
    {
        // Validasi input
        $credentials = $request->validate([
            'email'    => ['required', 'string', 'email'],
            'password' => ['required', 'string'],
        ]);

        // Attempt login
        if (Auth::attempt($credentials, $request->boolean('remember'))) {
            $request->session()->regenerate();  // Regenerasi session untuk keamanan

            $user = Auth::user();  // Ambil user yang sedang login

            // Redirect berdasarkan role menggunakan Spatie
            if ($user->hasRole('karyawan')) {
                return redirect()->route('karyawan.dashboard');
            }

            if ($user->hasRole('hr')) {
                return redirect()->route('hr.dashboard');
            }

            if ($user->hasRole('pimpinan')) {
                return redirect()->route('pimpinan.dashboard');
            }

            // Jika role tidak dikenali, logout user dan beri pesan error
            Auth::logout();
            return redirect()->route('login')->withErrors(['email' => 'Role tidak dikenali']);
        }

        // Gagal login jika kredensial tidak valid
        return back()->withErrors([
            'email' => 'Email atau password salah.',
        ])->onlyInput('email');
    }

    /**
     * Tangani logout.
     */
    public function destroy(Request $request): RedirectResponse
    {
        // Log out user
        Auth::logout();

        // Hapus session dan redirect ke halaman login
        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return redirect()->route('login');
    }
}
