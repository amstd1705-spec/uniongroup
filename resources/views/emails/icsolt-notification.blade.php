<!doctype html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>{{ $mailSubject }}</title>
</head>
<body style="margin:0;padding:0;background-color:#F4F6F9;font-family:-apple-system,BlinkMacSystemFont,'Segoe UI',Roboto,Helvetica,Arial,sans-serif;color:#1F2937;">
    <table role="presentation" width="100%" cellspacing="0" cellpadding="0" style="background-color:#F4F6F9;padding:32px 16px;">
        <tr>
            <td align="center">
                <table role="presentation" width="100%" cellspacing="0" cellpadding="0" style="max-width:600px;background-color:#FFFFFF;border:1px solid #E2E8F0;border-radius:8px;overflow:hidden;">
                    <tr>
                        <td style="height:4px;background-color:#0B2D6B;font-size:0;line-height:0;">&nbsp;</td>
                    </tr>
                    <tr>
                        <td style="padding:26px 32px 18px;border-bottom:1px solid #EDF2F7;">
                            <div style="font-size:11px;font-weight:700;letter-spacing:0.08em;text-transform:uppercase;color:#B4830E;margin-bottom:6px;">
                                {{ $kicker }}
                            </div>
                            <h1 style="margin:0;font-size:21px;line-height:1.3;font-weight:700;color:#0B2D6B;">
                                {{ $heading }}
                            </h1>
                        </td>
                    </tr>
                    <tr>
                        <td style="padding:24px 32px;">
                            <p style="margin:0 0 14px;font-size:15px;line-height:1.6;color:#111827;font-weight:600;">
                                {{ $greeting }}
                            </p>

                            @foreach ($paragraphs as $paragraph)
                                <p style="margin:0 0 14px;font-size:14.5px;line-height:1.65;color:#374151;">
                                    {{ $paragraph }}
                                </p>
                            @endforeach

                            @if (! empty($details))
                                <table role="presentation" width="100%" cellspacing="0" cellpadding="0" style="margin:20px 0;border:1px solid #E5E7EB;border-radius:6px;background-color:#F9FAFB;">
                                    @foreach ($details as $label => $value)
                                        <tr>
                                            <td style="padding:10px 14px;border-bottom:1px solid #E5E7EB;font-size:13px;font-weight:600;color:#4B5563;width:36%;vertical-align:top;">
                                                {{ $label }}
                                            </td>
                                            <td style="padding:10px 14px;border-bottom:1px solid #E5E7EB;font-size:13.5px;color:#111827;vertical-align:top;word-break:break-word;">
                                                {{ $value }}
                                            </td>
                                        </tr>
                                    @endforeach
                                </table>
                            @endif

                            @if ($actionLabel && $actionUrl)
                                <div style="margin:24px 0 8px;">
                                    <a href="{{ $actionUrl }}" style="display:inline-block;padding:11px 22px;background-color:#0B2D6B;color:#FFFFFF;font-size:14px;font-weight:600;text-decoration:none;border-radius:6px;">
                                        {{ $actionLabel }}
                                    </a>
                                </div>
                            @endif

                            @if ($footnote)
                                <p style="margin:18px 0 0;font-size:12.5px;line-height:1.6;color:#6B7280;">
                                    {{ $footnote }}
                                </p>
                            @endif
                        </td>
                    </tr>
                    <tr>
                        <td style="padding:16px 32px;background-color:#F8FAFC;border-top:1px solid #EDF2F7;font-size:12px;line-height:1.5;color:#6B7280;">
                            <strong style="color:#0B2D6B;">ICSoLT 2027 Secretariat</strong> &middot; International Conference on Social Sciences, Language, and Tourism<br>
                            Bali, Indonesia &middot; {{ \App\Models\SiteSetting::getValue('contact_email', 'secretariat@icsolt-conference.org') }}
                        </td>
                    </tr>
                </table>
            </td>
        </tr>
    </table>
</body>
</html>
