<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use Illuminate\Contracts\View\View;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Password;
use Illuminate\Validation\ValidationException;
use Throwable;

class PasswordResetLinkController extends Controller
{
    public function create(): View
    {
        return view('auth.forgot-password');
    }

    public function store(Request $request): RedirectResponse
    {
        $request->validate([
            'email' => ['required', 'email'],
        ]);

        $mailUsername = (string) config('mail.mailers.smtp.username');
        $mailPassword = (string) config('mail.mailers.smtp.password');

        if ($this->mailConfigIsMissing($mailUsername, $mailPassword)) {
            throw ValidationException::withMessages([
                'email' => 'Gagal mengirim email reset password. Email pengirim Gmail belum dikonfigurasi. Isi MAIL_USERNAME, MAIL_PASSWORD App Password, dan MAIL_FROM_ADDRESS di file .env.',
            ]);
        }

        try {
            $status = Password::sendResetLink($request->only('email'));
        } catch (Throwable $exception) {
            Log::error('Reset password email failed.', [
                'email' => $request->input('email'),
                'message' => $exception->getMessage(),
            ]);

            throw ValidationException::withMessages([
                'email' => $this->friendlyMailError($exception),
            ]);
        }

        if ($status !== Password::RESET_LINK_SENT) {
            throw ValidationException::withMessages([
                'email' => $status === Password::INVALID_USER
                    ? 'Email tidak ditemukan pada akun LevelUp.'
                    : 'Gagal mengirim email reset password. Silakan coba beberapa saat lagi.',
            ]);
        }

        return back()->with('status', 'Link reset password berhasil dikirim ke email Anda. Silakan cek inbox atau folder spam.');
    }

    private function mailConfigIsMissing(string $mailUsername, string $mailPassword): bool
    {
        return blank($mailUsername)
            || blank($mailPassword)
            || str_contains($mailUsername, 'emailkamu')
            || str_contains($mailUsername, 'your-gmail-address')
            || str_contains($mailPassword, 'isi-app-password')
            || str_contains($mailPassword, 'your-16-character');
    }

    private function friendlyMailError(Throwable $exception): string
    {
        $message = $exception->getMessage();

        if (str_contains($message, '535') || str_contains($message, '534') || str_contains($message, 'authenticate')) {
            return 'Gagal login ke SMTP Gmail. Pastikan MAIL_USERNAME adalah Gmail pengirim dan MAIL_PASSWORD adalah Google App Password 16 karakter, bukan password login Gmail.';
        }

        if (str_contains($message, 'timed out') || str_contains($message, 'Connection')) {
            return 'Gagal terhubung ke SMTP Gmail. Periksa koneksi internet, MAIL_HOST smtp.gmail.com, MAIL_PORT 587, dan MAIL_ENCRYPTION tls.';
        }

        return 'Gagal mengirim email reset password. Silakan coba beberapa saat lagi.';
    }
}
