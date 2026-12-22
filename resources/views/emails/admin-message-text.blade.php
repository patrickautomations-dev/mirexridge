@php
    $appName = $appName ?? 'MirexBroker';
    $subject = $subject ?? 'A message from '.$appName;
    $body = $body ?? '';
    $recipientName = $recipientName ?? null;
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
{{ $subject }}

{{ $greeting }}

{{ $body }}
@if($actionUrl)
{{ $actionText }}: {{ $actionUrl }}
@endif
{{ $signatureName }}
@if($signatureTitle)
{{ $signatureTitle }}
@endif
@if($signatureEmail)
{{ $signatureEmail }}
@endif
{{ $appName }}

{{ $audienceNote }}
Need help? Visit the support center: {{ $supportUrl }}

© {{ date('Y') }} {{ $appName }}. All rights reserved.
