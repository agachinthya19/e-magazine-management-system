<!DOCTYPE html>
<html>
<body style="font-family: sans-serif; background-color: #f8f9fd; padding: 30px;">
    <div style="background: white; padding: 30px; border-radius: 16px; max-width: 500px; margin: auto;">
        <h2 style="color: #5B63EE;">Welcome to Inkwell, {{ $user->name }}!</h2>
        <p>Your account has been created successfully with the role: <strong>{{ $user->role }}</strong>.</p>
        <p>You can now read published special editions, explore student stories, and participate in our literary community.</p>
        <a href="{{ url('/dashboard') }}" style="display:inline-block; background:#5B63EE; color:white; padding:10px 20px; border-radius:8px; text-decoration:none; font-weight:bold;">Go to Dashboard</a>
    </div>
</body>
</html>