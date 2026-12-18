<?php

namespace App\Http\Controllers;

use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use App\Support\DemoData;
use Illuminate\View\View;

/**
 * Masuk & registrasi rumah sakit (frame Figma "Masuk rumah sakit",
 * "Registrasi rumah sakit", "Pendaftaran tercatat").
 *
 * Demo: hanya akun contoh per peran alur Figma (DemoData::accounts)
 * yang diterima; peran aktif ditentukan dari akun yang masuk.
 * Ganti dengan auth Laravel sungguhan saat produksi.
 */
class AuthController extends Controller
{
    public function showLogin(): View
    {
        return view('auth.login', ['accounts' => DemoData::accounts()]);
    }

    public function login(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'email' => ['required', 'email'],
            'password' => ['required', 'string', 'min:1'],
        ], [
            'email.required' => 'Email resmi rumah sakit wajib diisi.',
            'email.email' => 'Format email belum benar.',
            'password.required' => 'Kata sandi wajib diisi.',
        ]);

        $account = DemoData::findAccount($validated['email'], $validated['password']);
        if ($account === null) {
            return back()
                ->withErrors(['email' => 'Akun atau kata sandi contoh tidak cocok. Pilih satu akun per peran di bawah, kata sandinya demo123.'])
                ->onlyInput('email');
        }

        $request->session()->put('demo_user', $account);
        $request->session()->regenerate();

        return redirect()->route('dashboard');
    }

    public function showRegister(): View
    {
        return view('auth.register');
    }

    public function register(Request $request): RedirectResponse
    {
        $request->validate([
            'nama_rumah_sakit' => ['required', 'string', 'max:120'],
            'nama_penanggung_jawab' => ['required', 'string', 'max:120'],
            'email' => ['required', 'email'],
            'password' => ['required', 'string', 'min:8', 'confirmed'],
        ], [
            'nama_rumah_sakit.required' => 'Nama rumah sakit wajib diisi.',
            'nama_penanggung_jawab.required' => 'Nama penanggung jawab wajib diisi.',
            'email.required' => 'Email resmi rumah sakit wajib diisi.',
            'email.email' => 'Format email belum benar.',
            'password.required' => 'Kata sandi wajib diisi.',
            'password.min' => 'Kata sandi minimal 8 karakter.',
            'password.confirmed' => 'Konfirmasi kata sandi belum sama.',
        ]);

        // Demo: pendaftaran tidak disimpan. Saat produksi, simpan
        // permintaan akses dan antrekan tinjauan admin di sini.
        return redirect()->route('register.recorded');
    }

    public function registered(): View
    {
        return view('auth.registered');
    }

    public function logout(Request $request): RedirectResponse
    {
        $request->session()->forget('demo_user');
        $request->session()->regenerateToken();

        return redirect()->route('landing');
    }
}
