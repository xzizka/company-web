<!DOCTYPE html>
<html>
<head><meta charset="utf-8"></head>
<body style="font-family: system-ui, sans-serif; max-width: 600px; margin: 0 auto; padding: 20px;">
    <div style="background: #0F172A; padding: 20px; border-radius: 8px; margin-bottom: 20px;">
        <h1 style="color: #06B6D4; margin: 0; font-size: 20px;">New Job Application</h1>
    </div>
    <div style="background: #f8fafc; padding: 20px; border-radius: 8px; border: 1px solid #e2e8f0;">
        <p><strong>Position:</strong> {{ $position }}</p>
        <p><strong>Applicant:</strong> {{ $applicantName }}</p>
        <p><strong>Email:</strong> {{ $applicantEmail }}</p>
        @if($resumePath)
            <p><strong>Resume:</strong> {{ $resumePath }}</p>
        @endif
    </div>
</body>
</html>
