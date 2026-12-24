<?php

namespace App\Http\Controllers;

use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;

class AuthController extends Controller
{
    /**
     * Menampilkan form login.
     * Jika sudah login, langsung diarahkan ke dashboard sesuai role.
     */
    public function showLoginForm()
    {
        if (Auth::check()) {
            return $this->redirectBasedOnRole(Auth::user());
        }

        return view('auth.login');
    }

    /**
     * Memproses autentikasi login.
     * Menggunakan verifikasi password hashing Laravel (Hash::check).
     */
    public function login(Request $request)
    {
        $credentials = $request->validate([
            'username' => ['required', 'string'],
            'password' => ['required', 'string'],
        ], [
            'username.required' => 'Username wajib diisi.',
            'password.required' => 'Password wajib diisi.',
        ]);

        // Cari user berdasarkan username
        $user = User::where('username', $credentials['username'])->first();

        // Verifikasi keberadaan user dan kecocokan hash password
        if (! $user || ! Hash::check($credentials['password'], $user->password)) {
            return back()
                ->withInput($request->only('username', 'remember'))
                ->withErrors([
                    'login_error' => 'Username atau password yang Anda masukkan salah.',
                ]);
        }

        // Login user ke sesi Laravel
        Auth::login($user, $request->boolean('remember'));

        // Regenerasi sesi untuk mencegah session fixation attacks
        $request->session()->regenerate();

        return $this->redirectBasedOnRole($user)
            ->with('success', 'Selamat datang kembali, '.$user->nama.'!');
    }

    /**
     * Memproses logout pengguna dan mengakhiri sesi.
     */
    public function logout(Request $request)
    {
        Auth::logout();

        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return redirect()->route('login')
            ->with('success', 'Anda telah berhasil logout.');
    }

    /**
     * Helper untuk mengarahkan pengguna ke dashboard sesuai role.
     */
    private function redirectBasedOnRole(User $user)
    {
        return match ($user->role) {
            'admin' => redirect()->intended(route('admin.dashboard')),
            'guru' => redirect()->intended(route('guru.dashboard')),
            'kepala_sekolah' => redirect()->intended(route('kepala_sekolah.dashboard')),
            'siswa' => redirect()->intended(route('siswa.dashboard')),
            default => redirect()->intended(route('home')),
        };
    }
}
