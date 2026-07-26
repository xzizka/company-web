<!DOCTYPE html>
<html>
<head><meta charset="utf-8"></head>
<body style="font-family: system-ui, sans-serif; max-width: 600px; margin: 0 auto; padding: 20px;">
    <div style="background: #0F172A; padding: 20px; border-radius: 8px; margin-bottom: 20px;">
        <h1 style="color: #06B6D4; margin: 0; font-size: 20px;">New Contact Message</h1>
    </div>
    <div style="background: #f8fafc; padding: 20px; border-radius: 8px; border: 1px solid #e2e8f0;">
        <p><strong>Name:</strong> {{ $message->name }}</p>
        <p><strong>Email:</strong> {{ $message->email }}</p>
        @if($message->subject)
            <p><strong>Subject:</strong> {{ $message->subject }}</p>
        @endif
        <p><strong>Message:</strong></p>
        <div style="background: white; padding: 15px; border-radius: 6px; border: 1px solid #e2e8f0; margin-top: 8px;">
            {!! nl2br(e($message->message)) !!}
        </div>
        <p style="color: #64748b; font-size: 12px; margin-top: 20px;">Received: {{ $message->created_at->format('F j, Y g:i A') }}</p>
    </div>
</body>
</html>
