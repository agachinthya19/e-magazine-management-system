<!DOCTYPE html>
<html>
<head>
    <meta charset="utf-8">
    <style>
        body { font-family: -apple-system, BlinkMacSystemFont, 'Segoe UI', Roboto, Helvetica, Arial, sans-serif; background-color: #f8f9fd; margin: 0; padding: 30px; color: #1e293b; }
        .card { background-color: #ffffff; border-radius: 20px; border: 1px solid #e2e8f0; max-width: 560px; margin: 0 auto; padding: 32px; box-shadow: 0 4px 6px -1px rgba(0, 0, 0, 0.05); }
        .badge { display: inline-block; padding: 5px 12px; border-radius: 9999px; font-weight: 700; font-size: 11px; text-transform: uppercase; letter-spacing: 0.5px; }
        .approved { background-color: #ecfdf5; color: #059669; border: 1px solid #a7f3d0; }
        .rejected { background-color: #fef2f2; color: #dc2626; border: 1px solid #fecaca; }
        .btn { display: inline-block; background-color: #5B63EE; color: #ffffff !important; padding: 12px 24px; text-decoration: none; border-radius: 12px; font-weight: 700; font-size: 13px; margin-top: 20px; }
        .feedback-box { background-color: #fff1f2; border-left: 4px solid #e11d48; padding: 14px; border-radius: 8px; font-style: italic; color: #9f1239; font-size: 13px; margin-top: 10px; }
    </style>
</head>
<body>
    <div class="card">
        <h2 style="margin-top: 0; font-size: 20px; color: #0f172a;">Hello, {{ $article->user->name ?? 'Author' }}!</h2>
        
        <p style="font-size: 14px; color: #64748b; line-height: 1.5;">
            There is a new update regarding your submission: <strong>"{{ $article->title }}"</strong>
        </p>

        @if($status === 'approved')
            <div style="margin: 16px 0;">
                <span class="badge approved">Approved & Published</span>
            </div>
            <p style="font-size: 13px; color: #334155; line-height: 1.6;">
                Great news! Your article has been reviewed and accepted by the editorial team. It is now published live under the <strong>{{ $article->category }}</strong> category.
            </p>
        @else
            <div style="margin: 16px 0;">
                <span class="badge rejected">Submission Rejected / Revision Required</span>
            </div>
            <p style="font-size: 13px; color: #334155; line-height: 1.6;">
                The editorial board has reviewed your submission and provided the following remarks:
            </p>
            <div class="feedback-box">
                "{{ $feedback }}"
            </div>
        @endif

        <div style="text-align: center; margin-top: 25px;">
            <a href="{{ url('/dashboard') }}" class="btn">Open Author Dashboard</a>
        </div>

        <p style="font-size: 11px; color: #94a3b8; text-align: center; margin-top: 30px; border-top: 1px solid #f1f5f9; padding-top: 15px;">
            &copy; {{ date('Y') }} Inkwell E-Magazine. All rights reserved.
        </p>
    </div>
</body>
</html>