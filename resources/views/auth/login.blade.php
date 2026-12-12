<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Authentication - Inkwell E-Magazine</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css" rel="stylesheet">
</head>
<body class="bg-[#F8F9FD] text-slate-800 font-sans antialiased min-h-screen flex flex-col justify-between">

    <!-- Top Minimal Navigation -->
    <header class="bg-white/80 backdrop-blur-md sticky top-0 z-50 border-b border-gray-100 shadow-sm">
        <div class="max-w-7xl mx-auto px-6 py-4 flex items-center justify-between">
            <a href="{{ route('home') }}" class="flex items-center space-x-3 group">
                <div class="w-10 h-10 bg-gradient-to-tr from-indigo-600 to-purple-500 rounded-2xl flex items-center justify-center text-white shadow-md shadow-indigo-500/20 group-hover:scale-105 transition">
                    <i class="fa-solid fa-feather-pointed"></i>
                </div>
                <div>
                    <h1 class="font-black text-slate-900 text-base leading-none tracking-tight">Inkwell</h1>
                    <span class="text-[10px] tracking-widest text-indigo-500 font-bold uppercase">E-MAGAZINE</span>
                </div>
            </a>

            <a href="{{ route('home') }}" class="text-xs font-bold text-slate-600 hover:text-indigo-600 transition flex items-center gap-1.5">
                <i class="fa-solid fa-arrow-left"></i> Back to Homepage
            </a>
        </div>
    </header>

    <!-- Main Auth Card Container -->
    <main class="max-w-md w-full mx-auto px-6 py-12 flex-grow flex flex-col justify-center">

        <!-- Status Alerts -->
        @if(session('status'))
            <div class="mb-6 bg-emerald-50 border border-emerald-200 text-emerald-800 text-xs p-4 rounded-2xl flex items-center space-x-2.5 shadow-sm">
                <i class="fa-solid fa-circle-check text-emerald-500 text-sm"></i>
                <span class="font-bold">{{ session('status') }}</span>
            </div>
        @endif

        @if($errors->has('role'))
            <div class="mb-6 bg-rose-50 border border-rose-200 text-rose-800 text-xs p-4 rounded-2xl flex items-start space-x-3 shadow-sm">
                <i class="fa-solid fa-triangle-exclamation text-rose-500 text-base flex-shrink-0 mt-0.5"></i>
                <div>
                    <strong class="font-black">Registration Blocked:</strong>
                    <p class="mt-0.5 leading-snug">{{ $errors->first('role') }}</p>
                </div>
            </div>
        @endif

        <div class="bg-white p-8 sm:p-10 rounded-3xl border border-gray-100 shadow-xl space-y-6">
            
            <!-- Tab Buttons to Toggle Between Login and Register -->
            <div class="flex bg-slate-100 p-1.5 rounded-2xl">
                <button type="button" id="tabLoginBtn" onclick="switchAuthTab('login')" class="flex-1 py-2.5 text-xs font-extrabold rounded-xl transition-all duration-200 text-indigo-600 bg-white shadow-sm">
                    Log In
                </button>
                <button type="button" id="tabRegisterBtn" onclick="switchAuthTab('register')" class="flex-1 py-2.5 text-xs font-extrabold rounded-xl transition-all duration-200 text-slate-500 hover:text-slate-900">
                    Get Started
                </button>
            </div>

            <!-- ==================== LOGIN FORM ==================== -->
            <div id="loginFormContainer" class="space-y-5">
                <div class="space-y-1">
                    <h2 class="text-2xl font-black text-slate-900 tracking-tight">Welcome back</h2>
                    <p class="text-xs text-slate-400">Enter your credentials to access your account dashboard.</p>
                </div>

                <form action="{{ route('login') }}" method="POST" class="space-y-4">
                    @csrf
                    <div>
                        <label class="block text-xs font-black uppercase tracking-wider text-slate-700 mb-1.5">
                            Email Address <span class="text-rose-500">*</span>
                        </label>
                        <input 
                            type="email" 
                            name="email" 
                            value="{{ old('email') }}" 
                            required 
                            placeholder="user@campus.edu"
                            class="w-full px-4 py-3 rounded-xl border-2 border-slate-200 text-xs font-semibold bg-white text-slate-900 focus:outline-none focus:border-indigo-600 focus:ring-4 focus:ring-indigo-50 transition shadow-sm"
                        >
                        @error('email')
                            <p class="text-rose-500 text-xs mt-1 font-semibold">{{ $message }}</p>
                        @enderror
                    </div>

                    <div>
                        <div class="flex items-center justify-between mb-1.5">
                            <label class="block text-xs font-black uppercase tracking-wider text-slate-700">
                                Password <span class="text-rose-500">*</span>
                            </label>
                            <a href="{{ route('password.request') }}" class="text-[11px] font-bold text-indigo-600 hover:underline">
                                Forgot password?
                            </a>
                        </div>
                        <div class="relative flex items-center">
                            <input 
                                type="password" 
                                name="password" 
                                id="loginPasswordInput"
                                required 
                                placeholder="&bull;&bull;&bull;&bull;&bull;&bull;&bull;&bull;"
                                class="w-full pl-4 pr-11 py-3 rounded-xl border-2 border-slate-200 text-xs font-semibold bg-white text-slate-900 focus:outline-none focus:border-indigo-600 focus:ring-4 focus:ring-indigo-50 transition shadow-sm"
                            >
                            <button 
                                type="button" 
                                onclick="togglePasswordVisibility('loginPasswordInput', 'loginEyeIcon')"
                                class="absolute right-3.5 text-slate-400 hover:text-slate-600 transition focus:outline-none"
                                aria-label="Toggle password visibility"
                            >
                                <i id="loginEyeIcon" class="fa-regular fa-eye text-sm"></i>
                            </button>
                        </div>
                    </div>

                    <button 
                        type="submit" 
                        class="w-full bg-indigo-600 hover:bg-indigo-700 text-white font-black text-xs py-3.5 rounded-xl transition shadow-lg shadow-indigo-600/25"
                    >
                        Sign In
                    </button>
                </form>
            </div>

            <!-- ==================== REGISTER FORM ==================== -->
            <div id="registerFormContainer" class="space-y-5 hidden">
                <div class="space-y-1">
                    <h2 class="text-2xl font-black text-slate-900 tracking-tight">Create an account</h2>
                    <p class="text-xs text-slate-400">Join Inkwell to write, review, and discover campus literature.</p>
                </div>

                <form action="{{ route('register') }}" method="POST" class="space-y-4">
                    @csrf
                    <div class="grid grid-cols-2 gap-3">
                        <div>
                            <label class="block text-xs font-black uppercase tracking-wider text-slate-700 mb-1.5">
                                First Name <span class="text-rose-500">*</span>
                            </label>
                            <input 
                                type="text" 
                                name="first_name" 
                                value="{{ old('first_name') }}" 
                                required 
                                placeholder="e.g., Aarav"
                                class="w-full px-4 py-3 rounded-xl border-2 border-slate-200 text-xs font-semibold bg-white text-slate-900 focus:outline-none focus:border-indigo-600 focus:ring-4 focus:ring-indigo-50 transition shadow-sm"
                            >
                        </div>
                        <div>
                            <label class="block text-xs font-black uppercase tracking-wider text-slate-700 mb-1.5">
                                Last Name
                            </label>
                            <input 
                                type="text" 
                                name="last_name" 
                                value="{{ old('last_name') }}" 
                                placeholder="e.g., Sharma"
                                class="w-full px-4 py-3 rounded-xl border-2 border-slate-200 text-xs font-semibold bg-white text-slate-900 focus:outline-none focus:border-indigo-600 focus:ring-4 focus:ring-indigo-50 transition shadow-sm"
                            >
                        </div>
                    </div>

                    <div>
                        <label class="block text-xs font-black uppercase tracking-wider text-slate-700 mb-1.5">
                            Email Address <span class="text-rose-500">*</span>
                        </label>
                        <input 
                            type="email" 
                            name="email" 
                            value="{{ old('email') }}" 
                            required 
                            placeholder="student@campus.edu"
                            class="w-full px-4 py-3 rounded-xl border-2 border-slate-200 text-xs font-semibold bg-white text-slate-900 focus:outline-none focus:border-indigo-600 focus:ring-4 focus:ring-indigo-50 transition shadow-sm"
                        >
                    </div>

                    <!-- Role Selector with Administrator Option Kept Visible -->
                    <div>
                        <div class="flex items-center justify-between mb-1.5">
                            <label class="block text-xs font-black uppercase tracking-wider text-slate-700">
                                Register As <span class="text-rose-500">*</span>
                            </label>
                            <span class="text-[10px] text-slate-400 font-bold">Select Role</span>
                        </div>
                        <select 
                            name="role" 
                            id="roleSelect"
                            required 
                            class="w-full px-4 py-3 rounded-xl border-2 {{ $errors->has('role') ? 'border-rose-400 bg-rose-50/30' : 'border-slate-200' }} text-xs font-semibold bg-white text-slate-900 focus:outline-none focus:border-indigo-600 focus:ring-4 focus:ring-indigo-50 transition shadow-sm"
                        >
                            <option value="User" {{ old('role') === 'User' ? 'selected' : '' }}>Student / Reader</option>
                            <option value="Author" {{ old('role') === 'Author' ? 'selected' : '' }}>Campus Author</option>
                            <option value="Admin" {{ old('role') === 'Admin' ? 'selected' : '' }}>Administrator</option>
                        </select>
                    </div>

                    <div>
                        <label class="block text-xs font-black uppercase tracking-wider text-slate-700 mb-1.5">
                            Password <span class="text-rose-500">*</span>
                        </label>
                        <div class="relative flex items-center">
                            <input 
                                type="password" 
                                name="password" 
                                id="registerPasswordInput"
                                required 
                                placeholder="Minimum 4 characters"
                                class="w-full pl-4 pr-11 py-3 rounded-xl border-2 border-slate-200 text-xs font-semibold bg-white text-slate-900 focus:outline-none focus:border-indigo-600 focus:ring-4 focus:ring-indigo-50 transition shadow-sm"
                            >
                            <button 
                                type="button" 
                                onclick="togglePasswordVisibility('registerPasswordInput', 'registerEyeIcon')"
                                class="absolute right-3.5 text-slate-400 hover:text-slate-600 transition focus:outline-none"
                                aria-label="Toggle password visibility"
                            >
                                <i id="registerEyeIcon" class="fa-regular fa-eye text-sm"></i>
                            </button>
                        </div>
                    </div>

                    <button 
                        type="submit" 
                        class="w-full bg-gradient-to-r from-indigo-600 to-purple-600 hover:from-indigo-700 hover:to-purple-700 text-white font-black text-xs py-3.5 rounded-xl transition shadow-lg shadow-indigo-600/25"
                    >
                        Create Account
                    </button>
                </form>
            </div>

        </div>
    </main>

    <footer class="py-6 text-center text-xs text-slate-400 border-t border-gray-100 bg-white">
        &copy; 2026 Inkwell E-MAGAZINE. All rights reserved.
    </footer>

    <!-- Interactive Scripts: Tabs, Alert Guards, & Eye Toggle -->
    <script>
        function togglePasswordVisibility(inputId, iconId) {
            const input = document.getElementById(inputId);
            const icon = document.getElementById(iconId);
            if (!input || !icon) return;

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

        function switchAuthTab(tab) {
            const loginContainer = document.getElementById('loginFormContainer');
            const registerContainer = document.getElementById('registerFormContainer');
            const tabLoginBtn = document.getElementById('tabLoginBtn');
            const tabRegisterBtn = document.getElementById('tabRegisterBtn');

            if (tab === 'login') {
                loginContainer.classList.remove('hidden');
                registerContainer.classList.add('hidden');
                tabLoginBtn.className = "flex-1 py-2.5 text-xs font-extrabold rounded-xl transition-all duration-200 text-indigo-600 bg-white shadow-sm";
                tabRegisterBtn.className = "flex-1 py-2.5 text-xs font-extrabold rounded-xl transition-all duration-200 text-slate-500 hover:text-slate-900";
            } else {
                loginContainer.classList.add('hidden');
                registerContainer.classList.remove('hidden');
                tabRegisterBtn.className = "flex-1 py-2.5 text-xs font-extrabold rounded-xl transition-all duration-200 text-indigo-600 bg-white shadow-sm";
                tabLoginBtn.className = "flex-1 py-2.5 text-xs font-extrabold rounded-xl transition-all duration-200 text-slate-500 hover:text-slate-900";
            }
        }

        // Auto-switch to register tab if validation errors exist on register submission
        @if(request()->is('register') || $errors->has('role') || old('first_name'))
            switchAuthTab('register');
        @endif

        // Instant warning if user picks the Administrator role
        document.addEventListener('DOMContentLoaded', function () {
            const roleSelect = document.getElementById('roleSelect');
            if (roleSelect) {
                roleSelect.addEventListener('change', function () {
                    if (this.value === 'Admin') {
                        alert("Notice: An Administrator account is already registered. If a system admin exists, registering another will be blocked.");
                    }
                });
            }
        });
    </script>
</body>
</html>