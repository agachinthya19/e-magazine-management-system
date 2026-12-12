<!DOCTYPE html>
<html>
<head>
    <meta charset="utf-8">
    <title>Inkwell Notification</title>
</head>
<body style="font-family: -apple-system, BlinkMacSystemFont, 'Segoe UI', Roboto, Helvetica, Arial, sans-serif; background-color: #f8fafc; margin: 0; padding: 30px;">
    <div style="max-width: 560px; margin: 0 auto; background-color: #ffffff; border: 1px solid #e2e8f0; border-radius: 16px; padding: 32px; box-shadow: 0 4px 6px -1px rgba(0, 0, 0, 0.05);">
        
        <!-- Header -->
        <div style="margin-bottom: 24px; text-align: center;">
            <h1 style="color: #4f46e5; margin: 0; font-size: 24px; font-weight: 800;">Inkwell E-Magazine</h1>
            <p style="color: #94a3b8; font-size: 11px; margin-top: 4px; text-transform: uppercase; letter-spacing: 1px; font-weight: 700;">Campus Publishing Platform</p>
        </div>

        <!-- Greeting & Content -->
        <h2 style="color: #0f172a; font-size: 18px; font-weight: 700; margin-bottom: 12px;">Hello, {{ $user->name }}!</h2>
        
        @if($activityType === 'registration')
            <p style="color: #475569; font-size: 14px; line-height: 1.6; margin-bottom: 16px;">
                Your account has been successfully created on <strong>Inkwell E-Magazine</strong> as a <strong>{{ $user->role ?? 'Campus Reader' }}</strong>.
            </p>
            <p style="color: #475569; font-size: 14px; line-height: 1.6; margin-bottom: 24px;">
                You can now browse exclusive thematic editions, explore student-written stories and essays, or submit your own creative writing.
            </p>
        @else
            <p style="color: #475569; font-size: 14px; line-height: 1.6; margin-bottom: 16px;">
                You have successfully signed in to your Inkwell account on <strong>{{ now()->format('M d, Y \a\t h:i A') }}</strong>.
            </p>
            <p style="color: #475569; font-size: 14px; line-height: 1.6; margin-bottom: 24px;">
                If you did not initiate this login session, please reset your password immediately from your profile settings.
            </p>
        @endif

        <!-- Action Button -->
        <div style="text-align: center; margin-bottom: 28px;">
            <a href="{{ route('dashboard') }}" style="background-color: #4f46e5; color: #ffffff; text-decoration: none; padding: 12px 24px; border-radius: 10px; font-size: 13px; font-weight: 700; display: inline-block;">
                Go to Dashboard &rarr;
            </a>
        </div>

        <hr style="border: none; border-top: 1px solid #f1f5f9; margin-bottom: 20px;">

        <!-- Footer -->
        <p style="color: #94a3b8; font-size: 11px; text-align: center; margin: 0;">
            Registered Email: <strong>{{ $user->email }}</strong><br>
            &copy; {{ date('Y') }} Inkwell E-Magazine. All rights reserved.
        </p>
    </div>
</body>
</html>