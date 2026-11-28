<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Project inquiry</title>
</head>
<body style="margin:0;padding:0;background:#f6f7f9;font-family:Georgia,'Times New Roman',serif;color:#1a1a1a;">
    <table role="presentation" width="100%" cellspacing="0" cellpadding="0" style="background:#f6f7f9;padding:32px 12px;">
        <tr>
            <td align="center">
                <table role="presentation" width="100%" cellspacing="0" cellpadding="0" style="max-width:560px;background:#ffffff;border:1px solid #e8e8ec;border-radius:12px;padding:28px 28px 24px;">
                    <tr>
                        <td style="font-size:15px;line-height:1.6;">
                            <p style="margin:0 0 16px;font-size:13px;letter-spacing:0.04em;text-transform:uppercase;color:#6b6578;">
                                Portfolio inquiry
                            </p>
                            <p style="margin:0 0 18px;">
                                Hello Michael,
                            </p>
                            <p style="margin:0 0 18px;">
                                Someone reached out through the contact form on
                                <a href="{{ config('portfolio.site_url') }}" style="color:#1a1a1a;">{{ parse_url(config('portfolio.site_url'), PHP_URL_HOST) }}</a>.
                            </p>
                            <p style="margin:0 0 6px;"><strong>Name:</strong> {{ $senderName }}</p>
                            <p style="margin:0 0 18px;"><strong>Email:</strong> <a href="mailto:{{ $senderEmail }}" style="color:#1a1a1a;">{{ $senderEmail }}</a></p>
                            <p style="margin:0 0 8px;"><strong>Message:</strong></p>
                            <p style="margin:0 0 22px;padding:14px 16px;background:#f6f7f9;border-radius:8px;white-space:pre-wrap;">{{ $senderMessage }}</p>
                            <p style="margin:0;font-size:13px;color:#5c5668;">
                                Reply directly to this email to answer {{ $senderName }}.
                            </p>
                        </td>
                    </tr>
                </table>
            </td>
        </tr>
    </table>
</body>
</html>
