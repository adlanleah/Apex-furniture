# Reset your Apex Furniture password

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Reset your Apex password</title>
</head>
<body style="margin:0;padding:30px 15px;background:#fff8ef;font-family:Arial,Helvetica,sans-serif;color:#2a2340;">
    <div style="max-width:560px;margin:30px auto;background:#ffffff;border-radius:16px;overflow:hidden;border:1px solid #eee4d5;">
        <div style="padding:30px;text-align:center;background:#1b1646;color:#ffffff;">
            <div style="font-size:28px;font-weight:800;letter-spacing:6px;">APEX</div>
            <div style="font-size:11px;letter-spacing:1.5px;margin-top:5px;color:#f5d8c4;">
                CUSTOM FURNITURE &amp; COMMERCIAL INTERIORS LTD
            </div>
        </div>

        <div style="padding:38px 32px;">
            <h1 style="font-size:25px;color:#1b1646;margin:0 0 18px;">
                Hello {{ $name }},
            </h1>

            <p style="font-size:15px;line-height:1.7;color:#5b5370;">
                An account has been created for you on the Apex Furniture platform.
                To get started, choose a secure password using the button below.
            </p>

            <div style="text-align:center;margin:32px 0;">
                <a href="{{ $url }}"
                   style="display:inline-block;padding:15px 28px;background:#ff8a3c;color:#2a1200;text-decoration:none;border-radius:10px;font-weight:700;">
                    Set Your Password
                </a>
            </div>

            <p style="font-size:14px;line-height:1.7;color:#5b5370;">
                This link expires in {{ $expire }} minutes. If you did not expect
                this account invitation, you can safely ignore this email.
            </p>

            <p style="font-size:13px;line-height:1.7;color:#7a7090;">
                If the button does not work, copy and paste this URL into your browser:
            </p>

            <p style="font-size:12px;line-height:1.6;word-break:break-all;">
                <a href="{{ $url }}" style="color:#6d28d9;">{{ $url }}</a>
            </p>
        </div>

        <div style="padding:20px 30px;text-align:center;background:#faf5ee;color:#8b8198;font-size:12px;">
            &copy; {{ date('Y') }} Apex Custom Furniture &amp; Commercial Interiors Ltd.
            <br>All rights reserved.
        </div>
    </div>
</body>
</html>