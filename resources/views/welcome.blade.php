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
    <title>Inkwell - Modern Campus E-Magazine</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css" rel="stylesheet">
</head>
<body class="bg-[#F8F9FD] text-slate-800 font-sans antialiased min-h-screen flex flex-col justify-between" onclick="closeNotificationsOnClickOutside(event)">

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

            <nav class="hidden md:flex items-center space-x-8 text-xs font-bold text-slate-600 uppercase tracking-wider">
                <a href="{{ route('home') }}" class="text-indigo-600 font-extrabold">Home</a>
                <a href="#special-editions" class="hover:text-indigo-600 transition">Special Editions</a>
                <a href="#categories-section" class="hover:text-indigo-600 transition">Categories</a>
                <a href="#about-section" class="hover:text-indigo-600 transition">About</a>
                <a href="#contact-section" class="hover:text-indigo-600 transition">Contact</a>
            </nav>

            <div class="flex items-center space-x-4">
                <!-- Notifications Dropdown -->
                <div class="relative" id="notificationDropdown">
                    <button onclick="toggleNotifications(event)" class="relative p-2.5 text-slate-500 hover:text-indigo-600 transition rounded-2xl hover:bg-slate-50 border border-gray-100">
                        <i class="fa-solid fa-bell text-sm"></i>
                        @if(isset($notifications) && count($notifications) > 0)
                            <span class="absolute top-1.5 right-1.5 w-2.5 h-2.5 bg-rose-500 rounded-full ring-2 ring-white"></span>
                        @endif
                    </button>

                    <div id="notificationMenu" class="hidden absolute right-0 mt-3 w-80 sm:w-96 bg-white rounded-3xl shadow-2xl border border-gray-100 z-50 py-3 space-y-2">
                        <div class="px-5 pb-2.5 border-b border-gray-100 flex items-center justify-between">
                            <h4 class="font-black text-xs text-slate-800 uppercase tracking-wider">Live Campus Feed</h4>
                            <span class="text-[10px] text-indigo-600 font-bold bg-indigo-50 px-2 py-0.5 rounded-full">New Updates</span>
                        </div>
                        <div class="max-h-80 overflow-y-auto divide-y divide-gray-50 text-xs">
                            @if(isset($notifications) && count($notifications) > 0)
                                @foreach($notifications as $idx => $notif)
                                    <div class="px-5 py-3.5 hover:bg-indigo-50/40 cursor-pointer transition flex space-x-3 items-start group">
                                        <div class="w-8 h-8 rounded-xl bg-indigo-50 text-indigo-600 group-hover:bg-indigo-600 group-hover:text-white transition flex items-center justify-center flex-shrink-0 mt-0.5">
                                            <i class="fa-solid {{ $notif['icon'] }}"></i>
                                        </div>
                                        <div class="flex-grow">
                                            <p class="font-bold text-slate-800 group-hover:text-indigo-600 transition">{{ $notif['title'] }}</p>
                                            <p class="text-slate-500 text-[11px] mt-0.5 leading-snug">{{ $notif['message'] }}</p>
                                            <span class="text-[10px] text-slate-400 mt-1 block font-medium">{{ $notif['time'] }}</span>
                                        </div>
                                    </div>
                                @endforeach
                            @else
                                <div class="px-4 py-8 text-center text-slate-400">No active updates right now.</div>
                            @endif
                        </div>
                    </div>
                </div>

                @auth
                    <a href="{{ route('dashboard') }}" class="bg-indigo-50 text-indigo-600 border border-indigo-100 font-bold text-xs px-4 py-2 rounded-xl hover:bg-indigo-100 transition shadow-sm">
                        Dashboard
                    </a>
                @else
                    <a href="{{ route('login') }}" class="text-xs font-bold text-slate-700 hover:text-indigo-600 transition px-2">Log In</a>
                    <a href="{{ route('register') }}" class="bg-indigo-600 hover:bg-indigo-700 text-white font-bold text-xs px-5 py-2.5 rounded-xl transition shadow-md shadow-indigo-600/20">
                        Get Started
                    </a>
                @endauth
            </div>
        </div>
    </header>

    <!-- Main Content Area -->
    <main class="max-w-7xl mx-auto px-6 py-10 w-full flex-grow space-y-16">

        @if(session('contact_success'))
            <div class="bg-emerald-50 border border-emerald-200 text-emerald-800 text-xs p-4 rounded-2xl flex items-center space-x-2.5 shadow-sm">
                <i class="fa-solid fa-circle-check text-emerald-500 text-sm"></i>
                <span class="font-bold">{{ session('contact_success') }}</span>
            </div>
        @endif

        <!-- HERO SECTION -->
        <section class="grid lg:grid-cols-2 gap-10 items-center">
            <div class="space-y-6">
                <div class="inline-flex items-center gap-2 bg-purple-50 border border-purple-100 text-purple-700 text-[11px] font-black px-3.5 py-1 rounded-full uppercase tracking-wider">
                    <span class="w-2 h-2 rounded-full bg-purple-500 animate-ping"></span>
                    <span>Volume 5 &bull; Now Live</span>
                </div>
                
                <h1 class="text-4xl sm:text-5xl lg:text-6xl font-black text-slate-900 leading-[1.1] tracking-tight">
                    Where student <br><span class="text-transparent bg-clip-text bg-gradient-to-r from-indigo-600 via-purple-600 to-rose-500">voices shine.</span>
                </h1>

                <p class="text-slate-500 text-sm md:text-base leading-relaxed max-w-lg">
                    A modern, multilingual E-Magazine platform for schools and colleges. Write, review, publish and read curated special editions — all in one place.
                </p>

                <!-- Search Bar -->
                <form action="{{ route('home') }}#search-results" method="GET" class="relative max-w-md w-full flex items-center">
                    <input 
                        type="text" 
                        name="search" 
                        value="{{ request('search') }}" 
                        placeholder="Search book title, author, science, poems..." 
                        class="w-full pl-11 pr-24 py-3.5 bg-white border border-gray-200 rounded-2xl text-xs font-medium focus:outline-none focus:border-indigo-500 shadow-sm"
                    >
                    <i class="fa-solid fa-magnifying-glass absolute left-4 text-slate-400 text-xs"></i>

                    @if(request('search'))
                        <a href="{{ route('home') }}#search-results" class="absolute right-24 text-slate-400 hover:text-slate-600 text-xs px-1" title="Clear Search">
                            <i class="fa-solid fa-xmark"></i>
                        </a>
                    @endif

                    <button type="submit" class="absolute right-1.5 bg-indigo-600 hover:bg-indigo-700 text-white font-bold text-xs px-5 py-2.5 rounded-xl transition shadow-md">
                        Search
                    </button>
                </form>
            </div>

            <!-- Hero Visual Card -->
            <div class="relative bg-gradient-to-tr from-indigo-950 via-slate-900 to-purple-950 p-7 rounded-3xl text-white shadow-2xl space-y-5 overflow-hidden">
                <div class="aspect-video w-full rounded-2xl overflow-hidden bg-slate-800 border border-white/10 relative">
                    <img src="https://images.unsplash.com/photo-1506703719100-a0f3a48c0f86?auto=format&fit=crop&w=1200&q=80" class="w-full h-full object-cover">
                    <span class="absolute bottom-3 left-3 bg-black/60 backdrop-blur-md text-[10px] font-black uppercase tracking-widest text-indigo-200 px-3 py-1 rounded-full border border-white/20">
                        Featured Magazine Issue
                    </span>
                </div>
                <div class="flex items-center justify-between text-xs text-slate-300">
                    <span class="font-semibold">Curated by Editorial Board</span>
                    <span class="text-indigo-400 font-bold">Campus Edition</span>
                </div>
            </div>
        </section>

        <!-- SPOTLIGHT SEARCH RESULT SECTION -->
        <div id="search-results" class="scroll-mt-24 space-y-6">
            @if(!empty($search))
                <div class="flex items-center justify-between bg-indigo-50/70 border border-indigo-100 p-4 rounded-2xl">
                    <div class="flex items-center gap-2 text-xs text-indigo-900">
                        <i class="fa-solid fa-magnifying-glass text-indigo-600"></i>
                        <span>Showing search results for: <strong>"{{ $search }}"</strong></span>
                        <span class="bg-indigo-100 text-indigo-700 font-bold px-2 py-0.5 rounded-full text-[10px] ml-1">
                            {{ $approvedArticles->count() }} found
                        </span>
                    </div>
                    <a href="{{ route('home') }}" class="text-xs font-bold text-indigo-600 hover:underline flex items-center gap-1">
                        Clear filter <i class="fa-solid fa-xmark"></i>
                    </a>
                </div>

                @if($approvedArticles->isNotEmpty())
                    @php 
                        $spotlight = $approvedArticles->first();
                        $spotStars = (int)($spotlight->admin_rating ?? 0);
                    @endphp

                    <!-- BEST MATCH SPOTLIGHT HEADLINE CARD -->
                    <div class="bg-gradient-to-br from-white via-indigo-50/30 to-purple-50/40 p-8 rounded-3xl border-2 border-indigo-200 shadow-xl space-y-6">
                        <div class="flex flex-wrap items-center justify-between gap-3 border-b border-indigo-100 pb-4">
                            <div class="flex items-center gap-2">
                                <span class="bg-indigo-600 text-white text-[10px] font-black px-3 py-1 rounded-full uppercase tracking-wider flex items-center gap-1">
                                    <i class="fa-solid fa-bolt"></i> Best Match
                                </span>
                                <span class="bg-white border border-gray-200 text-slate-700 text-xs font-bold px-3 py-1 rounded-full uppercase">
                                    {{ $spotlight->category }}
                                </span>
                                <span class="text-xs font-semibold text-slate-500">
                                    <i class="fa-solid fa-globe mr-1"></i> {{ $spotlight->language }}
                                </span>
                            </div>

                            @if($spotStars > 0)
                                <div class="flex items-center gap-1 bg-amber-50 border border-amber-200 text-amber-600 text-xs font-black px-3 py-1 rounded-xl">
                                    <span class="text-amber-500">
                                        @for($i = 1; $i <= $spotStars; $i++) ★ @endfor
                                    </span>
                                    <span class="text-[10px] uppercase ml-1">Editorial Choice</span>
                                </div>
                            @endif
                        </div>

                        <!-- Headline -->
                        <div class="space-y-2">
                            <h2 class="text-3xl sm:text-4xl font-black text-slate-900 tracking-tight leading-tight">
                                {{ $spotlight->title }}
                            </h2>
                            @if($spotlight->edition)
                                <span class="text-xs text-purple-700 font-bold bg-purple-100/70 px-2.5 py-0.5 rounded-md inline-block">
                                    Part of Special Edition: {{ $spotlight->edition->title }}
                                </span>
                            @endif
                        </div>

                        <!-- Author Details & Bio -->
                        <div class="flex items-start space-x-3.5 bg-white p-4 rounded-2xl border border-indigo-100/80 shadow-sm">
                            @if(optional($spotlight->user)->avatar)
                                <img src="{{ asset('storage/' . $spotlight->user->avatar) }}" class="w-11 h-11 rounded-2xl object-cover border border-indigo-200">
                            @else
                                <div class="w-11 h-11 rounded-2xl bg-indigo-100 text-indigo-700 flex items-center justify-center font-black text-base flex-shrink-0">
                                    {{ strtoupper(substr($spotlight->user->name ?? 'A', 0, 1)) }}
                                </div>
                            @endif
                            <div class="space-y-0.5">
                                <div class="flex items-center gap-2">
                                    <h4 class="text-sm font-black text-slate-900">{{ $spotlight->user->name ?? 'Campus Author' }}</h4>
                                    <span class="text-[10px] text-slate-400 font-medium">Contributor</span>
                                </div>
                                <p class="text-xs text-slate-500 italic leading-snug">
                                    {{ optional($spotlight->user)->bio ?? 'Active student contributor writing for the campus e-magazine.' }}
                                </p>
                            </div>
                        </div>

                        <!-- Article Preview -->
                        <div class="space-y-1">
                            <span class="text-[10px] font-black uppercase text-slate-400 tracking-wider">Preview / Abstract</span>
                            <p class="text-slate-600 text-sm leading-relaxed line-clamp-3 bg-white/70 p-4 rounded-xl border border-gray-100">
                                {{ $spotlight->content }}
                            </p>
                        </div>

                        <!-- Metadata & Read Button -->
                        <div class="flex flex-wrap items-center justify-between gap-3 pt-2">
                            <span class="text-xs text-slate-500 font-medium flex items-center gap-1.5">
                                <i class="fa-regular fa-calendar-check text-slate-400"></i>
                                Published on <strong>{{ $spotlight->created_at->format('M d, Y') }}</strong>
                            </span>

                            <template id="content-spotlight-{{ $spotlight->id }}">{{ $spotlight->content }}</template>
                            <template id="bio-spotlight-{{ $spotlight->id }}">{{ optional($spotlight->user)->bio ?? 'No author bio available.' }}</template>
                            <template id="avatar-spotlight-{{ $spotlight->id }}">{{ optional($spotlight->user)->avatar ? asset('storage/' . $spotlight->user->avatar) : '' }}</template>

                            <div id="reviews-spotlight-{{ $spotlight->id }}" class="hidden">
                                @forelse($spotlight->reviews ?? [] as $rev)
                                    <div class="p-3 bg-white rounded-xl border border-gray-100 space-y-1">
                                        <div class="flex items-center justify-between">
                                            <span class="font-bold text-slate-800 text-xs">{{ optional($rev->user)->name ?? 'Reader' }}</span>
                                            <span class="text-amber-500 font-bold text-xs">&#9733; {{ $rev->rating }}/5</span>
                                        </div>
                                        <p class="text-[11px] text-slate-600">{{ $rev->comment }}</p>
                                    </div>
                                @empty
                                    <p class="text-xs text-slate-400 italic">No reviews yet.</p>
                                @endforelse
                            </div>

                            <button onclick="openModalWithReviews('{{ $spotlight->id }}', '{{ addslashes($spotlight->title) }}', '{{ addslashes($spotlight->user->name ?? 'Campus Author') }}', '{{ addslashes($spotlight->category) }}', '{{ addslashes($spotlight->language) }}', 'spotlight', false)" class="bg-indigo-600 hover:bg-indigo-700 text-white text-xs font-black px-6 py-2.5 rounded-xl transition shadow-md flex items-center gap-2">
                                <span>Read Full Story</span>
                                <i class="fa-solid fa-arrow-right text-[10px]"></i>
                            </button>
                        </div>
                    </div>
                @else
                    <div class="p-12 text-center bg-white rounded-3xl border border-dashed border-gray-200 text-slate-400 text-sm">
                        No matching articles found for "{{ $search }}". Try another keyword or clear search.
                    </div>
                @endif
            @endif
        </div>

        <!-- SPECIAL EDITIONS SHOWCASE -->
        <section id="special-editions" class="space-y-6">
            <div class="flex items-center space-x-3">
                <span class="w-2.5 h-6 bg-gradient-to-b from-amber-500 to-orange-600 rounded-full"></span>
                <h3 class="text-2xl font-black text-slate-900 tracking-tight">Special Curated Editions</h3>
            </div>

            @if($approvedEditions->isEmpty())
                <div class="p-10 text-center bg-white rounded-3xl border border-dashed border-gray-200 text-slate-400 text-xs">
                    No special editions published yet.
                </div>
            @else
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

                        <!-- Data Store for Special Edition Reader -->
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
            @endif
        </section>

        <!-- ==================== CATEGORIES & ARTICLES SECTION ==================== -->
        <section id="categories-section" class="scroll-mt-24 space-y-6">
            <div class="flex flex-col md:flex-row md:items-center justify-between gap-4">
                <div>
                    <h3 class="text-2xl font-black text-slate-900 tracking-tight">Browse by Categories</h3>
                    <p class="text-xs text-slate-400 mt-1">Select any category button to filter stories, essays, and poems.</p>
                </div>
                <span class="text-xs font-bold text-slate-600 bg-white border border-gray-200 px-3 py-1 rounded-xl shadow-sm self-start md:self-auto">
                    {{ $approvedArticles->count() }} Articles
                </span>
            </div>

            <!-- Interactive Category Filter Pills -->
            <div class="flex flex-wrap items-center gap-2 pt-1 pb-2">
                @php
                    $activeCat = request('category', '');
                    $categoriesList = ['Stories', 'Poems', 'Essays', 'Science', 'Tourism & Heritage', 'News'];
                @endphp

                <!-- All Button -->
                <a href="{{ route('home') }}#categories-section" 
                   class="px-4 py-2 rounded-xl text-xs font-bold transition shadow-sm {{ empty($activeCat) ? 'bg-indigo-600 text-white shadow-indigo-600/20' : 'bg-white text-slate-600 border border-gray-200 hover:border-indigo-300 hover:text-indigo-600' }}">
                    <i class="fa-solid fa-layer-group mr-1.5 text-[11px]"></i> All Stories
                </a>

                @foreach($categoriesList as $c)
                    <a href="{{ route('home', ['category' => $c]) }}#categories-section" 
                       class="px-4 py-2 rounded-xl text-xs font-bold transition shadow-sm {{ $activeCat === $c ? 'bg-indigo-600 text-white shadow-indigo-600/20' : 'bg-white text-slate-600 border border-gray-200 hover:border-indigo-300 hover:text-indigo-600' }}">
                        {{ $c }}
                    </a>
                @endforeach
            </div>

            @if($approvedArticles->isEmpty())
                <div class="p-12 text-center bg-white rounded-3xl border border-dashed border-gray-200 text-slate-400 text-sm">
                    No articles found in this category. Click <strong>"All Stories"</strong> to see all publications.
                </div>
            @else
                <div class="grid md:grid-cols-2 lg:grid-cols-3 gap-6">
                    @foreach($approvedArticles as $book)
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
                                        @if($adminStars > 0)
                                            <span class="text-[11px] font-black text-amber-600 bg-amber-50 px-2 py-0.5 rounded-lg border border-amber-200 flex items-center gap-1" title="Editorial Board: {{ $adminStars }} of 3 Stars">
                                                <span class="text-amber-500">
                                                    @for($i = 1; $i <= $adminStars; $i++) ★ @endfor
                                                </span>
                                            </span>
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
                                    <span class="text-slate-600 font-medium">By <strong class="text-slate-900">{{ $book->user->name ?? 'Author' }}</strong></span>
                                </div>
                                
                                <template id="content-home-{{ $book->id }}">{{ $book->content }}</template>
                                <template id="bio-home-{{ $book->id }}">{{ optional($book->user)->bio ?? 'No author bio available.' }}</template>
                                <template id="avatar-home-{{ $book->id }}">{{ optional($book->user)->avatar ? asset('storage/' . $book->user->avatar) : '' }}</template>

                                <div id="reviews-home-{{ $book->id }}" class="hidden">
                                    @forelse($book->reviews ?? [] as $rev)
                                        <div class="p-3 bg-white rounded-xl border border-gray-100 space-y-1">
                                            <div class="flex items-center justify-between">
                                                <span class="font-bold text-slate-800 text-xs">{{ optional($rev->user)->name ?? 'Reader' }}</span>
                                                <span class="text-amber-500 font-bold text-xs">&#9733; {{ $rev->rating }}/5</span>
                                            </div>
                                            <p class="text-[11px] text-slate-600">{{ $rev->comment }}</p>
                                        </div>
                                    @empty
                                        <p class="text-xs text-slate-400 italic">No reviews yet.</p>
                                    @endforelse
                                </div>

                                <button onclick="openModalWithReviews('{{ $book->id }}', '{{ addslashes($book->title) }}', '{{ addslashes($book->user->name ?? 'Campus Author') }}', '{{ addslashes($book->category) }}', '{{ addslashes($book->language) }}', 'home', false)" class="{{ $style['btn'] }} font-bold px-3.5 py-1.5 rounded-xl transition shadow-sm">
                                    Read & Review
                                </button>
                            </div>
                        </div>
                    @endforeach
                </div>
            @endif
        </section>

        <!-- ==================== HIGH-CONTRAST ABOUT SECTION ==================== -->
        <section id="about-section" class="relative overflow-hidden bg-gradient-to-br from-indigo-900 via-indigo-950 to-slate-950 text-white p-8 md:p-14 rounded-3xl shadow-xl border border-indigo-500/20">
            <div class="relative z-10 max-w-4xl space-y-4">
                <div class="inline-flex items-center gap-2 bg-indigo-500/20 border border-indigo-400/30 text-indigo-300 text-[11px] font-black px-3.5 py-1 rounded-full uppercase tracking-wider">
                    <i class="fa-solid fa-feather text-amber-400"></i>
                    <span>Campus Publishing Core</span>
                </div>
                
                <h3 class="text-3xl md:text-4xl font-black tracking-tight text-white">
                    About <span class="text-transparent bg-clip-text bg-gradient-to-r from-amber-300 to-orange-400">Inkwell E-Magazine</span>
                </h3>
                
                <p class="text-indigo-100 text-sm md:text-base leading-relaxed font-normal">
                    Inkwell is a unified publishing and discovery portal designed for educational institutions. Our platform gives students, scholars, and campus writers an intuitive digital press to publish thematic special issues, original poems, investigative essays, and creative literature in 
                    <span class="font-bold text-amber-300">Kannada, Hindi, Sanskrit, and English</span>.
                </p>

                <div class="pt-3 flex flex-wrap items-center gap-6 text-xs text-indigo-200 font-semibold">
                    <span class="flex items-center gap-1.5"><i class="fa-solid fa-circle-check text-emerald-400"></i> Peer-Reviewed Stories</span>
                    <span class="flex items-center gap-1.5"><i class="fa-solid fa-circle-check text-emerald-400"></i> Multilingual Script Integrity</span>
                    <span class="flex items-center gap-1.5"><i class="fa-solid fa-circle-check text-emerald-400"></i> 3-Star Editorial Curation</span>
                </div>
            </div>

            <div class="absolute -top-16 -right-16 w-64 h-64 bg-indigo-500/25 rounded-full blur-3xl pointer-events-none"></div>
            <div class="absolute -bottom-16 -left-16 w-64 h-64 bg-purple-500/20 rounded-full blur-3xl pointer-events-none"></div>
        </section>

        <!-- ==================== HIGH-CONTRAST CONTACT SECTION ==================== -->
        <section id="contact-section" class="bg-white p-8 md:p-12 rounded-3xl border-2 border-indigo-100 shadow-xl shadow-indigo-950/5 space-y-8">
            <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-4 border-b border-gray-100 pb-6">
                <div>
                    <span class="text-[11px] font-black text-indigo-600 uppercase tracking-wider bg-indigo-50 px-3 py-1 rounded-full">
                        Direct Inquiries
                    </span>
                    <h3 class="text-2xl sm:text-3xl font-black text-slate-900 tracking-tight mt-2">
                        Contact Editorial Board
                    </h3>
                    <p class="text-xs sm:text-sm text-slate-500 mt-1">
                        Have questions, want to propose a theme, or report feedback? Drop a message below.
                    </p>
                </div>
                <div class="w-12 h-12 bg-indigo-600 text-white rounded-2xl flex items-center justify-center text-lg shadow-lg shadow-indigo-500/30 flex-shrink-0">
                    <i class="fa-solid fa-paper-plane"></i>
                </div>
            </div>

            <form action="{{ route('contact.submit') }}" method="POST" class="grid sm:grid-cols-2 gap-5">
                @csrf
                <div>
                    <label class="block text-xs font-black uppercase tracking-wider text-slate-700 mb-1.5">
                        First Name <span class="text-rose-500">*</span>
                    </label>
                    <input 
                        type="text" 
                        name="first_name" 
                        required 
                        placeholder="e.g., Aarav"
                        class="w-full px-4 py-3 rounded-xl border-2 border-slate-200 text-xs font-semibold bg-white text-slate-900 placeholder-slate-400 focus:outline-none focus:border-indigo-600 focus:ring-4 focus:ring-indigo-50 transition shadow-sm"
                    >
                </div>

                <div>
                    <label class="block text-xs font-black uppercase tracking-wider text-slate-700 mb-1.5">
                        Last Name
                    </label>
                    <input 
                        type="text" 
                        name="last_name" 
                        placeholder="e.g., Sharma"
                        class="w-full px-4 py-3 rounded-xl border-2 border-slate-200 text-xs font-semibold bg-white text-slate-900 placeholder-slate-400 focus:outline-none focus:border-indigo-600 focus:ring-4 focus:ring-indigo-50 transition shadow-sm"
                    >
                </div>

                <div class="sm:col-span-2">
                    <label class="block text-xs font-black uppercase tracking-wider text-slate-700 mb-1.5">
                        Email Address <span class="text-rose-500">*</span>
                    </label>
                    <input 
                        type="email" 
                        name="email" 
                        required 
                        placeholder="student@campus.edu"
                        class="w-full px-4 py-3 rounded-xl border-2 border-slate-200 text-xs font-semibold bg-white text-slate-900 placeholder-slate-400 focus:outline-none focus:border-indigo-600 focus:ring-4 focus:ring-indigo-50 transition shadow-sm"
                    >
                </div>

                <div class="sm:col-span-2">
                    <label class="block text-xs font-black uppercase tracking-wider text-slate-700 mb-1.5">
                        Subject / Topic <span class="text-rose-500">*</span>
                    </label>
                    <input 
                        type="text" 
                        name="subject" 
                        required 
                        placeholder="e.g., Question about Special Edition Submissions"
                        class="w-full px-4 py-3 rounded-xl border-2 border-slate-200 text-xs font-semibold bg-white text-slate-900 placeholder-slate-400 focus:outline-none focus:border-indigo-600 focus:ring-4 focus:ring-indigo-50 transition shadow-sm"
                    >
                </div>

                <div class="sm:col-span-2">
                    <label class="block text-xs font-black uppercase tracking-wider text-slate-700 mb-1.5">
                        Message <span class="text-rose-500">*</span>
                    </label>
                    <textarea 
                        name="message" 
                        rows="4" 
                        required 
                        placeholder="Type your detailed message here..."
                        class="w-full p-4 rounded-xl border-2 border-slate-200 text-xs font-semibold bg-white text-slate-900 placeholder-slate-400 focus:outline-none focus:border-indigo-600 focus:ring-4 focus:ring-indigo-50 transition shadow-sm resize-none"
                    ></textarea>
                </div>

                <div class="sm:col-span-2 flex items-center justify-between pt-2">
                    <span class="text-[11px] text-slate-400 font-medium">
                        <i class="fa-solid fa-lock text-slate-300 mr-1"></i> Messages route directly to Admin dashboard.
                    </span>
                    <button 
                        type="submit" 
                        class="bg-gradient-to-r from-indigo-600 to-purple-600 hover:from-indigo-700 hover:to-purple-700 text-white font-extrabold text-xs px-7 py-3.5 rounded-xl transition-all duration-200 shadow-lg shadow-indigo-600/25 hover:shadow-indigo-600/40 hover:-translate-y-0.5 flex items-center gap-2"
                    >
                        <span>Send Message</span>
                        <i class="fa-solid fa-arrow-right text-[10px]"></i>
                    </button>
                </div>
            </form>
        </section>

    </main>

    <!-- ARTICLE READER & REVIEWS MODAL -->
    <div id="readModal" class="fixed inset-0 bg-slate-900/60 backdrop-blur-md hidden items-center justify-center p-4 z-50">
        <div class="bg-white max-w-3xl w-full rounded-3xl p-8 space-y-6 max-h-[90vh] overflow-y-auto shadow-2xl">
            <div class="flex items-center justify-between border-b border-gray-100 pb-4">
                <div class="flex items-center space-x-2">
                    <span id="modalCategory" class="text-xs font-bold px-3 py-1 rounded-full uppercase"></span>
                    <span id="modalLanguage" class="bg-slate-100 text-slate-600 text-xs font-bold px-3 py-1 rounded-full"></span>
                </div>
                <button onclick="closeReadModal()" class="text-slate-400 hover:text-slate-600 text-lg">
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
                <span class="text-[10px] font-black text-slate-400 uppercase tracking-wider block mb-2">Full Story</span>
                <div id="modalContent" class="text-slate-700 text-sm leading-relaxed whitespace-pre-line bg-slate-50/50 p-6 rounded-2xl border border-gray-100"></div>
            </div>

            <!-- Reviews Feed & Form -->
            <div class="pt-6 border-t border-gray-100 space-y-4">
                <h4 class="text-sm font-black text-slate-900 flex items-center gap-2">
                    <i class="fa-solid fa-star text-amber-400"></i> Reader Reviews
                </h4>

                <div id="modalReviewsFeed" class="space-y-2.5 max-h-48 overflow-y-auto pr-1"></div>

                @auth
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
                        <textarea name="comment" rows="2" required placeholder="Write your thoughts on this story..." class="w-full text-xs p-3 rounded-xl bg-white border border-gray-200 focus:outline-none focus:border-indigo-500 resize-none"></textarea>
                        <div class="flex justify-end">
                            <button type="submit" class="bg-indigo-600 hover:bg-indigo-700 text-white font-bold text-xs px-4 py-2 rounded-xl transition shadow-sm">
                                Submit Review
                            </button>
                        </div>
                    </form>
                @else
                    <p class="text-xs text-slate-400 italic"><a href="{{ route('login') }}" class="text-indigo-600 font-bold underline">Log in</a> to submit a reader review.</p>
                @endauth
            </div>
        </div>
    </div>

    <!-- SPECIAL EDITION READER MODAL -->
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

    <!-- JavaScript Handlers -->
    <script>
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

        function openModalWithReviews(id, title, author, category, language, prefix) {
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

            const reviewsSource = document.getElementById('reviews-' + prefix + '-' + id);
            const reviewsFeed = document.getElementById('modalReviewsFeed');
            if (reviewsSource && reviewsFeed) {
                reviewsFeed.innerHTML = reviewsSource.innerHTML;
            }

            const form = document.getElementById('modalReviewForm');
            if (form) {
                form.action = '/articles/' + id + '/reviews';
            }

            document.getElementById('readModal').classList.remove('hidden');
            document.getElementById('readModal').classList.add('flex');
        }

        function closeReadModal() {
            document.getElementById('readModal').classList.add('hidden');
            document.getElementById('readModal').classList.remove('flex');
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
    </script>

    <footer class="py-6 text-center text-xs text-slate-400 border-t border-gray-100 bg-white">
        &copy; {{ date('Y') }} Inkwell E-MAGAZINE. All rights reserved.
    </footer>

</body>
</html>