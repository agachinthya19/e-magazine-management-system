@php
    if (!function_exists('getCategoryStyle')) {
        function getCategoryStyle($category) {
            return match($category) {
                'Stories' => [
                    'badge' => 'bg-rose-50 text-rose-600 border border-rose-200/80',
                    'btn' => 'bg-rose-50 hover:bg-rose-100 text-rose-600',
                    'border' => 'hover:border-rose-300',
                    'avatar' => 'bg-rose-100 text-rose-600',
                ],
                'Poems' => [
                    'badge' => 'bg-purple-50 text-purple-600 border border-purple-200/80',
                    'btn' => 'bg-purple-50 hover:bg-purple-100 text-purple-600',
                    'border' => 'hover:border-purple-300',
                    'avatar' => 'bg-purple-100 text-purple-600',
                ],
                'Essays' => [
                    'badge' => 'bg-emerald-50 text-emerald-700 border border-emerald-200/80',
                    'btn' => 'bg-emerald-50 hover:bg-emerald-100 text-emerald-700',
                    'border' => 'hover:border-emerald-300',
                    'avatar' => 'bg-emerald-100 text-emerald-700',
                ],
                'Tourism & Heritage' => [
                    'badge' => 'bg-cyan-50 text-cyan-700 border border-cyan-200/80',
                    'btn' => 'bg-cyan-50 hover:bg-cyan-100 text-cyan-700',
                    'border' => 'hover:border-cyan-300',
                    'avatar' => 'bg-cyan-100 text-cyan-700',
                ],
                'Science' => [
                    'badge' => 'bg-indigo-50 text-indigo-600 border border-indigo-200/80',
                    'btn' => 'bg-indigo-50 hover:bg-indigo-100 text-indigo-600',
                    'border' => 'hover:border-indigo-300',
                    'avatar' => 'bg-indigo-100 text-indigo-600',
                ],
                default => [
                    'badge' => 'bg-amber-50 text-amber-700 border border-amber-200/80',
                    'btn' => 'bg-amber-50 hover:bg-amber-100 text-amber-700',
                    'border' => 'hover:border-amber-300',
                    'avatar' => 'bg-amber-100 text-amber-700',
                ],
            };
        }
    }
