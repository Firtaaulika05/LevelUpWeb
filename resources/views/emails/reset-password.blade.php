<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Reset Password LevelUp</title>
</head>
<body style="margin:0;background:#f8fafc;color:#0f172a;font-family:Inter,Arial,sans-serif;">
    <table role="presentation" width="100%" cellspacing="0" cellpadding="0" style="background:#f8fafc;padding:32px 16px;">
        <tr>
            <td align="center">
                <table role="presentation" width="100%" cellspacing="0" cellpadding="0" style="max-width:560px;overflow:hidden;border:1px solid #e2e8f0;border-radius:18px;background:#ffffff;">
                    <tr>
                        <td style="background:linear-gradient(135deg,#4f46e5,#06b6d4);padding:28px 28px 24px;color:#ffffff;">
                            <div style="display:inline-block;border-radius:14px;background:#ffffff;color:#4f46e5;font-weight:900;font-size:18px;line-height:44px;text-align:center;width:44px;height:44px;">LU</div>
                            <h1 style="margin:20px 0 0;font-size:26px;line-height:1.25;font-weight:900;">Reset password LevelUp</h1>
                            <p style="margin:10px 0 0;color:#ecfeff;font-size:15px;line-height:1.7;">Kami menerima permintaan untuk membuat password baru pada akun Anda.</p>
                        </td>
                    </tr>
                    <tr>
                        <td style="padding:30px 28px;">
                            <p style="margin:0 0 16px;font-size:16px;line-height:1.7;">Halo {{ $user->name }},</p>
                            <p style="margin:0 0 22px;color:#475569;font-size:15px;line-height:1.8;">Klik tombol di bawah ini untuk membuka halaman reset password. Link ini aktif selama {{ $expireMinutes }} menit demi keamanan akun Anda.</p>
                            <p style="margin:28px 0;text-align:center;">
                                <a href="{{ $resetUrl }}" style="display:inline-block;border-radius:14px;background:#4f46e5;color:#ffffff;font-size:15px;font-weight:800;text-decoration:none;padding:14px 22px;box-shadow:0 12px 24px rgba(79,70,229,.20);">Reset Password</a>
                            </p>
                            <p style="margin:0 0 18px;color:#64748b;font-size:14px;line-height:1.8;">Jika tombol tidak bisa dibuka, salin link berikut ke browser Anda:</p>
                            <p style="margin:0;border-radius:12px;background:#f1f5f9;padding:14px;color:#334155;font-size:13px;line-height:1.6;word-break:break-all;">{{ $resetUrl }}</p>
                            <p style="margin:24px 0 0;color:#64748b;font-size:14px;line-height:1.8;">Jika Anda tidak meminta reset password, abaikan email ini. Password akun Anda tidak akan berubah.</p>
                        </td>
                    </tr>
                    <tr>
                        <td style="border-top:1px solid #e2e8f0;padding:20px 28px;color:#64748b;font-size:13px;line-height:1.7;">
                            LevelUp membantu UMKM dan mahasiswa berkolaborasi melalui mission digital yang jelas dan terukur.
                        </td>
                    </tr>
                </table>
            </td>
        </tr>
    </table>
</body>
</html>
