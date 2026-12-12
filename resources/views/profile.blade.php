@php
    $nameParts = explode(' ', $user->name, 2);
    $firstName = $nameParts[0] ?? '';
    $lastName = $nameParts[1] ?? '';
    $emailRemaining = 2 - ($user->email_changes_count ?? 0);
@endphp

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>User Profile - Inkwell E-Magazine</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css" rel="stylesheet">
</head>
<body class="bg-[#F8F9FD] text-slate-800 font-sans antialiased min-h-screen flex flex-col justify-between">

    <!-- Top Navigation Header -->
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

            <div class="flex items-center space-x-4">
                <a href="{{ route('dashboard') }}" class="bg-indigo-50 text-indigo-600 border border-indigo-100 font-bold text-xs px-4 py-2 rounded-xl hover:bg-indigo-100 transition shadow-sm flex items-center gap-1.5">
                    <i class="fa-solid fa-gauge text-xs"></i>
                    <span>Dashboard</span>
                </a>
                <form action="{{ route('logout') }}" method="POST" class="inline">
                    @csrf
                    <button type="submit" class="text-xs font-bold text-rose-600 hover:text-rose-700 bg-rose-50 px-3.5 py-2 rounded-xl border border-rose-100 transition">
                        Logout
                    </button>
                </form>
            </div>
        </div>
    </header>

    <!-- Main Content Area -->
    <main class="max-w-5xl mx-auto px-6 py-10 w-full flex-grow space-y-8">

        <!-- Status Alerts -->
        @if(session('status'))
            <div class="bg-emerald-50 border border-emerald-200 text-emerald-800 text-xs p-4 rounded-2xl flex items-center space-x-2.5 shadow-sm">
                <i class="fa-solid fa-circle-check text-emerald-500 text-sm"></i>
                <span class="font-bold">{{ session('status') }}</span>
            </div>
        @endif

        @if($errors->any())
            <div class="bg-rose-50 border border-rose-200 text-rose-800 text-xs p-4 rounded-2xl space-y-1 shadow-sm">
                <div class="flex items-center space-x-2 font-bold">
                    <i class="fa-solid fa-circle-exclamation text-rose-500"></i>
                    <span>Please correct the errors below:</span>
                </div>
                <ul class="list-disc list-inside pl-5 font-medium space-y-0.5">
                    @foreach($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        @endif

        <!-- Profile Hero Identity Card -->
        <div class="bg-white p-8 rounded-3xl border border-gray-100 shadow-sm flex flex-col md:flex-row items-center md:items-start space-y-6 md:space-y-0 md:space-x-6">
            <div class="relative group">
                @if($user->avatar)
                    <img src="{{ asset('storage/' . $user->avatar) }}" alt="{{ $user->name }}" class="w-24 h-24 rounded-3xl object-cover border-2 border-indigo-100 shadow-md">
                @else
                    <div class="w-24 h-24 rounded-3xl bg-gradient-to-tr from-indigo-600 to-purple-600 text-white flex items-center justify-center font-black text-3xl shadow-md">
                        {{ strtoupper(substr($user->name, 0, 1)) }}
                    </div>
                @endif
                <div class="absolute -bottom-2 -right-2 bg-white p-1.5 rounded-xl border border-gray-200 text-indigo-600 text-xs shadow-sm">
                    <i class="fa-solid fa-user-shield"></i>
                </div>
            </div>

            <div class="space-y-2 text-center md:text-left flex-grow">
                <div class="flex flex-col md:flex-row md:items-center justify-between gap-2">
                    <div>
                        <h2 class="text-2xl font-black text-slate-900 tracking-tight">{{ $user->name }}</h2>
                        <p class="text-xs text-slate-500 font-semibold">{{ $user->email }}</p>
                    </div>
                    <span class="self-center md:self-start bg-indigo-50 border border-indigo-100 text-indigo-700 text-xs font-black px-3.5 py-1 rounded-xl uppercase tracking-wider">
                        {{ $user->role }}
                    </span>
                </div>
                <p class="text-xs text-slate-500 italic leading-relaxed max-w-2xl">
                    {{ $user->bio ?? 'No personal bio added yet. Write a brief summary to introduce yourself to readers and editors.' }}
                </p>
            </div>
        </div>

        <div class="grid md:grid-cols-3 gap-8">
            
            <!-- Left Column: Personal Information & Email Modification -->
            <div class="md:col-span-2 bg-white p-8 rounded-3xl border border-gray-100 shadow-sm space-y-6">
                <div>
                    <h3 class="text-lg font-black text-slate-900 tracking-tight">Personal Information</h3>
                    <p class="text-xs text-slate-400 mt-0.5">Manage your display credentials, biography, and profile picture.</p>
                </div>

                <form action="{{ route('profile.update') }}" method="POST" enctype="multipart/form-data" class="space-y-5">
                    @csrf
                    @method('PUT')

                    <div class="grid sm:grid-cols-2 gap-4">
                        <div>
                            <label class="block text-xs font-black uppercase tracking-wider text-slate-700 mb-1.5">
                                First Name <span class="text-rose-500">*</span>
                            </label>
                            <input 
                                type="text" 
                                name="first_name" 
                                value="{{ old('first_name', $firstName) }}" 
                                required 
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
                                value="{{ old('last_name', $lastName) }}" 
                                class="w-full px-4 py-3 rounded-xl border-2 border-slate-200 text-xs font-semibold bg-white text-slate-900 focus:outline-none focus:border-indigo-600 focus:ring-4 focus:ring-indigo-50 transition shadow-sm"
                            >
                        </div>
                    </div>

                    <!-- Email Field with 2-Change Enforced Policy -->
                    <div>
                        <div class="flex items-center justify-between mb-1.5">
                            <label class="block text-xs font-black uppercase tracking-wider text-slate-700">
                                Email Address <span class="text-rose-500">*</span>
                            </label>
                            <span class="text-[11px] font-bold {{ $emailRemaining <= 0 ? 'text-rose-600 bg-rose-50 border border-rose-100' : 'text-indigo-600 bg-indigo-50 border border-indigo-100' }} px-2.5 py-0.5 rounded-full">
                                {{ max(0, $emailRemaining) }} of 2 changes remaining
                            </span>
                        </div>

                        @if(($user->email_changes_count ?? 0) >= 2)
                            <input 
                                type="email" 
                                value="{{ $user->email }}" 
                                disabled 
                                class="w-full px-4 py-3 rounded-xl border-2 border-slate-200 text-xs font-semibold bg-slate-100 text-slate-400 cursor-not-allowed"
                            >
                            <input type="hidden" name="email" value="{{ $user->email }}">
                            <p class="text-[11px] text-slate-400 mt-1">
                                <i class="fa-solid fa-lock text-slate-400 mr-1"></i> Policy locked: Email addresses cannot be modified more than twice.
                            </p>
                        @else
                            <input 
                                type="email" 
                                name="email" 
                                value="{{ old('email', $user->email) }}" 
                                required 
                                class="w-full px-4 py-3 rounded-xl border-2 border-slate-200 text-xs font-semibold bg-white text-slate-900 focus:outline-none focus:border-indigo-600 focus:ring-4 focus:ring-indigo-50 transition shadow-sm"
                            >
                            <p class="text-[10px] text-slate-400 mt-1">
                                Notice: You may update this address up to 2 times for identity verification.
                            </p>
                        @endif
                    </div>

                    <!-- Bio -->
                    <div>
                        <label class="block text-xs font-black uppercase tracking-wider text-slate-700 mb-1.5">
                            Author / Contributor Bio
                        </label>
                        <textarea 
                            name="bio" 
                            rows="3" 
                            placeholder="Share a short bio regarding your department, research interests, or creative themes..." 
                            class="w-full p-4 rounded-xl border-2 border-slate-200 text-xs font-semibold bg-white text-slate-900 focus:outline-none focus:border-indigo-600 focus:ring-4 focus:ring-indigo-50 transition shadow-sm resize-none"
                        >{{ old('bio', $user->bio) }}</textarea>
                    </div>

                    <!-- Avatar Upload -->
                    <div>
                        <label class="block text-xs font-black uppercase tracking-wider text-slate-700 mb-1.5">
                            Upload Avatar Picture
                        </label>
                        <input 
                            type="file" 
                            name="avatar" 
                            accept="image/*" 
                            class="w-full text-xs text-slate-500 file:mr-4 file:py-2.5 file:px-4 file:rounded-xl file:border-0 file:text-xs file:font-bold file:bg-indigo-50 file:text-indigo-700 hover:file:bg-indigo-100 transition border-2 border-dashed border-slate-200 p-2 rounded-xl"
                        >
                    </div>

                    <div class="flex justify-end pt-2">
                        <button 
                            type="submit" 
                            class="bg-indigo-600 hover:bg-indigo-700 text-white font-extrabold text-xs px-6 py-3 rounded-xl transition shadow-md shadow-indigo-600/20"
                        >
                            Save Profile Changes
                        </button>
                    </div>
                </form>
            </div>

            <!-- Right Column: Security & Password Update -->
            <div class="space-y-6">
                <div class="bg-white p-8 rounded-3xl border border-gray-100 shadow-sm space-y-6">
                    <div>
                        <h3 class="text-lg font-black text-slate-900 tracking-tight">Security</h3>
                        <p class="text-xs text-slate-400 mt-0.5">Update your account password.</p>
                    </div>

                    <form action="{{ route('profile.password') }}" method="POST" class="space-y-4">
                        @csrf
                        @method('PUT')

                        <div>
                            <label class="block text-xs font-black uppercase tracking-wider text-slate-700 mb-1.5">
                                Current Password <span class="text-rose-500">*</span>
                            </label>
                            <input 
                                type="password" 
                                name="current_password" 
                                required 
                                class="w-full px-4 py-3 rounded-xl border-2 border-slate-200 text-xs font-semibold bg-white text-slate-900 focus:outline-none focus:border-indigo-600 focus:ring-4 focus:ring-indigo-50 transition shadow-sm"
                            >
                        </div>

                        <div>
                            <label class="block text-xs font-black uppercase tracking-wider text-slate-700 mb-1.5">
                                New Password <span class="text-rose-500">*</span>
                            </label>
                            <input 
                                type="password" 
                                name="new_password" 
                                required 
                                class="w-full px-4 py-3 rounded-xl border-2 border-slate-200 text-xs font-semibold bg-white text-slate-900 focus:outline-none focus:border-indigo-600 focus:ring-4 focus:ring-indigo-50 transition shadow-sm"
                            >
                        </div>

                        <div>
                            <label class="block text-xs font-black uppercase tracking-wider text-slate-700 mb-1.5">
                                Confirm New Password <span class="text-rose-500">*</span>
                            </label>
                            <input 
                                type="password" 
                                name="new_password_confirmation" 
                                required 
                                class="w-full px-4 py-3 rounded-xl border-2 border-slate-200 text-xs font-semibold bg-white text-slate-900 focus:outline-none focus:border-indigo-600 focus:ring-4 focus:ring-indigo-50 transition shadow-sm"
                            >
                        </div>

                        <button 
                            type="submit" 
                            class="w-full bg-slate-900 hover:bg-slate-800 text-white font-extrabold text-xs py-3 rounded-xl transition shadow-md"
                        >
                            Update Password
                        </button>
                    </form>
                </div>

                <!-- Account Metrics Summary Widget -->
                <div class="bg-gradient-to-br from-indigo-900 to-slate-900 text-white p-6 rounded-3xl shadow-lg space-y-4">
                    <span class="text-[10px] font-black uppercase tracking-widest text-indigo-300">Account Summary</span>
                    <div class="space-y-2 text-xs">
                        <div class="flex justify-between py-1 border-b border-white/10">
                            <span class="text-slate-300">Member Since</span>
                            <span class="font-bold">{{ $user->created_at ? $user->created_at->format('M Y') : 'Recent' }}</span>
                        </div>
                        <div class="flex justify-between py-1 border-b border-white/10">
                            <span class="text-slate-300">Assigned Role</span>
                            <span class="font-bold text-amber-300">{{ $user->role }}</span>
                        </div>
                        <div class="flex justify-between py-1">
                            <span class="text-slate-300">Published Works</span>
                            <span class="font-bold">{{ isset($articles) ? $articles->where('status', 'approved')->count() : 0 }}</span>
                        </div>
                    </div>
                </div>
            </div>

        </div>

        <!-- Author Publication History (If User is an Author) -->
        @if(isset($articles) && $articles->isNotEmpty())
            <div class="bg-white p-8 rounded-3xl border border-gray-100 shadow-sm space-y-6">
                <div class="flex items-center justify-between">
                    <div>
                        <h3 class="text-lg font-black text-slate-900 tracking-tight">Your Submissions & History</h3>
                        <p class="text-xs text-slate-400 mt-0.5">Articles and stories registered under your profile account.</p>
                    </div>
                    <span class="text-xs font-bold text-slate-600 bg-slate-50 border border-gray-200 px-3 py-1 rounded-xl">
                        {{ $articles->count() }} Total
                    </span>
                </div>

                <div class="divide-y divide-gray-100 text-xs">
                    @foreach($articles as $art)
                        <div class="py-4 flex flex-col sm:flex-row sm:items-center justify-between gap-3">
                            <div class="space-y-1">
                                <div class="flex items-center space-x-2">
                                    <span class="font-black text-slate-900">{{ $art->title }}</span>
                                    <span class="text-[10px] font-bold px-2 py-0.5 rounded-full {{ $art->status === 'approved' ? 'bg-emerald-50 text-emerald-700' : ($art->status === 'rejected' ? 'bg-rose-50 text-rose-700' : 'bg-amber-50 text-amber-700') }}">
                                        {{ ucfirst($art->status) }}
                                    </span>
                                </div>
                                <p class="text-slate-400 text-[11px]">{{ $art->category }} &bull; {{ $art->language }} &bull; Submitted {{ $art->created_at->diffForHumans() }}</p>
                            </div>

                            @if($art->admin_rating > 0)
                                <div class="text-amber-500 font-black text-xs">
                                    @for($i = 1; $i <= $art->admin_rating; $i++) ★ @endfor
                                </div>
                            @endif
                        </div>
                    @endforeach
                </div>
            </div>
        @endif

        <!-- ========================================== -->
        <!-- DANGER ZONE: ADMIN ACCOUNT DECOMMISSION    -->
        <!-- ========================================== -->
        @if($user->role === 'Admin')
            <div class="bg-rose-50 border-2 border-rose-200 rounded-3xl p-8 shadow-sm space-y-4">
                <div class="flex items-center space-x-3 text-rose-700">
                    <i class="fa-solid fa-triangle-exclamation text-xl"></i>
                    <div>
                        <h4 class="font-black text-sm tracking-tight">Danger Zone: Delete Admin Account</h4>
                        <p class="text-xs text-rose-600 mt-0.5">
                            Deleting your account will open registration for a new Admin. All published articles, reviews, and editions will be permanently preserved.
                        </p>
                    </div>
                </div>

                <form action="{{ route('profile.admin.destroy') }}" method="POST" onsubmit="return confirm('Are you sure you want to delete this Admin account? All articles and special editions will remain intact.');" class="flex flex-col sm:flex-row items-start sm:items-center gap-3 pt-2">
                    @csrf
                    @method('DELETE')
                    
                    <input 
                        type="password" 
                        name="confirm_password" 
                        required 
                        placeholder="Enter password to confirm" 
                        class="px-4 py-2.5 rounded-xl border border-rose-300 text-xs font-semibold bg-white text-slate-900 focus:outline-none focus:border-rose-600 shadow-sm w-full sm:w-72"
                    >
                    
                    <button 
                        type="submit" 
                        class="bg-rose-600 hover:bg-rose-700 text-white font-extrabold text-xs px-5 py-2.5 rounded-xl transition shadow-md whitespace-nowrap"
                    >
                        Permanently Delete Admin
                    </button>
                </form>
                
                @error('confirm_password')
                    <p class="text-rose-600 text-xs font-bold">{{ $message }}</p>
                @enderror
            </div>
        @endif

    </main>

    <footer class="py-6 text-center text-xs text-slate-400 border-t border-gray-100 bg-white">
        &copy; {{ date('Y') }} Inkwell E-MAGAZINE. All rights reserved.
    </footer>

</body>
</html>