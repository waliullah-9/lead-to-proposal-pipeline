<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>Web Genius Zone — Get a Free Proposal</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])

</div>
    <style>
        body {
            margin: 0;
            min-height: 100vh;
            background:
                radial-gradient(circle at 20% 20%, rgba(37, 99, 235, 0.15), transparent 40%),
                radial-gradient(circle at 80% 70%, rgba(59, 130, 246, 0.1), transparent 40%),
                #0a0a0c;
            font-family: 'Segoe UI', Arial, sans-serif;
            padding: 60px 20px;
            box-sizing: border-box;
        }

        .hero {
            text-align: center;
            max-width: 600px;
            margin: 0 auto 10px auto;
        }

        .hero .badge {
            display: inline-block;
            background: rgba(37, 99, 235, 0.15);
            border: 1px solid rgba(37, 99, 235, 0.3);
            color: #60a5fa;
            font-size: 12px;
            font-weight: 600;
            padding: 6px 14px;
            border-radius: 20px;
            letter-spacing: 0.5px;
            text-transform: uppercase;
            margin-bottom: 18px;
        }

        .hero h1 {
            color: #f5f5f7;
            font-size: 34px;
            font-weight: 700;
            margin: 0 0 14px 0;
            line-height: 1.3;
        }

        .hero p {
            color: #9ca3af;
            font-size: 16px;
            line-height: 1.6;
            margin: 0 auto;
            max-width: 460px;
        }

        .footer-note {
            text-align: center;
            color: #555;
            font-size: 12px;
            margin-top: 24px;
        }
    </style>
</head>
<body>
    <div class="hero">
     

        <div class="badge">AI-Powered Intake</div>
        <h1>Let's scope your project</h1>
        <p>Answer a few quick questions and get a custom, itemized proposal delivered straight to your inbox — no back-and-forth required.</p>
    </div>

    <x-chat-widget />

    <p class="footer-note">Web Genius Zone &middot; Trusted by clients across the UK &amp; Gulf region</p>
</body>
</html>