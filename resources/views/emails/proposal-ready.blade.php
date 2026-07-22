<!DOCTYPE html>
<html>
<body style="font-family: Arial, sans-serif; color: #333;">
    <h2>Hi {{ $lead->name ?? 'there' }},</h2>

    <p>Thanks for sharing the details of your {{ $lead->project_type }} project with us.
    We've put together a proposal based on what you described, attached as a PDF.</p>

    <p><strong>Estimated total: ${{ number_format($proposal->total_estimate, 2) }}</strong></p>

    <p>Take a look and reply to this email with any questions — we're happy to adjust
    scope or timeline based on your feedback.</p>

    <p>Looking forward to working with you.<br>
    Web Genius Zone</p>
</body>
</html>