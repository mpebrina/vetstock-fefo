<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use App\Http\Requests\Auth\LoginRequest;
use App\Models\User;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\View\View;

class LoginController extends Controller
{
    /**
     * Tampilkan halaman login VetStock.
     */
    public function create(): View
    {
        return view('auth.login');
    }

    /**
     * Proses autentikasi user beserta fitur Ingat Saya (remember me).
     */
    public function store(LoginRequest $request): RedirectResponse
    {
        $credentials = $request->only('email', 'password');

        if (! Auth::validate($credentials)) {
            return back()
                ->withErrors(['email' => 'Email atau password yang Anda masukkan salah.'])
                ->onlyInput('email', 'remember');
        }

        /** @var User|null $user */
        $user = Auth::getLastAttempted();

        if ($user === null || ! $user->is_active) {
            return back()
                ->withErrors(['email' => 'Akun Anda sedang dinonaktifkan. Silakan hubungi Manager.'])
                ->onlyInput('email', 'remember');
        }

        Auth::login($user, $request->boolean('remember'));
        $request->session()->regenerate();

        return redirect()->intended(route('dashboard'));
    }

    /**
     * Proses logout dan hapus sesi aktif.
     */
    public function destroy(Request $request): RedirectResponse
    {
        Auth::logout();

        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return redirect()
            ->route('login')
            ->with('success', 'Anda telah berhasil keluar dari sistem.');
    }
}
