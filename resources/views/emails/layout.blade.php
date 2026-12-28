{{-- Simple tables and inline styles, because mail programs ignore most modern CSS. --}}
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="color-scheme" content="light">
    <title>@yield('title')</title>
</head>
<body style="margin:0;padding:0;background:#f1f5f9;color:#334155;font-family:-apple-system,'Segoe UI',Roboto,Arial,sans-serif;font-size:16px;line-height:1.6;">
    <div style="display:none;max-height:0;overflow:hidden;">@yield('preview')</div>
    <table role="presentation" width="100%" cellpadding="0" cellspacing="0" style="background:#f1f5f9;">
        <tr>
            <td align="center" style="padding:24px 12px;">
                <table role="presentation" width="100%" cellpadding="0" cellspacing="0" style="max-width:600px;background:#ffffff;border:1px solid #e2e8f0;border-radius:12px;">
                    <tr>
                        <td style="padding:20px 28px;border-bottom:1px solid #e2e8f0;font-size:18px;font-weight:700;color:#0b1f3a;">
                            {{-- The name shows instead when the mail program blocks pictures. --}}
                            @if (config('company.name') === config('company.logo_name'))
                                <img src="{{ asset('images/logo-email.png') }}" alt="{{ config('company.name') }}" width="240" style="display:block;border:0;max-width:100%;height:auto;">
                            @else
                                {{ config('company.name') }}
                            @endif
                        </td>
                    </tr>
                    <tr>
                        <td style="padding:28px;">
                            <h1 style="margin:0 0 16px;font-size:22px;line-height:1.3;color:#0b1f3a;">@yield('title')</h1>
                            @yield('content')
                        </td>
                    </tr>
                    <tr>
                        <td style="padding:18px 28px;border-top:1px solid #e2e8f0;font-size:13px;color:#64748b;">@yield('footer', config('company.name').' · '.config('company.phone').' · '.config('company.email'))</td>
                    </tr>
                </table>
            </td>
        </tr>
    </table>
</body>
</html>
