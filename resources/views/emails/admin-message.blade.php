@php
    $appName = $appName ?? 'MirexBroker';
    $subject = $subject ?? 'A message from '.$appName;
    $body = $body ?? '';
    $recipientName = $recipientName ?? null;
    $recipientEmail = $recipientEmail ?? null;
    $isGeneral = (bool) ($isGeneral ?? false);
    $signatureName = $signatureName ?? $senderName ?? $appName.' Team';
    $signatureTitle = $signatureTitle ?? null;
    $signatureEmail = $signatureEmail ?? null;
    $senderName = $senderName ?? $signatureName;
    $actionUrl = $actionUrl ?? null;
    $actionText = $actionText ?? 'Open your account';
    $supportUrl = $supportUrl ?? route('page.show', 'support');
    $greeting = $isGeneral ? 'Hello MirexBroker community,' : 'Hello '.($recipientName ?: 'there').',';
    $audienceNote = $isGeneral
        ? 'This announcement was sent to all MirexBroker users.'
        : 'This message was sent personally to '.($recipientName ?: 'you').'.';
@endphp
<!doctype html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="x-apple-disable-message-reformatting">
    <title>{{ $subject }}</title>
</head>
<body style="margin:0; padding:0; width:100%; background-color:#f7f7f7; font-family:'Source Sans 3',Arial,Helvetica,sans-serif; color:#1a1a1a;">
    <div style="display:none; max-width:0; max-height:0; overflow:hidden; opacity:0;">{{ $subject }}</div>
    <table role="presentation" width="100%" cellpadding="0" cellspacing="0" border="0" style="width:100%; background-color:#f7f7f7;">
        <tr>
            <td align="center" style="padding:32px 16px;">
                <table role="presentation" width="600" cellpadding="0" cellspacing="0" border="0" style="width:100%; max-width:600px; background-color:#ffffff; border:1px solid #e5e5e5; border-radius:10px; overflow:hidden;">
                    <tr>
                        <td style="padding:24px 32px; border-bottom:3px solid #d1111c; background-color:#ffffff;">
                            <table role="presentation" cellpadding="0" cellspacing="0" border="0" style="width:100%;">
                                <tr>
                                    <td style="vertical-align:middle; width:44px; padding-right:12px;">
                                        <img src="{{ url('images/logo.svg') }}" alt="" width="36" height="36" style="display:block; width:36px; height:36px; border:0;">
                                    </td>
                                    <td style="vertical-align:middle; font-size:22px; font-weight:700; letter-spacing:-0.3px; color:#1a1a1a;">{{ $appName }}</td>
                                    <td align="right" style="vertical-align:middle; font-size:12px; font-weight:700; text-transform:uppercase; letter-spacing:0.6px; color:#b50e18;">
                                        {{ $isGeneral ? 'Announcement' : 'Personal message' }}
                                    </td>
                                </tr>
                            </table>
                        </td>
                    </tr>
                    <tr>
                        <td style="padding:36px 32px 12px;">
                            <h1 style="margin:0 0 20px; font-size:24px; line-height:1.3; font-weight:700; color:#1a1a1a;">{{ $subject }}</h1>
                            <p style="margin:0 0 16px; font-size:16px; line-height:1.6; color:#1a1a1a;">{{ $greeting }}</p>
                            <div style="font-size:15px; line-height:1.75; color:#444444;">{!! nl2br(e($body)) !!}</div>
                        </td>
                    </tr>
                    @if($actionUrl)
                        <tr>
                            <td style="padding:12px 32px 8px;">
                                <table role="presentation" cellpadding="0" cellspacing="0" border="0">
                                    <tr>
                                        <td style="border-radius:6px; background-color:#d1111c;">
                                            <a href="{{ $actionUrl }}" target="_blank" style="display:inline-block; padding:12px 22px; border-radius:6px; background-color:#d1111c; color:#ffffff; font-size:14px; font-weight:700; text-decoration:none;">{{ $actionText }}</a>
                                        </td>
                                    </tr>
                                </table>
                            </td>
                        </tr>
                    @endif
                    <tr>
                        <td style="padding:24px 32px 32px;">
                            <table role="presentation" cellpadding="0" cellspacing="0" border="0" style="width:100%;">
                                <tr>
                                    <td style="width:3px; background-color:#d1111c; font-size:0; line-height:0;">&nbsp;</td>
                                    <td style="padding-left:16px; font-size:15px; line-height:1.6; color:#444444;">
                                        <p style="margin:0 0 4px; font-weight:700; color:#1a1a1a;">{{ $signatureName }}</p>
                                        @if($signatureTitle)<p style="margin:0 0 4px; color:#666666;">{{ $signatureTitle }}</p>@endif
                                        @if($signatureEmail)<p style="margin:0; color:#666666;"><a href="mailto:{{ $signatureEmail }}" style="color:#d1111c; text-decoration:underline;">{{ $signatureEmail }}</a></p>@endif
                                        <p style="margin:12px 0 0;"><img src="{{ url('images/logo.svg') }}" alt="{{ $appName }} logo" width="96" style="display:block; width:96px; height:auto; border:0;"></p>
                                    </td>
                                </tr>
                            </table>
                        </td>
                    </tr>
                    <tr>
                        <td style="padding:20px 32px; border-top:1px solid #e5e5e5; background-color:#f7f7f7;">
                            <p style="margin:0 0 8px; font-size:12px; line-height:1.6; color:#666666;">{{ $audienceNote }}</p>
                            @if(! $isGeneral && $recipientEmail)
                                <p style="margin:0 0 8px; font-size:12px; line-height:1.6; color:#666666;">Recipient: {{ $recipientEmail }}</p>
                            @endif
                            <p style="margin:0; font-size:12px; line-height:1.6; color:#666666;">
                                Need help? <a href="{{ $supportUrl }}" style="color:#d1111c; text-decoration:underline;">Visit the support center</a>.
                            </p>
                            <p style="margin:12px 0 0; font-size:12px; line-height:1.6; color:#888888;">© {{ date('Y') }} {{ $appName }}. All rights reserved.</p>
                        </td>
                    </tr>
                </table>
            </td>
        </tr>
    </table>
</body>
</html>
