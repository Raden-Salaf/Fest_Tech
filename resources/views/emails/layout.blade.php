<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="color-scheme" content="light">
    <title>@yield('title', 'Festival Teknologi UNUSIA')</title>

    <style>
        /* Penyesuaian tampilan untuk perangkat mobile. */
        @media only screen and (max-width: 600px) {
            .email-container {
                width: 100% !important;
            }

            .email-content {
                padding: 28px 22px !important;
            }

            .email-header {
                padding: 26px 22px !important;
            }

            .email-footer {
                padding: 24px 22px !important;
            }

            .email-title {
                font-size: 23px !important;
            }
        }
    </style>
</head>

<body style="
    margin: 0;
    padding: 0;
    background-color: #f1f5f3;
    font-family: Arial, Helvetica, sans-serif;
    color: #26352e;
">

    {{-- Preheader: ringkasan singkat di samping subjek email. --}}
    <div style="
        display: none;
        max-height: 0;
        overflow: hidden;
        opacity: 0;
        color: transparent;
    ">
        @yield('preheader', 'Informasi resmi dari Festival Teknologi UNUSIA.')
    </div>

    <table role="presentation" width="100%" cellspacing="0" cellpadding="0"
        border="0" style="background-color: #f1f5f3; padding: 35px 12px;">

        <tr>
            <td align="center">

                <table role="presentation"
                    class="email-container"
                    width="600"
                    cellspacing="0"
                    cellpadding="0"
                    border="0"
                    style="
                        width: 100%;
                        max-width: 600px;
                        background-color: #ffffff;
                        border-radius: 14px;
                        overflow: hidden;
                    ">

                    {{-- Header identitas Festival Teknologi. --}}
                    <tr>
                        <td class="email-header" style="
                            padding: 32px 42px;
                            background-color: #06251d;
                            border-bottom: 4px solid #10b981;
                        ">

                            <table role="presentation" width="100%" cellspacing="0" cellpadding="0">
                                <tr>
                                    <td>
                                        <p style="
                                            margin: 0;
                                            color: #6ee7b7;
                                            font-size: 11px;
                                            font-weight: bold;
                                            letter-spacing: 3px;
                                        ">
                                            FESTIVAL TEKNOLOGI
                                        </p>

                                        <h1 style="
                                            margin: 7px 0 0;
                                            color: #ffffff;
                                            font-size: 27px;
                                            line-height: 1.2;
                                            letter-spacing: 1px;
                                        ">
                                            FEST<span style="color: #34d399;">.</span>TECH
                                        </h1>

                                        <p style="
                                            margin: 7px 0 0;
                                            color: #a7c7ba;
                                            font-size: 12px;
                                        ">
                                            UNIVERSITAS NAHDLATUL ULAMA INDONESIA
                                        </p>
                                    </td>
                                </tr>
                            </table>

                        </td>
                    </tr>

                    {{-- Konten utama setiap jenis email. --}}
                    <tr>
                        <td class="email-content" style="
                            padding: 38px 42px 34px;
                            background-color: #ffffff;
                        ">

                            @hasSection('status')
                                <div style="margin-bottom: 22px;">
                                    @yield('status')
                                </div>
                            @endif

                            <h2 class="email-title" style="
                                margin: 0 0 18px;
                                color: #123b2d;
                                font-size: 26px;
                                line-height: 1.35;
                            ">
                                @yield('heading', 'Halo!')
                            </h2>

                            <div style="
                                color: #52635a;
                                font-size: 14px;
                                line-height: 1.8;
                            ">
                                @yield('content')
                            </div>

                            {{-- Tombol aksi jika email memilikinya. --}}
                            @hasSection('action_url')
                                <table role="presentation" cellspacing="0" cellpadding="0"
                                    border="0" style="margin-top: 28px; margin-bottom: 26px;">
                                    <tr>
                                        <td align="center" style="
                                            background-color: #047857;
                                            border-radius: 7px;
                                        ">
                                            <a href="@yield('action_url')"
                                                style="
                                                    display: inline-block;
                                                    padding: 14px 25px;
                                                    color: #ffffff;
                                                    font-size: 14px;
                                                    font-weight: bold;
                                                    text-decoration: none;
                                                ">
                                                @yield('action_label', 'Lihat Informasi')
                                            </a>
                                        </td>
                                    </tr>
                                </table>
                            @endif

                            {{-- Informasi tambahan jika diperlukan. --}}
                            @hasSection('additional')
                                <div style="
                                    margin-top: 25px;
                                    padding: 17px 19px;
                                    background-color: #f0fdf4;
                                    border-left: 4px solid #10b981;
                                    border-radius: 5px;
                                    color: #365548;
                                    font-size: 13px;
                                    line-height: 1.7;
                                ">
                                    @yield('additional')
                                </div>
                            @endif

                            <p style="
                                margin: 30px 0 0;
                                color: #52635a;
                                font-size: 14px;
                                line-height: 1.8;
                            ">
                                Salam hangat,<br>
                                <strong style="color: #123b2d;">
                                    Panitia Festival Teknologi UNUSIA
                                </strong>
                            </p>

                        </td>
                    </tr>

                    {{-- Footer resmi. --}}
                    <tr>
                        <td class="email-footer" style="
                            padding: 27px 42px;
                            background-color: #f7faf8;
                            border-top: 1px solid #e5eee8;
                        ">

                            <p style="
                                margin: 0 0 8px;
                                color: #123b2d;
                                font-size: 13px;
                                font-weight: bold;
                            ">
                                FEST.TECH — Festival Teknologi UNUSIA
                            </p>

                            <p style="
                                margin: 0;
                                color: #829087;
                                font-size: 11px;
                                line-height: 1.7;
                            ">
                                Email ini dikirim secara otomatis oleh sistem
                                Festival Teknologi UNUSIA.
                                Mohon tidak membalas email ini secara langsung
                                kecuali terdapat instruksi dari panitia.
                            </p>

                            <p style="
                                margin: 17px 0 0;
                                color: #a0aaa4;
                                font-size: 10px;
                            ">
                                &copy; {{ date('Y') }} Festival Teknologi UNUSIA.
                                All rights reserved.
                            </p>

                        </td>
                    </tr>

                </table>

            </td>
        </tr>
    </table>

</body>
</html>
