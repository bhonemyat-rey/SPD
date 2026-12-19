<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <title>Portfolio Contact Inquiry</title>
</head>
<body style="margin:0;padding:32px;background-color:#111111;color:#F5F5F0;font-family:Inter,system-ui,-apple-system,sans-serif;line-height:1.6;">
    <div style="max-width:640px;margin:0 auto;background-color:#1A1A1A;border:1px solid #333333;padding:32px;">
        <p style="margin:0 0 12px 0;font-size:12px;letter-spacing:0.16em;text-transform:uppercase;color:#C6FF4D;">
            Portfolio Contact Form
        </p>
        <h1 style="margin:0 0 24px 0;font-size:24px;font-weight:600;color:#F5F5F0;">
            {{ $inquirySubject }}
        </h1>

        <table style="width:100%;border-collapse:collapse;margin-bottom:24px;border-top:1px solid #333333;border-bottom:1px solid #333333;">
            <tr>
                <td style="padding:12px 0;color:#A3A3A3;font-size:13px;width:120px;">From</td>
                <td style="padding:12px 0;color:#F5F5F0;font-size:14px;">{{ $senderName }}</td>
            </tr>
            <tr>
                <td style="padding:12px 0;color:#A3A3A3;font-size:13px;">Reply-To</td>
                <td style="padding:12px 0;color:#F5F5F0;font-size:14px;">{{ $senderEmail }}</td>
            </tr>
        </table>

        <div style="font-size:15px;color:#F5F5F0;white-space:pre-line;">{{ $inquiryMessage }}</div>
    </div>
</body>
</html>
