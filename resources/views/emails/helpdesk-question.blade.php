<!DOCTYPE html>
<html lang="en">
<body style="font-family: Arial, sans-serif; background: #f2f5f6; padding: 24px; color: #003755;">
<div style="max-width: 520px; margin: 0 auto; background: #ffffff; padding: 24px; border-radius: 6px;">
    <h1 style="font-size: 22px;">New question for the helpdesk</h1>
    <p><strong>Topic:</strong> {{ $topic }}</p>
    <p><strong>From:</strong> {{ $name }} ({{ $email }})</p>
    {{-- pre-line: de enters uit het formulier blijven staan --}}
    <p style="white-space: pre-line; background: #f2f5f6; padding: 12px; border-radius: 6px;">{{ $question }}</p>
    <p style="color: #555;">Reply to this email to answer {{ $name }}.</p>
</div>
</body>
</html>
