<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Password;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Str;
use Illuminate\Auth\Events\PasswordReset;

class PasswordResetController extends Controller
{
    /**
     * Menampilkan halaman permintaan reset password.
     */
    public function showLinkRequestForm()
    {
        return view('auth.forgot-password');
    }

    /**
     * Mengirim tautan reset password ke email pengguna.
     */
    public function sendResetLinkEmail(Request $request)
    {
        $request->validate([
            'email' => ['required', 'email'],
        ]);

        $status = Password::sendResetLink(
            $request->only('email')
        );

        if ($status === Password::RESET_LINK_SENT) {
            return back()->with(
                'success',
                'Tautan reset password berhasil dikirim. Silakan periksa email kamu.'
            );
        }

        return back()
            ->withErrors([
                'email' => 'Kami tidak dapat mengirim tautan reset password. Periksa kembali alamat email kamu atau coba beberapa saat lagi.',
            ])
            ->onlyInput('email');
    }

    /**
     * Menampilkan halaman pengisian password baru.
     */
    public function showResetForm(Request $request, string $token)
    {
        return view('auth.reset-password', [
            'token' => $token,
            'email' => $request->query('email'),
        ]);
    }

    /**
     * Memvalidasi token dan menyimpan password baru.
     */
    public function reset(Request $request)
    {
        $request->validate([
            'token' => ['required'],
            'email' => ['required', 'email'],
            'password' => [
                'required',
                'string',
                'min:8',
                'confirmed',
            ],
        ]);

        $status = Password::reset(
            $request->only(
                'email',
                'password',
                'password_confirmation',
                'token'
            ),
            function ($user, $password) {
                // Simpan password baru.
                $user->forceFill([
                    'password' => Hash::make($password),
                ]);

                // Buat remember token baru.
                $user->setRememberToken(Str::random(60));

                $user->save();

                // Beri tahu sistem bahwa password berhasil direset.
                event(new PasswordReset($user));
            }
        );

        if ($status === Password::PASSWORD_RESET) {
            return redirect()
                ->route('login')
                ->with(
                    'success',
                    'Password berhasil diperbarui. Silakan login menggunakan password baru.'
                );
        }

        return back()
            ->withErrors([
                'email' => 'Tautan reset password tidak valid atau sudah kedaluwarsa. Silakan minta tautan baru.',
            ])
            ->withInput($request->only('email'));
    }
}