@endphp

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Dashboard - Inkwell</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css" rel="stylesheet">
</head>
<body class="bg-[#F8F9FD] text-slate-800 font-sans antialiased min-h-screen flex flex-col justify-between" onclick="closeNotificationsOnClickOutside(event)">

    <!-- Top Navigation Header -->
    <header class="bg-white/80 backdrop-blur-md sticky top-0 z-50 border-b border-gray-100 shadow-sm">
        <div class="max-w-7xl mx-auto px-6 py-3.5 flex items-center justify-between">
            <a href="{{ route('home') }}" class="flex items-center space-x-3 group">
                <div class="w-10 h-10 bg-gradient-to-tr from-indigo-600 to-purple-500 rounded-2xl flex items-center justify-center text-white shadow-md shadow-indigo-500/20 group-hover:scale-105 transition">
                    <i class="fa-solid fa-feather-pointed"></i>
                </div>
                <div>
                    <h1 class="font-black text-slate-900 text-base leading-none tracking-tight">Inkwell</h1>
                    <span class="text-[10px] tracking-widest text-indigo-500 font-bold uppercase">E-MAGAZINE</span>
                </div>
            </a>

            <nav class="hidden md:flex items-center space-x-7 text-sm font-medium text-slate-600">
                <a href="{{ route('dashboard') }}" class="text-indigo-600 font-bold bg-indigo-50/80 px-3.5 py-1.5 rounded-xl border border-indigo-100">Dashboard</a>
                <a href="{{ route('home') }}" class="hover:text-indigo-600 transition">Browse Homepage</a>
                <a href="{{ route('profile') }}" class="hover:text-indigo-600 transition">Profile</a>
            </nav>

            <div class="flex items-center space-x-4">
                <!-- Notifications -->
                <div class="relative" id="notificationDropdown">
                    <button onclick="toggleNotifications(event)" class="relative p-2 text-slate-500 hover:text-indigo-600 transition rounded-xl hover:bg-slate-50 border border-gray-100">
                        <i class="fa-solid fa-bell text-base"></i>
                        @if(isset($notifications) && count($notifications) > 0)
                            <span class="absolute top-1.5 right-1.5 w-2.5 h-2.5 bg-rose-500 rounded-full ring-2 ring-white"></span>
                        @endif
                    </button>

                    <div id="notificationMenu" class="hidden absolute right-0 mt-3 w-88 md:w-96 bg-white rounded-3xl shadow-2xl border border-gray-100 z-50 py-3 space-y-2">
                        <div class="px-5 pb-2.5 border-b border-gray-100 flex items-center justify-between">
                            <h4 class="font-black text-xs text-slate-800 uppercase tracking-wider">Live Updates</h4>
                            <span class="text-[10px] text-indigo-600 font-bold bg-indigo-50 px-2 py-0.5 rounded-full">New</span>
                        </div>
                        <div class="max-h-80 overflow-y-auto divide-y divide-gray-50 text-xs">
                            @if(isset($notifications) && count($notifications) > 0)
                                @foreach($notifications as $idx => $notif)
                                    @if(isset($notif['content']) && $notif['content'])
                                        <template id="notif-content-{{ $idx }}">{{ $notif['content'] }}</template>
                                        <template id="notif-bio-{{ $idx }}">{{ $notif['bio'] }}</template>
                                        <template id="notif-avatar-{{ $idx }}">{{ $notif['avatar'] }}</template>

                                        <div onclick="openNotificationModal('{{ $idx }}', '{{ addslashes($notif['book_title']) }}', '{{ addslashes($notif['author']) }}', '{{ addslashes($notif['category']) }}', '{{ addslashes($notif['language']) }}')" class="px-5 py-3.5 hover:bg-indigo-50/40 cursor-pointer transition flex space-x-3 items-start group">
                                            <div class="w-8 h-8 rounded-xl bg-indigo-50 text-indigo-600 group-hover:bg-indigo-600 group-hover:text-white transition flex items-center justify-center flex-shrink-0 mt-0.5">
                                                <i class="fa-solid {{ $notif['icon'] }}"></i>
                                            </div>
                                            <div class="flex-grow">
                                                <div class="flex items-center justify-between">
                                                    <p class="font-bold text-slate-800 group-hover:text-indigo-600 transition">{{ $notif['title'] }}</p>
                                                    <span class="text-[10px] text-indigo-500 font-bold opacity-0 group-hover:opacity-100 transition">Read &rarr;</span>
                                                </div>
                                                <p class="text-slate-500 text-[11px] mt-0.5 leading-snug">{{ $notif['message'] }}</p>
                                                <span class="text-[10px] text-slate-400 mt-1 block font-medium">{{ $notif['time'] }}</span>
                                            </div>
                                        </div>
                                    @endif
                                @endforeach
                            @else
                                <div class="px-4 py-8 text-center text-slate-400">No new notifications.</div>
                            @endif
                        </div>
                    </div>
                </div>

                <!-- User Profile Badge -->
                <a href="{{ route('profile') }}" class="flex items-center space-x-2.5">
                    @if(Auth::user()->avatar)
                        <img src="{{ asset('storage/' . Auth::user()->avatar) }}" class="w-9 h-9 rounded-full object-cover border-2 border-indigo-100">
                    @else
                        <div class="w-9 h-9 bg-gradient-to-br from-indigo-500 to-purple-600 text-white rounded-full flex items-center justify-center font-bold text-xs shadow-sm">
                            {{ strtoupper(substr(Auth::user()->name ?? 'U', 0, 1)) }}
                        </div>
                    @endif
                    <span class="hidden sm:inline-block font-bold text-xs text-slate-800">{{ Auth::user()->name }}</span>
                </a>
                
                <form method="POST" action="{{ route('logout') }}">
                    @csrf
                    <button type="submit" class="text-xs font-semibold text-slate-400 hover:text-rose-500 transition">
                        <i class="fa-solid fa-right-from-bracket"></i>
                    </button>
                </form>
            </div>
        </div>
    </header>

    <!-- Main Workspace -->
    <main class="max-w-7xl mx-auto px-6 py-10 w-full flex-grow space-y-10">

        @if(session('status'))
            <div class="bg-emerald-50 border border-emerald-200 text-emerald-800 text-sm p-4 rounded-2xl flex items-center space-x-2.5 shadow-sm">
                <i class="fa-solid fa-circle-check text-emerald-500"></i>
                <span class="font-medium">{{ session('status') }}</span>
            </div>
        @endif

        <!-- Welcome Banner with Mesh Gradient -->
        <div class="relative overflow-hidden bg-gradient-to-r from-slate-900 via-indigo-950 to-purple-950 text-white p-8 md:p-10 rounded-3xl shadow-xl flex flex-col md:flex-row items-start md:items-center justify-between gap-6">
            <div class="relative z-10 space-y-2">
                <span class="bg-white/15 backdrop-blur-md border border-white/20 text-indigo-200 text-[11px] font-bold px-3 py-1 rounded-full uppercase tracking-wider">
                    {{ Auth::user()->role ?? 'Campus Reader' }}
                </span>
                <h1 class="text-3xl md:text-4xl font-black text-white tracking-tight">Welcome, {{ Auth::user()->name }}!</h1>
                <p class="text-xs md:text-sm text-slate-300 max-w-lg leading-relaxed">Explore vibrant student stories, special theme editions, and creative releases from our campus authors.</p>
            </div>

            @if(Auth::user()->role === 'Author')
                <div class="relative z-10 flex items-center space-x-3">
                    <button onclick="openNewEditionModal()" class="bg-white/10 hover:bg-white/20 backdrop-blur-md text-white border border-white/20 font-bold px-4 py-2.5 rounded-2xl text-xs transition shadow-sm flex items-center space-x-2">
                        <i class="fa-solid fa-award text-amber-400"></i>
                        <span>Propose Edition</span>
                    </button>
                    <a href="{{ route('articles.create') }}" class="bg-gradient-to-r from-indigo-500 to-purple-600 hover:from-indigo-600 hover:to-purple-700 text-white font-bold px-5 py-2.5 rounded-2xl text-xs transition shadow-lg shadow-indigo-500/30 flex items-center space-x-2">
                        <i class="fa-solid fa-plus"></i>
                        <span>Write Article</span>
                    </a>
                </div>
            @endif

            <div class="absolute -top-12 -right-12 w-64 h-64 bg-indigo-500/20 rounded-full blur-3xl pointer-events-none"></div>
            <div class="absolute -bottom-12 -left-12 w-64 h-64 bg-purple-500/20 rounded-full blur-3xl pointer-events-none"></div>
        </div>

        <!-- 1. GENERAL USER / STUDENT VIEW (Ranked by Editorial Admin Rating) -->
        @if(Auth::user()->role === 'User' || Auth::user()->role === 'Student')
            
            <!-- SPECIAL EDITIONS SHOWCASE -->
            @if(isset($approvedEditions) && !$approvedEditions->isEmpty())
                <section class="space-y-4">
                    <div class="flex items-center space-x-2.5">
                        <span class="w-2.5 h-6 bg-gradient-to-b from-amber-500 to-orange-600 rounded-full"></span>
                        <h3 class="text-xl font-black text-slate-900 tracking-tight">Special Editions & Curated Issues</h3>
                    </div>

                    <div class="grid md:grid-cols-2 lg:grid-cols-3 gap-6">
                        @foreach($approvedEditions as $ed)
                            <div class="group relative overflow-hidden bg-gradient-to-br from-amber-600 via-orange-600 to-rose-700 text-white p-7 rounded-3xl shadow-xl hover:shadow-2xl hover:-translate-y-1.5 transition-all duration-300 flex flex-col justify-between space-y-6">
                                <div class="space-y-3 relative z-10">
                                    <div class="flex items-center justify-between">
                                        <span class="bg-white/20 backdrop-blur-md text-white border border-white/30 text-[10px] font-black px-3 py-1 rounded-full uppercase tracking-wider">
                                            {{ $ed->theme_tag }}
                                        </span>
                                        <span class="text-xs text-amber-100 font-semibold">{{ $ed->month_year }}</span>
                                    </div>
                                    <h4 class="text-2xl font-black text-white leading-tight tracking-tight">{{ $ed->title }}</h4>
                                    <p class="text-xs text-amber-100/90 leading-relaxed line-clamp-3">{{ $ed->description }}</p>
                                </div>

                                <div class="pt-4 border-t border-white/20 flex items-center justify-between relative z-10 text-xs">
                                    <span class="text-amber-100 font-bold">
                                        <i class="fa-solid fa-book-open mr-1"></i> {{ $ed->articles->count() }} Exclusive Pieces
                                    </span>
                                    
                                    <button onclick="openSpecialEditionReader('{{ $ed->id }}')" class="bg-white text-slate-900 font-black px-5 py-2 rounded-xl text-xs hover:bg-amber-50 hover:scale-105 transition shadow-md">
                                        Read Issue
                                    </button>
                                </div>

                                <div class="absolute -bottom-10 -right-10 w-40 h-40 bg-white/10 rounded-full blur-2xl group-hover:scale-125 transition"></div>
                            </div>

                            <!-- Hidden Data Container for Edition Reader -->
                            <div id="edition-data-{{ $ed->id }}" class="hidden" 
                                data-title="{{ $ed->title }}" 
                                data-theme="{{ $ed->theme_tag }}" 
                                data-month="{{ $ed->month_year }}" 
                                data-desc="{{ $ed->description }}">
                                @foreach($ed->articles as $art)
                                    <div class="edition-article-item" 
                                        data-id="{{ $art->id }}"
                                        data-title="{{ $art->title }}"
                                        data-category="{{ $art->category }}"
                                        data-language="{{ $art->language }}"
                                        data-author="{{ optional($art->user)->name ?? 'Author' }}"
                                        data-avatar="{{ optional($art->user)->avatar ? asset('storage/' . $art->user->avatar) : '' }}"
                                        data-bio="{{ optional($art->user)->bio ?? 'No author bio available.' }}">
                                        <div class="edition-art-content">{{ $art->content }}</div>
                                    </div>
                                @endforeach
                            </div>
                        @endforeach
                    </div>
                </section>
            @endif

            <!-- ALL PUBLISHED STANDALONE ARTICLES (Ranked by Admin Star Rating) -->
            <section class="space-y-6 pt-4">
                <div class="flex items-center justify-between">
                    <div>
                        <h3 class="text-2xl font-black text-slate-900 tracking-tight">Explore Articles</h3>
                        <p class="text-xs text-slate-400 mt-1">Curated stories and poems, highlighted by the editorial board.</p>
                    </div>
                    <span class="text-xs font-bold text-slate-600 bg-white border border-gray-200 px-3.5 py-1.5 rounded-xl shadow-sm">
                        {{ $publishedArticles->count() }} Published
                    </span>
                </div>

                @if($publishedArticles->isEmpty())
                    <div class="p-12 text-center bg-white rounded-3xl border border-dashed border-gray-200 text-slate-400 text-sm">
                        No general articles published right now. Read our Special Editions above!
                    </div>
                @else
                    <div class="grid md:grid-cols-2 lg:grid-cols-3 gap-6">
                        @foreach($publishedArticles as $book)
                            @php 
                                $style = getCategoryStyle($book->category); 
                                $adminStars = (int)($book->admin_rating ?? 0);
                            @endphp
                            <div class="bg-white p-7 rounded-3xl border border-gray-100 shadow-sm hover:shadow-xl hover:-translate-y-1.5 transition-all duration-300 {{ $style['border'] }} flex flex-col justify-between space-y-5">
                                <div>
                                    <div class="flex items-center justify-between mb-3.5">
                                        <span class="{{ $style['badge'] }} text-xs font-bold px-3 py-1 rounded-full uppercase tracking-wider">
                                            {{ $book->category }}
                                        </span>
                                        
                                        <div class="flex items-center space-x-2">
                                            <!-- Editorial Admin Star Badge for Readers -->
                                            @if($adminStars > 0)
                                                <span class="text-[11px] font-black text-amber-600 bg-amber-50 px-2.5 py-1 rounded-xl border border-amber-200 shadow-sm flex items-center gap-1" title="Curated by Editorial Board: {{ $adminStars }} of 3 Stars">
                                                    <span class="text-amber-500 tracking-wider">
                                                        @for($i = 1; $i <= $adminStars; $i++) ★ @endfor
                                                        @for($i = $adminStars + 1; $i <= 3; $i++) <span class="text-amber-200">★</span> @endfor
                                                    </span>
                                                    <span class="text-[10px] font-extrabold uppercase ml-0.5">Top Pick</span>
                                                </span>
                                            @else
                                                <span class="text-[10px] font-bold text-slate-400 bg-slate-50 px-2 py-0.5 rounded-lg border border-gray-100">Standard</span>
                                            @endif

                                            <span class="text-xs font-semibold text-slate-400">
                                                <i class="fa-solid fa-globe mr-1 text-slate-300"></i> {{ $book->language }}
                                            </span>
                                        </div>
                                    </div>

                                    <h4 class="text-xl font-extrabold text-slate-900 mb-2 leading-snug tracking-tight">{{ $book->title }}</h4>
                                    <p class="text-xs text-slate-500 leading-relaxed line-clamp-4">
                                        {{ $book->content }}
                                    </p>
                                </div>

                                <div class="pt-4 border-t border-gray-50 flex items-center justify-between text-xs">
                                    <div class="flex items-center space-x-2">
                                        @if(optional($book->user)->avatar)
                                            <img src="{{ asset('storage/' . $book->user->avatar) }}" class="w-7 h-7 rounded-full object-cover border border-gray-200">
                                        @else
                                            <div class="w-7 h-7 rounded-full {{ $style['avatar'] }} flex items-center justify-center font-bold text-[11px]">
                                                {{ strtoupper(substr($book->user->name ?? 'A', 0, 1)) }}
                                            </div>
                                        @endif
                                        <span class="text-slate-600 font-medium">By <strong class="text-slate-900">{{ $book->user->name ?? 'Campus Author' }}</strong></span>
                                    </div>
                                    
                                    <template id="content-student-{{ $book->id }}">{{ $book->content }}</template>
                                    <template id="bio-student-{{ $book->id }}">{{ optional($book->user)->bio ?? 'No author bio available.' }}</template>
                                    <template id="avatar-student-{{ $book->id }}">{{ optional($book->user)->avatar ? asset('storage/' . $book->user->avatar) : '' }}</template>

                                    <!-- Reviews Data Store -->
                                    <div id="reviews-student-{{ $book->id }}" class="hidden">
                                        @forelse($book->reviews ?? [] as $rev)
                                            <div class="p-3 bg-white rounded-xl border border-gray-100 space-y-1">
                                                <div class="flex items-center justify-between">
                                                    <span class="font-bold text-slate-800 text-xs">{{ optional($rev->user)->name ?? 'Reader' }}</span>
                                                    <span class="text-amber-500 font-bold text-xs">&#9733; {{ $rev->rating }}/5</span>
                                                </div>
                                                <p class="text-[11px] text-slate-600">{{ $rev->comment }}</p>
                                            </div>
                                        @empty
                                            <p class="text-xs text-slate-400 italic">No reader reviews yet. Be the first to leave one!</p>
                                        @endforelse
                                    </div>

                                    <button onclick="openModalWithReviews('{{ $book->id }}', '{{ addslashes($book->title) }}', '{{ addslashes($book->user->name ?? 'Campus Author') }}', '{{ addslashes($book->category) }}', '{{ addslashes($book->language) }}', 'student', false)" class="{{ $style['btn'] }} font-bold px-3.5 py-1.5 rounded-xl transition shadow-sm">
                                        Read & Review
                                    </button>
                                </div>
                            </div>
                        @endforeach
                    </div>
                @endif
            </section>

        <!-- 2. AUTHOR VIEW (Shared Special Editions & Author Articles Table) -->
        @elseif(Auth::user()->role === 'Author')
            
            <!-- Community Special Editions (Open for Collaboration) -->
            <section class="bg-white p-8 rounded-3xl border border-gray-100 shadow-sm space-y-6">
                <div class="flex items-center justify-between">
                    <div>
                        <h3 class="text-xl font-black text-slate-900 tracking-tight">Community Special Editions</h3>
                        <p class="text-xs text-slate-400 mt-1">Explore approved theme issues created by you and fellow authors. Click to contribute a story!</p>
                    </div>
                    <button onclick="openNewEditionModal()" class="text-xs font-bold bg-indigo-50 text-indigo-600 px-4 py-2 rounded-xl hover:bg-indigo-100 transition shadow-sm">
                        + Propose New Edition
                    </button>
                </div>

                @if($approvedEditions->isEmpty() && $userEditions->where('status', 'pending')->isEmpty())
                    <div class="p-8 text-center bg-slate-50/60 rounded-2xl border border-dashed border-gray-200 text-slate-400 text-xs">
                        No active editions available yet. Propose an edition to initiate a campus theme issue!
                    </div>
                @else
                    <div class="grid md:grid-cols-2 lg:grid-cols-3 gap-5">
                        <!-- All Approved Editions (Visible to ALL Authors) -->
                        @foreach($approvedEditions as $ed)
                            <div class="p-6 rounded-2xl border border-indigo-100 bg-gradient-to-br from-purple-50/50 to-indigo-50/30 space-y-3 flex flex-col justify-between">
                                <div class="space-y-2">
                                    <div class="flex items-center justify-between">
                                        <span class="text-[10px] font-extrabold text-purple-700 bg-purple-100 px-2.5 py-0.5 rounded-full uppercase">{{ $ed->theme_tag }}</span>
                                        <span class="text-[11px] font-bold text-emerald-600 bg-emerald-50 border border-emerald-100 px-2 py-0.5 rounded-full">
                                            <i class="fa-solid fa-circle-check text-[10px] mr-1"></i>Open
                                        </span>
                                    </div>
                                    <h4 class="font-black text-slate-900 text-base leading-snug">{{ $ed->title }}</h4>
                                    <p class="text-xs text-slate-500 line-clamp-2 leading-relaxed">{{ $ed->description }}</p>
                                    <span class="text-[10px] text-slate-400 block">
                                        Curated by: <strong>{{ optional($ed->user)->name ?? 'Author' }}</strong> &bull; {{ $ed->month_year }}
                                    </span>
                                </div>

                                <div class="pt-3 border-t border-purple-100/80 flex items-center justify-between text-xs">
                                    <span class="text-[11px] font-bold text-indigo-600">
                                        <i class="fa-solid fa-newspaper mr-1"></i> {{ $ed->articles()->where('status', 'approved')->count() }} Stories
                                    </span>

                                    <!-- Contribute to this Edition Button -->
                                    <a href="{{ route('articles.create', ['edition_id' => $ed->id]) }}" class="bg-indigo-600 hover:bg-indigo-700 text-white font-bold text-[11px] px-3.5 py-1.5 rounded-xl transition shadow-sm flex items-center gap-1">
                                        <i class="fa-solid fa-pen-nib text-[10px]"></i> Write for Issue
                                    </a>
                                </div>
                            </div>
                        @endforeach

                        <!-- Author's Own Pending Proposals -->
                        @foreach($userEditions->where('status', 'pending') as $ped)
                            <div class="p-6 rounded-2xl border border-amber-200 bg-amber-50/30 space-y-3 flex flex-col justify-between">
                                <div class="space-y-2">
                                    <div class="flex items-center justify-between">
                                        <span class="text-[10px] font-extrabold text-amber-800 bg-amber-100 px-2.5 py-0.5 rounded-full uppercase">{{ $ped->theme_tag }}</span>
                                        <span class="text-[10px] font-bold text-amber-600 bg-amber-50 border border-amber-200 px-2 py-0.5 rounded-full">
                                            Awaiting Admin Review
                                        </span>
                                    </div>
                                    <h4 class="font-extrabold text-slate-900 text-base leading-snug">{{ $ped->title }}</h4>
                                    <p class="text-xs text-slate-500 line-clamp-2 leading-relaxed">{{ $ped->description }}</p>
                                    <span class="text-[10px] text-slate-400 block">Proposed by You &bull; {{ $ped->month_year }}</span>
                                </div>
                                <div class="pt-3 border-t border-amber-100 text-[11px] text-amber-700 font-medium">
                                    <i class="fa-solid fa-clock mr-1"></i> Pending admin publication
                                </div>
                            </div>
                        @endforeach
                    </div>
                @endif
            </section>

            <!-- My Written Articles Table -->
            <section class="bg-white p-8 rounded-3xl border border-gray-100 shadow-sm space-y-6">
                <div class="flex items-center justify-between">
                    <div>
                        <h3 class="text-xl font-black text-slate-900 tracking-tight">My Submissions</h3>
                        <p class="text-xs text-slate-400 mt-1">Preview submissions, review admin remarks, and check reader ratings.</p>
                    </div>
                    <span class="text-xs font-bold text-slate-500 bg-slate-100 px-3 py-1.5 rounded-xl">
                        {{ $userArticles->count() }} Submissions
                    </span>
                </div>

                @if($userArticles->isEmpty())
                    <div class="p-8 text-center bg-slate-50/60 rounded-2xl border border-dashed border-gray-200 text-slate-400 text-sm">
                        No articles submitted yet. Click "Write Article" to get started!
                    </div>
                @else
                    <div class="overflow-x-auto">
                        <table class="w-full text-left text-sm">
                            <thead>
                                <tr class="border-b border-gray-100 text-xs font-bold text-slate-400 uppercase">
                                    <th class="pb-3">Title</th>
                                    <th class="pb-3">Edition</th>
                                    <th class="pb-3">Category</th>
                                    <th class="pb-3">Language</th>
                                    <th class="pb-3">Status</th>
                                    <th class="pb-3">Admin Rating</th>
                                    <th class="pb-3">Admin Remarks</th>
                                    <th class="pb-3 text-right">Action</th>
                                </tr>
                            </thead>
                            <tbody class="divide-y divide-gray-50">
                                @foreach($userArticles as $art)
                                    @php 
                                        $style = getCategoryStyle($art->category); 
                                        $stars = (int)($art->admin_rating ?? 0);
                                    @endphp
                                    <tr>
                                        <td class="py-4 font-bold text-slate-900">{{ $art->title }}</td>
                                        <td class="py-4 text-xs">
                                            @if($art->edition)
                                                <span class="text-purple-700 font-bold bg-purple-50 px-2 py-0.5 rounded-md">{{ $art->edition->title }}</span>
                                            @else
                                                <span class="text-slate-400">General</span>
                                            @endif
                                        </td>
                                        <td class="py-4">
                                            <span class="{{ $style['badge'] }} text-xs font-bold px-2.5 py-0.5 rounded-full">{{ $art->category }}</span>
                                        </td>
                                        <td class="py-4 text-slate-600 text-xs">{{ $art->language }}</td>
                                        <td class="py-4">
                                            @if($art->status === 'approved')
                                                <span class="bg-emerald-50 text-emerald-700 border border-emerald-200 text-xs font-bold px-2.5 py-1 rounded-full">Approved</span>
                                            @elseif($art->status === 'rejected')
                                                <span class="bg-rose-50 text-rose-700 border border-rose-200 text-xs font-bold px-2.5 py-1 rounded-full">Rejected</span>
                                            @else
                                                <span class="bg-amber-50 text-amber-700 border border-amber-200 text-xs font-bold px-2.5 py-1 rounded-full">Pending</span>
                                            @endif
                                        </td>
                                        
                                        <!-- Editorial Star Rating Column -->
                                        <td class="py-4 text-xs">
                                            @if($art->status === 'approved')
                                                @if($stars > 0)
                                                    <div class="inline-flex items-center gap-1 bg-amber-50 border border-amber-200 text-amber-600 px-2.5 py-1 rounded-xl font-black">
                                                        <span class="text-amber-500 tracking-wider">
                                                            @for($i = 1; $i <= $stars; $i++) ★ @endfor
                                                            @for($i = $stars + 1; $i <= 3; $i++) <span class="text-amber-200">★</span> @endfor
                                                        </span>
                                                        <span class="text-[10px] font-bold ml-1">({{ $stars }}/3)</span>
                                                    </div>
                                                @else
                                                    <span class="text-slate-400 italic bg-slate-50 px-2 py-1 rounded-lg text-[11px]">Pending Rating</span>
                                                @endif
                                            @else
                                                <span class="text-slate-300 italic">—</span>
                                            @endif
                                        </td>

                                        <td class="py-4 text-xs text-slate-500">
                                            @if($art->status === 'rejected' && $art->admin_feedback)
                                                <span class="bg-rose-50 text-rose-700 px-3 py-1 rounded-xl border border-rose-100 font-medium block">
                                                    {{ $art->admin_feedback }}
                                                </span>
                                            @else
                                                <span class="text-slate-400 italic">—</span>
                                            @endif
                                        </td>

                                        <td class="py-4 text-right">
                                            <template id="content-author-{{ $art->id }}">{{ $art->content }}</template>
                                            <template id="bio-author-{{ $art->id }}">{{ Auth::user()->bio ?? 'No author bio added.' }}</template>
                                            <template id="avatar-author-{{ $art->id }}">{{ Auth::user()->avatar ? asset('storage/' . Auth::user()->avatar) : '' }}</template>

                                            <!-- Reviews Data Store for Author -->
                                            <div id="reviews-author-{{ $art->id }}" class="hidden">
                                                @forelse($art->reviews ?? [] as $rev)
                                                    <div class="p-3 bg-white rounded-xl border border-gray-100 space-y-1">
                                                        <div class="flex items-center justify-between">
                                                            <span class="font-bold text-slate-800 text-xs">{{ optional($rev->user)->name ?? 'Reader' }}</span>
                                                            <span class="text-amber-500 font-bold text-xs">&#9733; {{ $rev->rating }}/5</span>
                                                        </div>
                                                        <p class="text-[11px] text-slate-600">{{ $rev->comment }}</p>
                                                    </div>
                                                @empty
                                                    <p class="text-xs text-slate-400 italic">No reviews posted yet.</p>
                                                @endforelse
                                            </div>

                                            <button onclick="openModalWithReviews('{{ $art->id }}', '{{ addslashes($art->title) }}', '{{ addslashes(Auth::user()->name) }}', '{{ addslashes($art->category) }}', '{{ addslashes($art->language) }}', 'author', false)" class="bg-indigo-50 hover:bg-indigo-100 text-indigo-600 text-xs font-bold px-3 py-1.5 rounded-xl transition">
                                                <i class="fa-regular fa-eye mr-1"></i> Preview
                                            </button>
                                        </td>
                                    </tr>
                                @endforeach
                            </tbody>
                        </table>
                    </div>
                @endif
            </section>

        <!-- 3. ADMIN VIEW (Interactive Card Directory & 3-Star Rating Controls) -->
        @else
            <!-- Stat Counters -->
            <div class="grid grid-cols-2 md:grid-cols-3 lg:grid-cols-5 gap-4">
                <button type="button" onclick="openAdminModal('authorsModal')" class="bg-white p-5 rounded-3xl border border-gray-100 shadow-sm hover:shadow-lg hover:-translate-y-1 transition text-left flex items-center justify-between group">
                    <div>
                        <span class="text-[10px] font-black text-slate-400 uppercase tracking-wider">Authors</span>
                        <h2 class="text-2xl font-black text-slate-900 mt-0.5">{{ $authorsCount ?? 0 }}</h2>
                        <span class="text-[10px] text-purple-600 font-bold opacity-0 group-hover:opacity-100 transition block">View List &rarr;</span>
                    </div>
                    <div class="w-10 h-10 bg-purple-50 text-purple-600 group-hover:bg-purple-600 group-hover:text-white transition rounded-2xl flex items-center justify-center text-base">
                        <i class="fa-solid fa-user-pen"></i>
                    </div>
                </button>

                <button type="button" onclick="openAdminModal('readersModal')" class="bg-white p-5 rounded-3xl border border-gray-100 shadow-sm hover:shadow-lg hover:-translate-y-1 transition text-left flex items-center justify-between group">
                    <div>
                        <span class="text-[10px] font-black text-slate-400 uppercase tracking-wider">Readers</span>
                        <h2 class="text-2xl font-black text-slate-900 mt-0.5">{{ $readersCount ?? 0 }}</h2>
                        <span class="text-[10px] text-cyan-600 font-bold opacity-0 group-hover:opacity-100 transition block">View List &rarr;</span>
                    </div>
                    <div class="w-10 h-10 bg-cyan-50 text-cyan-600 group-hover:bg-cyan-600 group-hover:text-white transition rounded-2xl flex items-center justify-center text-base">
                        <i class="fa-solid fa-users"></i>
                    </div>
                </button>

                <button type="button" onclick="openAdminModal('publishedModal')" class="bg-white p-5 rounded-3xl border border-gray-100 shadow-sm hover:shadow-lg hover:-translate-y-1 transition text-left flex items-center justify-between group">
                    <div>
                        <span class="text-[10px] font-black text-slate-400 uppercase tracking-wider">Published</span>
                        <h2 class="text-2xl font-black text-slate-900 mt-0.5">{{ $publishedCount ?? 0 }}</h2>
                        <span class="text-[10px] text-emerald-600 font-bold opacity-0 group-hover:opacity-100 transition block">Rate Stories &rarr;</span>
                    </div>
                    <div class="w-10 h-10 bg-emerald-50 text-emerald-600 group-hover:bg-emerald-600 group-hover:text-white transition rounded-2xl flex items-center justify-center text-base">
                        <i class="fa-solid fa-star"></i>
                    </div>
                </button>

                <a href="#pendingSection" class="bg-white p-5 rounded-3xl border border-gray-100 shadow-sm flex items-center justify-between group">
                    <div>
                        <span class="text-[10px] font-black text-slate-400 uppercase tracking-wider">Pending</span>
                        <h2 class="text-2xl font-black text-slate-900 mt-0.5">{{ $pendingArticles->count() }}</h2>
                        <span class="text-[10px] text-amber-600 font-bold">Needs Review</span>
                    </div>
                    <div class="w-10 h-10 bg-amber-50 text-amber-600 group-hover:bg-amber-600 group-hover:text-white transition rounded-2xl flex items-center justify-center text-base">
                        <i class="fa-solid fa-clock"></i>
                    </div>
                </a>

                <button type="button" onclick="openAdminModal('messagesModal')" class="bg-white p-5 rounded-3xl border border-gray-100 shadow-sm hover:shadow-lg hover:-translate-y-1 transition text-left flex items-center justify-between group">
                    <div>
                        <span class="text-[10px] font-black text-slate-400 uppercase tracking-wider">Messages</span>
                        <h2 class="text-2xl font-black text-slate-900 mt-0.5">{{ $messagesCount ?? 0 }}</h2>
                        <span class="text-[10px] text-indigo-600 font-bold opacity-0 group-hover:opacity-100 transition block">View Inbox &rarr;</span>
                    </div>
                    <div class="w-10 h-10 bg-indigo-50 text-indigo-600 group-hover:bg-indigo-600 group-hover:text-white transition rounded-2xl flex items-center justify-center text-base">
                        <i class="fa-solid fa-envelope"></i>
                    </div>
                </button>
            </div>

            <!-- CAMPUS MEMBER DIRECTORY (CARD GRID - EMAILS MASKED) -->
            <section class="bg-white p-8 rounded-3xl border border-gray-100 shadow-sm space-y-6">
                <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-4">
                    <div>
                        <h3 class="text-xl font-black text-slate-900 tracking-tight flex items-center gap-2">
                            <i class="fa-solid fa-id-card text-indigo-600"></i> Campus Member Directory
                        </h3>
                        <p class="text-xs text-slate-400 mt-1">Quick activity snapshot across campus contributors (Private view: emails masked).</p>
                    </div>

                    <!-- Radio Button Toggle Switch -->
                    <div class="inline-flex p-1 bg-slate-100 rounded-2xl border border-gray-200/80">
                        <label class="cursor-pointer">
                            <input type="radio" name="directory_type" value="authors" checked onchange="toggleMemberDirectory('authors')" class="peer sr-only">
                            <span class="inline-flex items-center gap-1.5 px-4 py-2 rounded-xl text-xs font-bold text-slate-600 peer-checked:bg-white peer-checked:text-indigo-600 peer-checked:shadow-sm transition">
                                <i class="fa-solid fa-user-pen text-[11px]"></i> Authors ({{ $allAuthors->count() }})
                            </span>
                        </label>

                        <label class="cursor-pointer">
                            <input type="radio" name="directory_type" value="readers" onchange="toggleMemberDirectory('readers')" class="peer sr-only">
                            <span class="inline-flex items-center gap-1.5 px-4 py-2 rounded-xl text-xs font-bold text-slate-600 peer-checked:bg-white peer-checked:text-indigo-600 peer-checked:shadow-sm transition">
                                <i class="fa-solid fa-users text-[11px]"></i> Readers ({{ $allReaders->count() }})
                            </span>
                        </label>
                    </div>
                </div>

                <!-- 1. Authors Grid View -->
                <div id="directoryAuthorsGrid" class="grid sm:grid-cols-2 lg:grid-cols-3 gap-5">
                    @forelse($allAuthors as $author)
                        <div class="bg-gradient-to-br from-slate-50 to-purple-50/20 p-6 rounded-3xl border border-purple-100/70 shadow-sm hover:shadow-md hover:-translate-y-1 transition-all duration-200 flex flex-col justify-between space-y-4">
                            <div class="flex items-center space-x-3.5">
                                @if($author->avatar)
                                    <img src="{{ asset('storage/' . $author->avatar) }}" class="w-11 h-11 rounded-2xl object-cover border border-purple-200">
                                @else
                                    <div class="w-11 h-11 rounded-2xl bg-purple-100 text-purple-700 flex items-center justify-center font-black text-sm">
                                        {{ strtoupper(substr($author->name, 0, 1)) }}
                                    </div>
                                @endif
                                <div>
                                    <h4 class="text-sm font-black text-slate-900 leading-tight">{{ $author->name }}</h4>
                                    <span class="text-[10px] font-extrabold uppercase text-purple-600 bg-purple-100/70 px-2 py-0.5 rounded-md mt-1 inline-block">
                                        Campus Author
                                    </span>
                                </div>
                            </div>

                            <div class="bg-white p-3.5 rounded-2xl border border-purple-50 space-y-2 text-xs">
                                <div class="flex justify-between items-center text-slate-600">
                                    <span class="font-medium text-slate-500">Total Written:</span>
                                    <strong class="text-slate-900 font-bold">{{ $author->articles_count ?? 0 }} Stories</strong>
                                </div>
                                <div class="flex justify-between items-center text-slate-600">
                                    <span class="font-medium text-slate-500">Approved:</span>
                                    <span class="text-emerald-600 font-bold">{{ $author->approved_count ?? 0 }} Live</span>
                                </div>
                                <div class="flex justify-between items-center text-slate-600">
                                    <span class="font-medium text-slate-500">Pending Review:</span>
                                    <span class="text-amber-600 font-bold">{{ $author->pending_count ?? 0 }} Pieces</span>
                                </div>
                            </div>

                            <div class="pt-2 border-t border-purple-50 flex items-center justify-between text-[11px] text-slate-400">
                                <span>Joined {{ $author->created_at->format('M Y') }}</span>
                                <span class="text-purple-600 font-bold">Active Writer</span>
                            </div>
                        </div>
                    @empty
                        <div class="col-span-full p-8 text-center text-slate-400 text-xs bg-slate-50 rounded-2xl border border-dashed border-gray-200">
                            No authors registered yet.
                        </div>
                    @endforelse
                </div>

                <!-- 2. Readers Grid View (Hidden by Default) -->
                <div id="directoryReadersGrid" class="hidden grid sm:grid-cols-2 lg:grid-cols-3 gap-5">
                    @forelse($allReaders as $reader)
                        <div class="bg-gradient-to-br from-slate-50 to-cyan-50/20 p-6 rounded-3xl border border-cyan-100/70 shadow-sm hover:shadow-md hover:-translate-y-1 transition-all duration-200 flex flex-col justify-between space-y-4">
                            <div class="flex items-center space-x-3.5">
                                @if($reader->avatar)
                                    <img src="{{ asset('storage/' . $reader->avatar) }}" class="w-11 h-11 rounded-2xl object-cover border border-cyan-200">
                                @else
                                    <div class="w-11 h-11 rounded-2xl bg-cyan-100 text-cyan-700 flex items-center justify-center font-black text-sm">
                                        {{ strtoupper(substr($reader->name, 0, 1)) }}
                                    </div>
                                @endif
                                <div>
                                    <h4 class="text-sm font-black text-slate-900 leading-tight">{{ $reader->name }}</h4>
                                    <span class="text-[10px] font-extrabold uppercase text-cyan-600 bg-cyan-100/70 px-2 py-0.5 rounded-md mt-1 inline-block">
                                        Verified Reader
                                    </span>
                                </div>
                            </div>

                            <div class="bg-white p-3.5 rounded-2xl border border-cyan-50 space-y-2 text-xs">
                                <div class="flex justify-between items-center text-slate-600">
                                    <span class="font-medium text-slate-500">Reviews Posted:</span>
                                    <strong class="text-slate-900 font-bold">{{ $reader->reviews_count ?? 0 }} Reviews</strong>
                                </div>
                                <div class="flex justify-between items-center text-slate-600">
                                    <span class="font-medium text-slate-500">Engagement:</span>
                                    <span class="text-cyan-600 font-bold">{{ ($reader->reviews_count ?? 0) > 3 ? 'Active Reader' : 'Casual Explorer' }}</span>
                                </div>
                                <div class="flex justify-between items-center text-slate-600">
                                    <span class="font-medium text-slate-500">Campus Status:</span>
                                    <span class="text-emerald-600 font-bold">Good Standing</span>
                                </div>
                            </div>

                            <div class="pt-2 border-t border-cyan-50 flex items-center justify-between text-[11px] text-slate-400">
                                <span>Joined {{ $reader->created_at->format('M Y') }}</span>
                                <span class="text-cyan-600 font-bold">Reader</span>
                            </div>
                        </div>
                    @empty
                        <div class="col-span-full p-8 text-center text-slate-400 text-xs bg-slate-50 rounded-2xl border border-dashed border-gray-200">
                            No readers registered yet.
                        </div>
                    @endforelse
                </div>
            </section>

            <!-- PENDING SPECIAL EDITIONS FOR ADMIN APPROVAL -->
            @if(isset($pendingEditions) && !$pendingEditions->isEmpty())
                <section class="bg-white p-8 rounded-3xl border border-purple-100 shadow-sm space-y-4">
                    <div class="flex items-center space-x-2">
                        <i class="fa-solid fa-award text-purple-600 text-lg"></i>
                        <h3 class="text-xl font-black text-slate-900 tracking-tight">Pending Special Editions</h3>
                    </div>

                    <div class="grid md:grid-cols-2 gap-4">
                        @foreach($pendingEditions as $ped)
                            <div class="bg-gradient-to-br from-purple-50/70 to-indigo-50/50 p-6 rounded-2xl border border-purple-100 flex flex-col justify-between space-y-4">
                                <div>
                                    <div class="flex items-center justify-between mb-2">
                                        <span class="bg-purple-100 text-purple-700 text-xs font-bold px-3 py-1 rounded-full uppercase">
                                            {{ $ped->theme_tag }}
                                        </span>
                                        <span class="text-xs font-bold text-slate-500">{{ $ped->month_year }}</span>
                                    </div>
                                    <h4 class="text-lg font-bold text-slate-900">{{ $ped->title }}</h4>
                                    <p class="text-xs text-slate-600 mt-1 leading-relaxed">{{ $ped->description }}</p>
                                    <span class="text-[11px] text-slate-400 mt-2 block font-medium">Proposed by: <strong>{{ $ped->user->name ?? 'Author' }}</strong></span>
                                </div>

                                <div class="flex items-center justify-end space-x-2 pt-2 border-t border-purple-100">
                                    <form action="{{ route('editions.approve', $ped->id) }}" method="POST">
                                        @csrf
                                        @method('PUT')
                                        <button type="submit" class="bg-emerald-600 hover:bg-emerald-700 text-white text-xs font-bold px-4 py-2 rounded-xl transition shadow-md shadow-emerald-600/20">
                                            Approve Edition
                                        </button>
                                    </form>

                                    <form action="{{ route('editions.reject', $ped->id) }}" method="POST">
                                        @csrf
                                        @method('PUT')
                                        <button type="submit" class="bg-rose-500 hover:bg-rose-600 text-white text-xs font-bold px-4 py-2 rounded-xl transition shadow-md shadow-rose-500/20">
                                            Reject
                                        </button>
                                    </form>
                                </div>
                            </div>
                        @endforeach
                    </div>
                </section>
            @endif

            <!-- Pending Submissions -->
            <section id="pendingSection" class="bg-white p-8 rounded-3xl border border-gray-100 shadow-sm space-y-6">
                <div class="flex flex-col md:flex-row md:items-center justify-between gap-4">
                    <div>
                        <h3 class="text-xl font-black text-slate-900 tracking-tight">Pending Submissions</h3>
                        <p class="text-xs text-slate-400 mt-1">Review full story text and author bio.</p>
                    </div>

                    <form action="{{ route('dashboard') }}" method="GET" class="flex flex-wrap items-center gap-3">
                        <select name="category" onchange="this.form.submit()" class="px-3 py-2 rounded-xl border border-gray-200 text-xs bg-slate-50 focus:outline-none focus:border-indigo-500">
                            <option value="">All Categories</option>
                            <option value="Stories" {{ request('category') == 'Stories' ? 'selected' : '' }}>Stories</option>
                            <option value="Poems" {{ request('category') == 'Poems' ? 'selected' : '' }}>Poems</option>
                            <option value="Essays" {{ request('category') == 'Essays' ? 'selected' : '' }}>Essays</option>
                            <option value="Tourism & Heritage" {{ request('category') == 'Tourism & Heritage' ? 'selected' : '' }}>Tourism & Heritage</option>
                            <option value="News" {{ request('category') == 'News' ? 'selected' : '' }}>News</option>
                            <option value="Science" {{ request('category') == 'Science' ? 'selected' : '' }}>Science</option>
                        </select>

                        <select name="language" onchange="this.form.submit()" class="px-3 py-2 rounded-xl border border-gray-200 text-xs bg-slate-50 focus:outline-none focus:border-indigo-500">
                            <option value="">All Languages</option>
                            <option value="English" {{ request('language') == 'English' ? 'selected' : '' }}>English</option>
                            <option value="Kannada" {{ request('language') == 'Kannada' ? 'selected' : '' }}>Kannada</option>
                            <option value="Hindi" {{ request('language') == 'Hindi' ? 'selected' : '' }}>Hindi</option>
                            <option value="Sanskrit" {{ request('language') == 'Sanskrit' ? 'selected' : '' }}>Sanskrit</option>
                        </select>
                    </form>
                </div>

                @if($pendingArticles->isEmpty())
                    <div class="p-8 text-center bg-slate-50/60 rounded-2xl border border-dashed border-gray-200 text-slate-400 text-sm">
                        No pending articles awaiting review.
                    </div>
                @else
                    <div class="overflow-x-auto">
                        <table class="w-full text-left text-sm">
                            <thead>
                                <tr class="border-b border-gray-100 text-xs font-bold text-slate-400 uppercase">
                                    <th class="pb-3">Title</th>
                                    <th class="pb-3">Author</th>
                                    <th class="pb-3">Edition</th>
                                    <th class="pb-3">Category</th>
                                    <th class="pb-3">Language</th>
                                    <th class="pb-3 text-right">Actions</th>
                                </tr>
                            </thead>
                            <tbody class="divide-y divide-gray-50">
                                @foreach($pendingArticles as $article)
                                    @php $style = getCategoryStyle($article->category); @endphp
                                    <tr>
                                        <td class="py-4 font-bold text-slate-900">{{ $article->title }}</td>
                                        <td class="py-4 text-xs font-semibold text-slate-700">{{ $article->user->name ?? 'Author' }}</td>
                                        <td class="py-4 text-xs">
                                            @if($article->edition)
                                                <span class="text-purple-700 font-bold bg-purple-50 px-2 py-0.5 rounded-md">{{ $article->edition->title }}</span>
                                            @else
                                                <span class="text-slate-400">—</span>
                                            @endif
                                        </td>
                                        <td class="py-4">
                                            <span class="{{ $style['badge'] }} text-xs font-bold px-2.5 py-0.5 rounded-full">{{ $article->category }}</span>
                                        </td>
                                        <td class="py-4 text-slate-600 text-xs">{{ $article->language }}</td>
                                        <td class="py-4 text-right space-x-2">
                                            <template id="content-admin-{{ $article->id }}">{{ $article->content }}</template>
                                            <template id="bio-admin-{{ $article->id }}">{{ optional($article->user)->bio ?? 'No author bio provided.' }}</template>
                                            <template id="avatar-admin-{{ $article->id }}">{{ optional($article->user)->avatar ? asset('storage/' . $article->user->avatar) : '' }}</template>

                                            <button onclick="openModalFromTemplate('{{ $article->id }}', '{{ addslashes($article->title) }}', '{{ addslashes($article->user->name ?? 'Author') }}', '{{ addslashes($article->category) }}', '{{ addslashes($article->language) }}', 'admin', true)" class="bg-indigo-50 hover:bg-indigo-100 text-indigo-600 text-xs font-bold px-3 py-1.5 rounded-xl transition">
                                                Review
                                            </button>

                                            <form action="{{ route('articles.approve', $article->id) }}" method="POST" class="inline">
                                                @csrf
                                                @method('PUT')
                                                <button type="submit" class="bg-emerald-50 hover:bg-emerald-100 text-emerald-700 text-xs font-bold px-3 py-1.5 rounded-xl transition border border-emerald-200">
                                                    Approve
                                                </button>
                                            </form>

                                            <button type="button" onclick="openRejectReasonModal('{{ $article->id }}', '{{ addslashes($article->title) }}')" class="bg-rose-50 hover:bg-rose-100 text-rose-700 text-xs font-bold px-3 py-1.5 rounded-xl transition border border-rose-200">
                                                Reject
                                            </button>
                                        </td>
                                    </tr>
                                @endforeach
                            </tbody>
                        </table>
                    </div>
                @endif
            </section>
        @endif

    </main>

    <!-- ==================== ADMIN INTERACTIVE MODALS ==================== -->

    <!-- Authors Directory Modal -->
    <div id="authorsModal" class="fixed inset-0 bg-slate-900/60 backdrop-blur-md hidden items-center justify-center p-4 z-50">
        <div class="bg-white max-w-2xl w-full rounded-3xl p-6 space-y-4 max-h-[85vh] flex flex-col shadow-2xl">
            <div class="flex items-center justify-between border-b border-gray-100 pb-3">
                <h3 class="text-base font-black text-slate-900 flex items-center gap-2">
                    <i class="fa-solid fa-user-pen text-purple-600"></i> Registered Authors ({{ count($allAuthors ?? []) }})
                </h3>
                <button onclick="closeAdminModal('authorsModal')" class="text-slate-400 hover:text-slate-600 text-lg"><i class="fa-solid fa-xmark"></i></button>
            </div>
            <div class="overflow-y-auto divide-y divide-gray-50 flex-grow pr-1">
                @forelse($allAuthors ?? [] as $author)
                    <div class="py-3 flex items-center justify-between">
                        <div class="flex items-center space-x-3">
                            <div class="w-9 h-9 rounded-xl bg-purple-50 text-purple-600 font-black flex items-center justify-center text-xs">
                                {{ strtoupper(substr($author->name, 0, 1)) }}
                            </div>
                            <div>
                                <h4 class="text-xs font-bold text-slate-900">{{ $author->name }}</h4>
                                <p class="text-[11px] text-slate-400">{{ $author->email }}</p>
                            </div>
                        </div>
                        <span class="text-[10px] bg-purple-50 text-purple-700 font-bold px-2.5 py-1 rounded-full">Author</span>
                    </div>
                @empty
                    <p class="text-center py-8 text-xs text-slate-400">No registered authors found.</p>
                @endforelse
            </div>
        </div>
    </div>

    <!-- Readers Directory Modal -->
    <div id="readersModal" class="fixed inset-0 bg-slate-900/60 backdrop-blur-md hidden items-center justify-center p-4 z-50">
        <div class="bg-white max-w-2xl w-full rounded-3xl p-6 space-y-4 max-h-[85vh] flex flex-col shadow-2xl">
            <div class="flex items-center justify-between border-b border-gray-100 pb-3">
                <h3 class="text-base font-black text-slate-900 flex items-center gap-2">
                    <i class="fa-solid fa-users text-cyan-600"></i> Registered Readers ({{ count($allReaders ?? []) }})
                </h3>
                <button onclick="closeAdminModal('readersModal')" class="text-slate-400 hover:text-slate-600 text-lg"><i class="fa-solid fa-xmark"></i></button>
            </div>
            <div class="overflow-y-auto divide-y divide-gray-50 flex-grow pr-1">
                @forelse($allReaders ?? [] as $reader)
                    <div class="py-3 flex items-center justify-between">
                        <div class="flex items-center space-x-3">
                            <div class="w-9 h-9 rounded-xl bg-cyan-50 text-cyan-600 font-black flex items-center justify-center text-xs">
                                {{ strtoupper(substr($reader->name, 0, 1)) }}
                            </div>
                            <div>
                                <h4 class="text-xs font-bold text-slate-900">{{ $reader->name }}</h4>
                                <p class="text-[11px] text-slate-400">{{ $reader->email }}</p>
                            </div>
                        </div>
                        <span class="text-[10px] bg-slate-100 text-slate-600 font-bold px-2.5 py-1 rounded-full">Reader</span>
                    </div>
                @empty
                    <p class="text-center py-8 text-xs text-slate-400">No readers found.</p>
                @endforelse
            </div>
        </div>
    </div>

    <!-- Published Library Modal (3-Star Rating Assignment) -->
    <div id="publishedModal" class="fixed inset-0 bg-slate-900/60 backdrop-blur-md hidden items-center justify-center p-4 z-50">
        <div class="bg-white max-w-3xl w-full rounded-3xl p-6 space-y-4 max-h-[85vh] flex flex-col shadow-2xl">
            <div class="flex items-center justify-between border-b border-gray-100 pb-3">
                <div>
                    <h3 class="text-base font-black text-slate-900 flex items-center gap-2">
                        <i class="fa-solid fa-star text-amber-500"></i> Curated Library & 3-Star Rankings ({{ count($publishedArticles ?? []) }})
                    </h3>
                    <p class="text-[11px] text-slate-400 mt-0.5">3-Star stories are automatically prioritized and featured first on user dashboards.</p>
                </div>
                <button onclick="closeAdminModal('publishedModal')" class="text-slate-400 hover:text-slate-600 text-lg"><i class="fa-solid fa-xmark"></i></button>
            </div>

            <div class="overflow-y-auto divide-y divide-gray-50 flex-grow pr-1">
                @forelse($publishedArticles ?? [] as $art)
                    @php $currentStars = (int)($art->admin_rating ?? 0); @endphp
                    <div class="py-3.5 flex flex-col sm:flex-row sm:items-center justify-between gap-3">
                        <div class="space-y-1 flex-grow">
                            <div class="flex items-center gap-2">
                                <span class="text-[10px] font-bold bg-emerald-50 text-emerald-700 px-2.5 py-0.5 rounded-full uppercase">{{ $art->category }}</span>
                                <span class="text-[10px] text-slate-400">{{ $art->language }}</span>
                            </div>
                            <h4 class="text-xs font-black text-slate-900">{{ $art->title }}</h4>
                            <p class="text-[11px] text-slate-400">By {{ optional($art->user)->name ?? 'Author' }} &bull; Published {{ $art->updated_at->format('M d, Y') }}</p>
                        </div>

                        <!-- Admin 3-Star Rating Dropdown Form -->
                        <div class="flex items-center space-x-2">
                            <form action="{{ route('articles.rate', $art->id) }}" method="POST" class="flex items-center gap-1.5 bg-slate-50 border border-gray-200 px-2.5 py-1 rounded-xl">
                                @csrf
                                @method('PUT')
                                <span class="text-[10px] font-bold text-slate-500">Rank:</span>
                                <select name="admin_rating" onchange="this.form.submit()" class="text-xs font-bold text-amber-500 bg-transparent focus:outline-none cursor-pointer">
                                    <option value="3" {{ $currentStars === 3 ? 'selected' : '' }}>★★★ (3 Stars - Top)</option>
                                    <option value="2" {{ $currentStars === 2 ? 'selected' : '' }}>★★☆ (2 Stars - Mid)</option>
                                    <option value="1" {{ $currentStars === 1 ? 'selected' : '' }}>★☆☆ (1 Star - Low)</option>
                                    <option value="0" {{ $currentStars === 0 ? 'selected' : '' }}>☆☆☆ (Unrated)</option>
                                </select>
                            </form>

                            <button onclick="viewPublishedArticle('{{ addslashes($art->title) }}', '{{ addslashes($art->category) }}', '{{ addslashes($art->language) }}', '{{ addslashes(optional($art->user)->name ?? 'Author') }}', '{{ addslashes($art->content) }}')" class="text-xs font-bold text-indigo-600 hover:text-indigo-800 bg-indigo-50 px-3 py-1.5 rounded-xl transition flex-shrink-0">
                                Read
                            </button>
                        </div>
                    </div>
                @empty
                    <p class="text-center py-8 text-xs text-slate-400">No published articles found.</p>
                @endforelse
            </div>
        </div>
    </div>

    <!-- Messages Modal -->
    <div id="messagesModal" class="fixed inset-0 bg-slate-900/60 backdrop-blur-md hidden items-center justify-center p-4 z-50">
        <div class="bg-white max-w-2xl w-full rounded-3xl p-6 space-y-4 max-h-[85vh] flex flex-col shadow-2xl">
            <div class="flex items-center justify-between border-b border-gray-100 pb-3">
                <h3 class="text-base font-black text-slate-900 flex items-center gap-2">
                    <i class="fa-solid fa-envelope text-indigo-600"></i> Contact Messages ({{ count($allMessages ?? []) }})
                </h3>
                <button onclick="closeAdminModal('messagesModal')" class="text-slate-400 hover:text-slate-600 text-lg"><i class="fa-solid fa-xmark"></i></button>
            </div>
            <div class="overflow-y-auto divide-y divide-gray-50 flex-grow pr-1">
                @forelse($allMessages ?? [] as $msg)
                    <div class="py-3.5 space-y-1.5">
                        <div class="flex items-center justify-between">
                            <h4 class="text-xs font-bold text-slate-900">{{ $msg->first_name }} {{ $msg->last_name }} <span class="font-normal text-slate-400">({{ $msg->email }})</span></h4>
                            <span class="text-[10px] text-slate-400">{{ $msg->created_at->format('M d, H:i') }}</span>
                        </div>
                        <p class="text-xs font-bold text-indigo-600">{{ $msg->subject }}</p>
                        <p class="text-xs text-slate-600 bg-slate-50 p-3 rounded-xl border border-gray-100 leading-relaxed">{{ $msg->message }}</p>
                    </div>
                @empty
                    <p class="text-center py-8 text-xs text-slate-400">No messages in inbox.</p>
                @endforelse
            </div>
        </div>
    </div>

    <!-- Single Published Article Viewer Modal (For Admin) -->
    <div id="singleArticleModal" class="fixed inset-0 bg-slate-900/60 backdrop-blur-md hidden items-center justify-center p-4 z-50">
        <div class="bg-white max-w-2xl w-full rounded-3xl p-8 space-y-5 max-h-[85vh] overflow-y-auto shadow-2xl">
            <div class="flex items-center justify-between border-b border-gray-100 pb-3">
                <div class="flex items-center gap-2">
                    <span id="viewCategory" class="bg-indigo-50 text-indigo-600 text-xs font-bold px-3 py-1 rounded-full uppercase"></span>
                    <span id="viewLanguage" class="bg-slate-100 text-slate-600 text-xs font-bold px-3 py-1 rounded-full"></span>
                </div>
                <button onclick="closeAdminModal('singleArticleModal')" class="text-slate-400 hover:text-slate-600 text-lg"><i class="fa-solid fa-xmark"></i></button>
            </div>
            <h3 id="viewTitle" class="text-2xl font-black text-slate-900"></h3>
            <p id="viewAuthor" class="text-xs text-slate-400 italic"></p>
            <div id="viewContent" class="text-slate-700 text-sm leading-relaxed whitespace-pre-line bg-slate-50 p-6 rounded-2xl border border-gray-100"></div>
            <div class="flex justify-end">
                <button onclick="closeAdminModal('singleArticleModal')" class="bg-slate-900 text-white font-bold px-5 py-2 rounded-xl text-xs">Close</button>
            </div>
        </div>
    </div>

    <!-- Modal 1: Propose New Special Edition -->
    <div id="newEditionModal" class="fixed inset-0 bg-slate-900/50 backdrop-blur-sm hidden items-center justify-center p-4 z-50">
        <div class="bg-white max-lg w-full rounded-3xl p-6 space-y-4 shadow-2xl">
            <div class="flex items-center justify-between border-b border-gray-100 pb-3">
                <h3 class="font-black text-slate-900 text-lg">Propose Special Edition</h3>
                <button onclick="closeNewEditionModal()" class="text-slate-400 hover:text-slate-600">
                    <i class="fa-solid fa-xmark"></i>
                </button>
            </div>

            <form action="{{ route('editions.store') }}" method="POST" class="space-y-4">
                @csrf
                <div>
                    <label class="block text-xs font-bold text-slate-700 mb-1">Edition Title</label>
                    <input type="text" name="title" required placeholder="e.g., August Independence Day Special Issue" class="w-full px-4 py-2.5 rounded-xl border border-gray-200 text-xs bg-slate-50 focus:outline-none focus:border-indigo-500">
                </div>

                <div class="grid grid-cols-2 gap-3">
                    <div>
                        <label class="block text-xs font-bold text-slate-700 mb-1">Theme Tag</label>
                        <input type="text" name="theme_tag" required placeholder="e.g., Independence Day" class="w-full px-4 py-2.5 rounded-xl border border-gray-200 text-xs bg-slate-50 focus:outline-none focus:border-indigo-500">
                    </div>
                    <div>
                        <label class="block text-xs font-bold text-slate-700 mb-1">Month / Year</label>
                        <input type="text" name="month_year" required placeholder="e.g., August 2026" class="w-full px-4 py-2.5 rounded-xl border border-gray-200 text-xs bg-slate-50 focus:outline-none focus:border-indigo-500">
                    </div>
                </div>

                <div>
                    <label class="block text-xs font-bold text-slate-700 mb-1">Overview / Editor's Note</label>
                    <textarea name="description" rows="3" required placeholder="Describe the focus of this issue..." class="w-full p-3 rounded-xl border border-gray-200 text-xs bg-slate-50 focus:outline-none focus:border-indigo-500 resize-none"></textarea>
                </div>

                <div class="flex justify-end space-x-2 pt-2">
                    <button type="button" onclick="closeNewEditionModal()" class="px-4 py-2 text-xs font-bold text-slate-500 hover:bg-slate-100 rounded-xl transition">Cancel</button>
                    <button type="submit" class="bg-gradient-to-r from-indigo-500 to-purple-600 hover:from-indigo-600 hover:to-purple-700 text-white text-xs font-bold px-5 py-2.5 rounded-xl shadow-md transition">
                        Submit Proposal
                    </button>
                </div>
            </form>
        </div>
    </div>

    <!-- Modal 2: Special Edition Reader Modal -->
    <div id="specialEditionModal" class="fixed inset-0 bg-slate-900/60 backdrop-blur-md hidden items-center justify-center p-4 z-50">
        <div class="bg-white max-w-4xl w-full rounded-3xl p-8 space-y-6 max-h-[90vh] overflow-y-auto shadow-2xl flex flex-col justify-between">
            <div class="flex items-center justify-between border-b border-gray-100 pb-4">
                <div>
                    <div class="flex items-center space-x-2">
                        <span id="seThemeBadge" class="bg-gradient-to-r from-amber-500 to-orange-500 text-white text-[11px] font-black px-3 py-1 rounded-full uppercase tracking-wider"></span>
                        <span id="seMonthYear" class="text-xs font-bold text-slate-400"></span>
                    </div>
                    <h3 id="seTitle" class="text-2xl font-black text-slate-900 mt-1.5 tracking-tight"></h3>
                    <p id="seDesc" class="text-xs text-slate-500 mt-1"></p>
                </div>
                <button onclick="closeSpecialEditionReader()" class="text-slate-400 hover:text-slate-600 text-xl">
                    <i class="fa-solid fa-xmark"></i>
                </button>
            </div>

            <div id="seArticlesContainer" class="space-y-6 flex-grow"></div>

            <div class="pt-4 border-t border-gray-100 flex justify-end">
                <button onclick="closeSpecialEditionReader()" class="bg-slate-900 hover:bg-slate-800 text-white font-bold px-6 py-2.5 rounded-xl text-xs transition">
                    Close Issue
                </button>
            </div>
        </div>
    </div>

    <!-- Modal 3: Article Preview, Review & Reader Ratings Modal -->
    <div id="adminReviewModal" class="fixed inset-0 bg-slate-900/50 backdrop-blur-sm hidden items-center justify-center p-4 z-50">
        <div class="bg-white max-w-3xl w-full rounded-3xl p-8 space-y-6 max-h-[90vh] overflow-y-auto shadow-2xl">
            <div class="flex items-center justify-between border-b border-gray-100 pb-4">
                <div class="flex items-center space-x-2">
                    <span id="modalCategory" class="text-xs font-bold px-3 py-1 rounded-full uppercase"></span>
                    <span id="modalLanguage" class="bg-slate-100 text-slate-600 text-xs font-bold px-3 py-1 rounded-full"></span>
                </div>
                <button onclick="closeAdminReviewModal()" class="text-slate-400 hover:text-slate-600 text-lg">
                    <i class="fa-solid fa-xmark"></i>
                </button>
            </div>

            <h3 id="modalTitle" class="text-2xl font-black text-slate-900 tracking-tight leading-snug"></h3>

            <div class="bg-slate-50 p-5 rounded-2xl border border-gray-100 flex items-start space-x-4">
                <div id="modalAvatarContainer" class="flex-shrink-0"></div>
                <div class="space-y-1">
                    <h4 id="modalAuthor" class="text-sm font-bold text-slate-900"></h4>
                    <p id="modalBio" class="text-xs text-slate-500 leading-relaxed italic"></p>
                </div>
            </div>

            <div>
                <span class="text-[10px] font-black text-slate-400 uppercase tracking-wider block mb-2">Content</span>
                <div id="modalContent" class="text-slate-700 text-sm leading-relaxed whitespace-pre-line bg-slate-50/50 p-6 rounded-2xl border border-gray-100"></div>
            </div>

            <!-- Reader Reviews Section (Visible for Readers & Authors) -->
            <div id="modalReviewsSection" class="pt-6 border-t border-gray-100 space-y-4">
                <h4 class="text-sm font-black text-slate-900 flex items-center gap-2">
                    <i class="fa-solid fa-star text-amber-400"></i> Reader Reviews & Feedback
                </h4>

                <div id="modalReviewsFeed" class="space-y-2.5 max-h-48 overflow-y-auto pr-1"></div>

                <!-- Submit Review Form -->
                <form id="modalReviewForm" method="POST" class="bg-slate-50 p-4 rounded-2xl border border-gray-100 space-y-3">
                    @csrf
                    <div class="flex items-center space-x-3">
                        <span class="text-xs font-bold text-slate-700">Your Rating:</span>
                        <select name="rating" required class="text-xs bg-white border border-gray-200 rounded-lg px-2.5 py-1 font-bold text-amber-500">
                            <option value="5">&#9733;&#9733;&#9733;&#9733;&#9733; (5/5)</option>
                            <option value="4">&#9733;&#9733;&#9733;&#9733; (4/5)</option>
                            <option value="3">&#9733;&#9733;&#9733; (3/5)</option>
                            <option value="2">&#9733;&#9733; (2/5)</option>
                            <option value="1">&#9733; (1/5)</option>
                        </select>
                    </div>
                    <textarea name="comment" rows="2" required placeholder="Write your review or thoughts on this story..." class="w-full text-xs p-3 rounded-xl bg-white border border-gray-200 focus:outline-none focus:border-indigo-500 resize-none"></textarea>
                    <div class="flex justify-end">
                        <button type="submit" class="bg-indigo-600 hover:bg-indigo-700 text-white font-bold text-xs px-4 py-2 rounded-xl transition shadow-sm">
                            Post Review
                        </button>
                    </div>
                </form>
            </div>

            <!-- Editorial Actions (Visible for Admin Review) -->
            <div id="modalActionFooter" class="flex items-center justify-end space-x-3 pt-2">
                <form id="modalApproveForm" method="POST" class="inline">
                    @csrf
                    @method('PUT')
                    <button type="submit" class="bg-emerald-600 hover:bg-emerald-700 text-white font-bold px-5 py-2.5 rounded-xl text-xs transition shadow-md shadow-emerald-600/20">
                        Approve Article
                    </button>
                </form>

                <button type="button" onclick="openRejectFromPreviewModal()" class="bg-rose-500 hover:bg-rose-600 text-white font-bold px-5 py-2.5 rounded-xl text-xs transition shadow-md shadow-rose-500/20">
                    Reject Article
                </button>
            </div>
        </div>
    </div>

    <!-- Modal 4: Rejection Reason Modal -->
    <div id="rejectReasonModal" class="fixed inset-0 bg-slate-900/50 backdrop-blur-sm hidden items-center justify-center p-4 z-50">
        <div class="bg-white max-w-lg w-full rounded-3xl p-6 space-y-4 shadow-2xl">
            <div class="flex items-center justify-between border-b border-gray-100 pb-3">
                <h3 class="font-bold text-slate-900 text-lg">Rejection Feedback</h3>
                <button onclick="closeRejectReasonModal()" class="text-slate-400 hover:text-slate-600">
                    <i class="fa-solid fa-xmark"></i>
                </button>
            </div>

            <p class="text-xs text-slate-500">
                Please provide feedback for rejecting <strong id="rejectArticleTitle" class="text-slate-800"></strong>.
            </p>

            <form id="rejectReasonForm" method="POST" class="space-y-4">
                @csrf
                @method('PUT')
                <div>
                    <textarea name="admin_feedback" rows="4" required placeholder="Type reason here..." class="w-full p-3.5 rounded-xl border border-gray-200 text-xs bg-slate-50 focus:outline-none focus:border-rose-400 resize-none"></textarea>
                </div>

                <div class="flex justify-end space-x-2 pt-2">
                    <button type="button" onclick="closeRejectReasonModal()" class="px-4 py-2 text-xs font-bold text-slate-500 hover:bg-slate-100 rounded-xl transition">Cancel</button>
                    <button type="submit" class="bg-rose-500 hover:bg-rose-600 text-white text-xs font-bold px-5 py-2 rounded-xl shadow-md transition">
                        Submit Rejection
                    </button>
                </div>
            </form>
        </div>
    </div>

    <!-- JavaScript Handlers -->
    <script>
        let currentReviewArticleId = null;
        let currentReviewArticleTitle = '';

        function toggleNotifications(event) {
            event.stopPropagation();
            document.getElementById('notificationMenu').classList.toggle('hidden');
        }

        function closeNotificationsOnClickOutside(event) {
            const dropdown = document.getElementById('notificationDropdown');
            const menu = document.getElementById('notificationMenu');
            if (dropdown && !dropdown.contains(event.target)) {
                menu.classList.add('hidden');
            }
        }

        function toggleMemberDirectory(type) {
            const authorsGrid = document.getElementById('directoryAuthorsGrid');
            const readersGrid = document.getElementById('directoryReadersGrid');

            if (type === 'authors') {
                authorsGrid.classList.remove('hidden');
                readersGrid.classList.add('hidden');
            } else {
                authorsGrid.classList.add('hidden');
                readersGrid.classList.remove('hidden');
            }
        }

        function openAdminModal(id) {
            const modal = document.getElementById(id);
            if (modal) {
                modal.classList.remove('hidden');
                modal.classList.add('flex');
            }
        }

        function closeAdminModal(id) {
            const modal = document.getElementById(id);
            if (modal) {
                modal.classList.add('hidden');
                modal.classList.remove('flex');
            }
        }

        function viewPublishedArticle(title, category, language, author, content) {
            document.getElementById('viewTitle').innerText = title;
            document.getElementById('viewCategory').innerText = category;
            document.getElementById('viewLanguage').innerText = 'Language: ' + language;
            document.getElementById('viewAuthor').innerText = 'By ' + author;
            document.getElementById('viewContent').innerText = content;

            closeAdminModal('publishedModal');
            openAdminModal('singleArticleModal');
        }

        function openNewEditionModal() {
            document.getElementById('newEditionModal').classList.remove('hidden');
            document.getElementById('newEditionModal').classList.add('flex');
        }

        function closeNewEditionModal() {
            document.getElementById('newEditionModal').classList.add('hidden');
            document.getElementById('newEditionModal').classList.remove('flex');
        }

        function openSpecialEditionReader(editionId) {
            const container = document.getElementById('edition-data-' + editionId);
            if (!container) return;

            document.getElementById('seTitle').innerText = container.getAttribute('data-title');
            document.getElementById('seThemeBadge').innerText = container.getAttribute('data-theme');
            document.getElementById('seMonthYear').innerText = container.getAttribute('data-month');
            document.getElementById('seDesc').innerText = container.getAttribute('data-desc');

            const articles = container.getElementsByClassName('edition-article-item');
            const target = document.getElementById('seArticlesContainer');
            target.innerHTML = '';

            if (articles.length === 0) {
                target.innerHTML = '<div class="p-8 text-center bg-slate-50 rounded-2xl text-slate-400 text-xs">No articles published in this edition yet.</div>';
            } else {
                Array.from(articles).forEach((art, index) => {
                    const title = art.getAttribute('data-title');
                    const category = art.getAttribute('data-category');
                    const language = art.getAttribute('data-language');
                    const author = art.getAttribute('data-author');
                    const avatar = art.getAttribute('data-avatar');
                    const bio = art.getAttribute('data-bio');
                    const content = art.querySelector('.edition-art-content').innerHTML;

                    const card = document.createElement('div');
                    card.className = 'bg-gradient-to-br from-slate-50 to-indigo-50/30 p-6 rounded-2xl border border-indigo-100/60 space-y-4';
                    card.innerHTML = `
                        <div class="flex items-center justify-between">
                            <div class="flex items-center space-x-2">
                                <span class="bg-indigo-100 text-indigo-700 text-[11px] font-bold px-2.5 py-0.5 rounded-full uppercase">${category}</span>
                                <span class="text-xs text-slate-400"><i class="fa-solid fa-globe mr-1"></i> ${language}</span>
                            </div>
                            <span class="text-[10px] font-bold text-indigo-500 uppercase tracking-wider">Story #${index + 1}</span>
                        </div>

                        <h4 class="text-xl font-bold text-slate-900">${title}</h4>

                        <div class="flex items-center space-x-3 bg-white p-3 rounded-xl border border-gray-100">
                            ${avatar ? `<img src="${avatar}" class="w-8 h-8 rounded-full object-cover border border-gray-200">` : `<div class="w-8 h-8 bg-indigo-50 text-indigo-600 rounded-full flex items-center justify-center font-bold text-xs">${author.charAt(0).toUpperCase()}</div>`}
                            <div>
                                <p class="text-xs font-bold text-slate-900">${author}</p>
                                <p class="text-[10px] text-slate-400 italic">${bio}</p>
                            </div>
                        </div>

                        <div class="text-slate-700 text-xs leading-relaxed whitespace-pre-line bg-white p-5 rounded-xl border border-gray-100">
                            ${content}
                        </div>
                    `;
                    target.appendChild(card);
                });
            }

            document.getElementById('specialEditionModal').classList.remove('hidden');
            document.getElementById('specialEditionModal').classList.add('flex');
        }

        function closeSpecialEditionReader() {
            document.getElementById('specialEditionModal').classList.add('hidden');
            document.getElementById('specialEditionModal').classList.remove('flex');
        }

        function openModalFromTemplate(id, title, author, category, language, prefix, showActions) {
            currentReviewArticleId = id;
            currentReviewArticleTitle = title;

            const content = document.getElementById('content-' + prefix + '-' + id).innerHTML;
            const bio = document.getElementById('bio-' + prefix + '-' + id).innerHTML;
            const avatarUrl = document.getElementById('avatar-' + prefix + '-' + id).innerHTML.trim();

            document.getElementById('modalTitle').innerText = title;
            document.getElementById('modalAuthor').innerText = author;
            document.getElementById('modalBio').innerText = bio;
            document.getElementById('modalCategory').innerText = category;
            document.getElementById('modalCategory').className = 'bg-indigo-50 text-indigo-600 text-xs font-bold px-3 py-1 rounded-full uppercase';
            document.getElementById('modalLanguage').innerText = 'Language: ' + language;
            document.getElementById('modalContent').innerHTML = content;

            const avatarContainer = document.getElementById('modalAvatarContainer');
            if (avatarUrl) {
                avatarContainer.innerHTML = `<img src="${avatarUrl}" class="w-12 h-12 rounded-full object-cover border border-gray-200">`;
            } else {
                avatarContainer.innerHTML = `
                    <div class="w-12 h-12 bg-indigo-100 text-indigo-600 rounded-full flex items-center justify-center font-bold text-base">
                        ${author.charAt(0).toUpperCase()}
                    </div>
                `;
            }

            document.getElementById('modalReviewsSection').classList.add('hidden');

            if (showActions) {
                document.getElementById('modalApproveForm').action = '/articles/' + id + '/approve';
                document.getElementById('modalActionFooter').classList.remove('hidden');
            } else {
                document.getElementById('modalActionFooter').classList.add('hidden');
            }

            document.getElementById('adminReviewModal').classList.remove('hidden');
            document.getElementById('adminReviewModal').classList.add('flex');
        }

        function openModalWithReviews(id, title, author, category, language, prefix, showActions) {
            openModalFromTemplate(id, title, author, category, language, prefix, showActions);

            const reviewsSource = document.getElementById('reviews-' + prefix + '-' + id);
            const reviewsFeed = document.getElementById('modalReviewsFeed');
            if (reviewsSource && reviewsFeed) {
                reviewsFeed.innerHTML = reviewsSource.innerHTML;
            }

            document.getElementById('modalReviewForm').action = '/articles/' + id + '/reviews';
            document.getElementById('modalReviewsSection').classList.remove('hidden');
        }

        function closeAdminReviewModal() {
            document.getElementById('adminReviewModal').classList.add('hidden');
            document.getElementById('adminReviewModal').classList.remove('flex');
        }

        function openRejectReasonModal(id, title) {
            document.getElementById('rejectArticleTitle').innerText = '"' + title + '"';
            document.getElementById('rejectReasonForm').action = '/articles/' + id + '/reject';
            document.getElementById('rejectReasonModal').classList.remove('hidden');
            document.getElementById('rejectReasonModal').classList.add('flex');
        }

        function openRejectFromPreviewModal() {
            closeAdminReviewModal();
            openRejectReasonModal(currentReviewArticleId, currentReviewArticleTitle);
        }

        function closeRejectReasonModal() {
            document.getElementById('rejectReasonModal').classList.add('hidden');
            document.getElementById('rejectReasonModal').classList.remove('flex');
        }

        function openNotificationModal(idx, title, author, category, language) {
            document.getElementById('modalTitle').innerText = title;
            document.getElementById('modalAuthor').innerText = author;
            document.getElementById('modalBio').innerText = document.getElementById('notif-bio-' + idx).innerHTML;
            document.getElementById('modalCategory').innerText = category;
            document.getElementById('modalCategory').className = 'bg-indigo-50 text-indigo-600 text-xs font-bold px-3 py-1 rounded-full uppercase';
            document.getElementById('modalLanguage').innerText = 'Language: ' + language;
            document.getElementById('modalContent').innerHTML = document.getElementById('notif-content-' + idx).innerHTML;

            const avatarUrl = document.getElementById('notif-avatar-' + idx).innerHTML.trim();
            const avatarContainer = document.getElementById('modalAvatarContainer');
            if (avatarUrl) {
                avatarContainer.innerHTML = `<img src="${avatarUrl}" class="w-12 h-12 rounded-full object-cover border border-gray-200">`;
            } else {
                avatarContainer.innerHTML = `
                    <div class="w-12 h-12 bg-indigo-100 text-indigo-600 rounded-full flex items-center justify-center font-bold text-base">
                        ${author.charAt(0).toUpperCase()}
                    </div>
                `;
            }

            document.getElementById('modalActionFooter').classList.add('hidden');
            document.getElementById('modalReviewsSection').classList.add('hidden');
            document.getElementById('adminReviewModal').classList.remove('hidden');
            document.getElementById('adminReviewModal').classList.add('flex');
        }
    </script>

    <footer class="py-6 text-center text-xs text-slate-400 border-t border-gray-100 bg-white">
        &copy; {{ date('Y') }} Inkwell E-MAGAZINE. All rights reserved.
    </footer>

</body>
</html>