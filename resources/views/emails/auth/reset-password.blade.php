<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="color-scheme" content="light">
    <meta name="supported-color-schemes" content="light">
    <title>Reset Password FEST.TECH</title>
</head>

<body style="margin:0; padding:0; background-color:#f1f5f3; font-family:Arial, Helvetica, sans-serif; color:#1f2937;">

    <table role="presentation" width="100%" cellspacing="0" cellpadding="0" border="0" style="background-color:#f1f5f3; padding:35px 15px;">
        <tr>
            <td align="center">

                <table role="presentation" width="100%" cellspacing="0" cellpadding="0" border="0" style="max-width:600px; background-color:#ffffff; border-radius:16px; overflow:hidden;">

                    {{-- Header --}}
                    <tr>
                        <td align="center" style="background-color:#06251D; padding:35px 25px 30px;">

                            <table role="presentation" cellspacing="0" cellpadding="0" border="0">
                                <tr>
                                    <td align="center" valign="middle" style="padding-right:15px;">
                                        <img
                                            src="{{ asset('images/logo-unusia.png') }}"
                                            alt="UNUSIA"
                                            width="55"
                                            style="display:block; width:55px; height:auto; border:0;"
                                        >
                                    </td>

                                    <td style="border-left:1px solid rgba(255,255,255,0.3); width:1px;"></td>

                                    <td align="center" valign="middle" style="padding-left:15px;">
                                        <img
                                            src="{{ asset('images/logo-festival.png') }}"
                                            alt="FEST.TECH"
                                            width="150"
                                            style="display:block; width:150px; max-width:150px; height:auto; border:0;"
                                        >
                                    </td>
                                </tr>
                            </table>

                            <p style="margin:25px 0 8px; color:#34d399; font-size:11px; font-weight:bold; letter-spacing:3px;">
                                ACCOUNT SECURITY
                            </p>

                            <h1 style="margin:0; color:#ffffff; font-size:28px; line-height:1.3; font-weight:800;">
                                Reset Your Password
                            </h1>

                            <p style="margin:12px 0 0; color:#cbd5e1; font-size:13px; line-height:1.6;">
                                Secure your account. Continue your innovation journey.
                            </p>

                        </td>
                    </tr>

                    {{-- Content --}}
                    <tr>
                        <td style="padding:40px 35px 35px;">

                            <p style="margin:0 0 15px; color:#06251D; font-size:19px; font-weight:bold;">
                                Halo, {{ $user->name }}!
                            </p>

                            <p style="margin:0 0 18px; color:#64748b; font-size:14px; line-height:1.8;">
                                Kami menerima permintaan untuk mengatur ulang password akun FEST.TECH kamu.
                                Klik tombol di bawah untuk membuat password baru.
                            </p>

                            {{-- CTA --}}
                            <table role="presentation" cellspacing="0" cellpadding="0" border="0" align="center" style="margin:30px auto;">
                                <tr>
                                    <td align="center" bgcolor="#087B48" style="border-radius:9px;">
                                        <a
                                            href="{{ $url }}"
                                            target="_blank"
                                            style="display:inline-block; padding:16px 32px; color:#ffffff; font-size:14px; font-weight:bold; text-decoration:none; border-radius:9px;"
                                        >
                                            RESET PASSWORD
                                        </a>
                                    </td>
                                </tr>
                            </table>

                            <div style="height:1px; background-color:#e5e7eb; margin:30px 0;"></div>

                            <p style="margin:0 0 10px; color:#06251D; font-size:13px; font-weight:bold;">
                                Informasi Keamanan
                            </p>

                            <ul style="margin:0; padding-left:20px; color:#64748b; font-size:13px; line-height:1.9;">
                                <li>Tautan ini berlaku selama {{ $count }} menit.</li>
                                <li>Tautan hanya dapat digunakan untuk satu kali reset password.</li>
                                <li>Jika kamu tidak meminta reset password, abaikan email ini.</li>
                                <li>Jangan pernah membagikan tautan ini kepada orang lain.</li>
                            </ul>

                            <p style="margin:25px 0 8px; color:#64748b; font-size:12px; line-height:1.7;">
                                Jika tombol di atas tidak berfungsi, salin dan buka tautan berikut melalui browser:
                            </p>

                            <p style="margin:0; word-break:break-all; font-size:12px; line-height:1.7;">
                                <a href="{{ $url }}" style="color:#087B48; text-decoration:underline;">
                                    {{ $url }}
                                </a>
                            </p>

                            <p style="margin:30px 0 0; color:#64748b; font-size:13px; line-height:1.7;">
                                Salam hangat,<br>
                                <strong style="color:#06251D;">Tim FEST.TECH</strong>
                            </p>

                        </td>
                    </tr>

                    {{-- Footer --}}
                    <tr>
                        <td align="center" style="background-color:#06251D; padding:25px 20px;">

                            <p style="margin:0 0 8px; color:#34d399; font-size:12px; font-weight:bold; letter-spacing:2px;">
                                YOUR IDEAS. YOUR FUTURE.
                            </p>

                            <p style="margin:0; color:#cbd5e1; font-size:11px; line-height:1.8;">
                                Festival Teknologi<br>
                                Universitas Nahdlatul Ulama Indonesia
                            </p>

                            <p style="margin:15px 0 0; color:#94a3b8; font-size:10px;">
                                &copy; {{ date('Y') }} FEST.TECH. All rights reserved.
                            </p>

                            <p style="margin:8px 0 0; color:#64748b; font-size:10px;">
                                Email otomatis. Mohon tidak membalas pesan ini.
                            </p>

                        </td>
                    </tr>

                </table>

            </td>
        </tr>
    </table>

</body>
</html>
