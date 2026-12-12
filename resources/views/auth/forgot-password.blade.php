<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Reset Password - Inkwell</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css" rel="stylesheet">
</head>
<body class="bg-[#F8F9FD] min-h-screen flex items-center justify-center p-6 antialiased font-sans">

    <div class="bg-white w-full max-w-md p-8 rounded-3xl border border-gray-100 shadow-xl space-y-6">
        
        <div class="text-center space-y-1">
            <h2 class="text-2xl font-bold text-slate-900">Reset Password</h2>
            <p class="text-xs text-slate-400">Enter your account email and create a new password.</p>
        </div>

        @if(session('status'))
            <div class="bg-emerald-50 border border-emerald-200 text-emerald-700 text-xs p-3 rounded-xl flex items-center space-x-2">
                <i class="fa-solid fa-circle-check"></i>
                <span>{{ session('status') }}</span>
            </div>
        @endif

        @if($errors->any())
            <div class="bg-red-50 border border-red-200 text-red-600 text-xs p-3 rounded-xl space-y-1">
                @foreach($errors->all() as $error)
                    <p><i class="fa-solid fa-circle-exclamation mr-1"></i> {{ $error }}</p>
                @endforeach
            </div>
        @endif

        <form action="{{ route('password.update.forgot') }}" method="POST" class="space-y-4">
            @csrf

            <div>
                <label class="block text-xs font-semibold text-slate-700 mb-1">Account Email</label>
                <input type="email" name="email" required placeholder="name@example.com" class="w-full px-4 py-2.5 rounded-xl border border-gray-200 text-sm focus:outline-none focus:border-indigo-500">
            </div>

            <!-- New Password Input -->
            <div>
                <label class="block text-xs font-semibold text-slate-700 mb-1">New Password</label>
                <div class="relative">
                    <input type="password" id="newPassInput" name="password" required placeholder="••••••••" class="w-full px-4 py-2.5 pr-10 rounded-xl border border-gray-200 text-sm focus:outline-none focus:border-indigo-500">
                    <button type="button" onclick="togglePasswordVisibility('newPassInput', 'newPassEyeIcon')" class="absolute right-3 top-1/2 -translate-y-1/2 text-slate-400 hover:text-slate-600 focus:outline-none">
                        <i id="newPassEyeIcon" class="fa-solid fa-eye"></i>
                    </button>
                </div>
            </div>

            <!-- Confirm Password Input -->
            <div>
                <label class="block text-xs font-semibold text-slate-700 mb-1">Confirm New Password</label>
                <div class="relative">
                    <input type="password" id="confirmPassInput" name="password_confirmation" required placeholder="••••••••" class="w-full px-4 py-2.5 pr-10 rounded-xl border border-gray-200 text-sm focus:outline-none focus:border-indigo-500">
                    <button type="button" onclick="togglePasswordVisibility('confirmPassInput', 'confirmPassEyeIcon')" class="absolute right-3 top-1/2 -translate-y-1/2 text-slate-400 hover:text-slate-600 focus:outline-none">
                        <i id="confirmPassEyeIcon" class="fa-solid fa-eye"></i>
                    </button>
                </div>
            </div>

            <button type="submit" class="w-full bg-[#5B63EE] hover:bg-[#4B52DC] text-white font-medium py-3 rounded-xl text-sm transition shadow-md">
                Update Password
            </button>
        </form>

        <div class="text-center text-xs text-slate-400">
            <a href="{{ route('login') }}" class="text-[#5B63EE] font-semibold hover:underline">
                <i class="fa-solid fa-arrow-left mr-1"></i> Back to Login
            </a>
        </div>

    </div>

    <script>
        function togglePasswordVisibility(inputId, iconId) {
            const input = document.getElementById(inputId);
            const icon = document.getElementById(iconId);

            if (input.type === 'password') {
                input.type = 'text';
                icon.classList.remove('fa-eye');
                icon.classList.add('fa-eye-slash');
            } else {
                input.type = 'password';
                icon.classList.remove('fa-eye-slash');
                icon.classList.add('fa-eye');
            }
        }
    </script>

</body>
</html>