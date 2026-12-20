<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>@yield('judul')</title>
</head>
<body style="margin:0; padding:0; background:#f3f4f6; font-family:Arial, Helvetica, sans-serif; color:#1f2937;">
<table width="100%" cellpadding="0" cellspacing="0" style="background:#f3f4f6; padding:24px 0;">
    <tr>
        <td align="center">
            <table width="600" cellpadding="0" cellspacing="0" style="max-width:600px; width:100%; background:#ffffff; border-radius:8px;">
                <tr>
                    <td style="background:#1F3864; color:#ffffff; padding:20px 28px; font-size:20px; font-weight:bold; border-radius:8px 8px 0 0;">
                        {{ config('app.name') }}
                    </td>
                </tr>
                <tr>
                    <td style="padding:28px;">
                        @yield('isi')
                    </td>
                </tr>
                <tr>
                    <td style="padding:16px 28px; font-size:12px; color:#6b7280; border-top:1px solid #e5e7eb;">
                        Email ini dikirim otomatis karena Anda berbelanja di {{ config('app.name') }}.
                        Balas email ini bila ada pertanyaan tentang pesanan Anda.
                    </td>
                </tr>
            </table>
        </td>
    </tr>
</table>
</body>
</html>
