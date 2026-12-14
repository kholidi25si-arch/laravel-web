<?php

namespace App\Http\Controllers\Guest;

use App\Http\Controllers\Controller;
use App\Models\User;
use App\Notifications\LupaPassword;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Password;
use Illuminate\Support\Str;

class PasswordResetController extends Controller
{
    // Tampilkan form lupa password (GET /forgot-password)
    public function create()
    {
        return view('Guest.forgot-password');
    }

    // Kirim link reset password ke email (POST /forgot-password)
    public function store(Request $request)
    {
        $request->validate([
            'email' => 'required|email',
        ], [
            'email.required' => 'Email wajib diisi.',
            'email.email'    => 'Email harus berupa email yang valid.',
        ]);

        $user = User::where('email', $request->email)->first();

        if ($user) {
            try {
                // Kirim notifikasi mail (alur Pertemuan 12)
                $user->notify(new LupaPassword());
            } catch (\Throwable $e) {
                report($e);

                return back()->withInput()
                    ->with('error', 'Email gagal dikirim. Periksa konfigurasi MAIL di file .env.');
            }
        }

        // Pesan dibuat sama agar orang lain tidak bisa menebak email yang terdaftar
        return back()->with('success', 'Jika email terdaftar, link reset password sudah dikirim. Cek inbox atau folder spam.');
    }

    // Tampilkan form password baru (GET /reset-password/{token})
    public function edit(Request $request, string $token)
    {
        return view('Guest.reset-password', [
            'token' => $token,
            'email' => $request->query('email'),
        ]);
    }

    // Simpan password baru (POST /reset-password)
    public function update(Request $request)
    {
        $request->validate([
            'token'    => 'required',
            'email'    => 'required|email',
            'password' => 'required|min:8|confirmed',
        ], [
            'password.required'  => 'Password wajib diisi.',
            'password.min'       => 'Password minimal :min karakter.',
            'password.confirmed' => 'Konfirmasi password tidak cocok.',
        ]);

        $status = Password::reset(
            $request->only('email', 'password', 'password_confirmation', 'token'),
            function (User $user, string $password) {
                // password otomatis di-hash oleh cast 'hashed' pada model User
                $user->forceFill([
                    'password'       => $password,
                    'remember_token' => Str::random(60),
                ])->save();
            }
        );

        if ($status !== Password::PASSWORD_RESET) {
            return back()->with('error', 'Link reset password tidak valid atau sudah kedaluwarsa.');
        }

        return redirect()->route('login')->with('success', 'Password berhasil diubah. Silakan login.');
    }
}
