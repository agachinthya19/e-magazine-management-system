<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Submit Article - Inkwell</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css" rel="stylesheet">
</head>
<body class="bg-[#F8F9FD] text-slate-800 font-sans antialiased min-h-screen flex flex-col justify-between">

    <header class="bg-white/80 backdrop-blur-md sticky top-0 z-50 border-b border-gray-100">
        <div class="max-w-7xl mx-auto px-6 py-3.5 flex items-center justify-between">
            <a href="{{ route('home') }}" class="flex items-center space-x-3">
                <div class="w-10 h-10 bg-slate-100 rounded-full flex items-center justify-center border border-gray-200">
                    <i class="fa-solid fa-feather-pointed text-slate-600"></i>
                </div>
                <div>
                    <h1 class="font-bold text-slate-900 text-base leading-none">Inkwell</h1>
                    <span class="text-[10px] tracking-widest text-slate-400 font-semibold uppercase">E-MAGAZINE</span>
                </div>
            </a>

            <nav class="hidden md:flex items-center space-x-7 text-sm font-medium text-slate-600">
                <a href="{{ route('dashboard') }}" class="hover:text-slate-900 transition">Dashboard</a>
                <a href="{{ route('profile') }}" class="hover:text-slate-900 transition">Profile</a>
            </nav>

            <div class="flex items-center space-x-3">
                <form method="POST" action="{{ route('logout') }}" class="inline">
                    @csrf
                    <button type="submit" class="text-xs font-semibold text-slate-400 hover:text-red-500 transition">
                        <i class="fa-solid fa-right-from-bracket"></i> Logout
                    </button>
                </form>
            </div>
        </div>
    </header>

    <main class="max-w-4xl mx-auto px-6 py-10 w-full flex-grow">
        
        @if(session('status'))
            <div class="bg-emerald-50 border border-emerald-200 text-emerald-700 text-sm p-4 rounded-2xl mb-6 flex items-center space-x-2">
                <i class="fa-solid fa-circle-check"></i>
                <span>{{ session('status') }}</span>
            </div>
        @endif

        @if($errors->any())
            <div class="bg-red-50 border border-red-200 text-red-600 text-xs p-4 rounded-2xl mb-6 space-y-1">
                @foreach($errors->all() as $error)
                    <p><i class="fa-solid fa-triangle-exclamation mr-1"></i> {{ $error }}</p>
                @endforeach
            </div>
        @endif

        <div class="bg-white p-8 rounded-3xl border border-gray-100 shadow-sm space-y-6">
            <div>
                <h2 class="text-2xl font-bold text-slate-900">Create New Article Submission</h2>
                <p class="text-xs text-slate-400 mt-1">Submit your story, poem, or essay for review by the campus editorial admin.</p>
            </div>

            <form id="articleForm" action="{{ route('articles.store') }}" method="POST" class="space-y-5" onsubmit="return validateLanguageScript()">
                @csrf

                <!-- Article Title -->
                <div>
                    <label class="block text-xs font-semibold text-slate-700 mb-1.5">Article Title</label>
                    <input type="text" id="articleTitle" name="title" value="{{ old('title') }}" required placeholder="Enter article title..." class="w-full px-4 py-2.5 rounded-xl border border-gray-200 text-sm bg-slate-50/50 focus:outline-none focus:border-indigo-500">
                </div>

                <!-- Edition, Category & Language Selection -->
                <div class="grid md:grid-cols-3 gap-4">
                    
                    <!-- Link to Special Edition -->
                    <div>
                        <label class="block text-xs font-semibold text-slate-700 mb-1.5">Special Edition (Optional)</label>
                        <select name="edition_id" class="w-full px-4 py-2.5 rounded-xl border border-gray-200 text-xs bg-slate-50 focus:outline-none focus:border-indigo-500">
    <option value="">General (Standalone Article)</option>
    @foreach($editions as $ed)
        <option value="{{ $ed->id }}" {{ (isset($selectedEditionId) && $selectedEditionId == $ed->id) ? 'selected' : '' }}>
            {{ $ed->title }} ({{ $ed->theme_tag }})
        </option>
    @endforeach
</select>
                    </div>

                    <div>
                        <label class="block text-xs font-semibold text-slate-700 mb-1.5">Category</label>
                        <select name="category" required class="w-full px-4 py-2.5 rounded-xl border border-gray-200 text-sm bg-slate-50/50 focus:outline-none focus:border-indigo-500">
                            <option value="Stories">Stories</option>
                            <option value="Poems">Poems</option>
                            <option value="Essays">Essays</option>
                            <option value="Tourism & Heritage">Tourism & Heritage</option>
                            <option value="News">News</option>
                            <option value="Science">Science</option>
                        </select>
                    </div>

                    <div>
                        <label class="block text-xs font-semibold text-slate-700 mb-1.5">Language</label>
                        <select id="selectedLanguage" name="language" required class="w-full px-4 py-2.5 rounded-xl border border-gray-200 text-sm bg-slate-50/50 focus:outline-none focus:border-indigo-500">
                            <option value="English">English</option>
                            <option value="Kannada">Kannada</option>
                            <option value="Hindi">Hindi</option>
                            <option value="Sanskrit">Sanskrit</option>
                        </select>
                    </div>
                </div>

                <!-- Article Content -->
                <div>
                    <label class="block text-xs font-semibold text-slate-700 mb-1.5">Article Content</label>
                    <textarea id="articleContent" name="content" rows="8" required placeholder="Write your full article here..." class="w-full px-4 py-3 rounded-xl border border-gray-200 text-sm bg-slate-50/50 focus:outline-none focus:border-indigo-500 resize-none">{{ old('content') }}</textarea>
                </div>

                <!-- Live Warning Banner -->
                <div id="languageError" class="hidden bg-red-50 border border-red-200 text-red-600 text-xs p-3.5 rounded-xl flex items-center space-x-2">
                    <i class="fa-solid fa-circle-exclamation text-sm"></i>
                    <span id="languageErrorMessage"></span>
                </div>

                <div class="pt-2 flex items-center justify-between">
                    <a href="{{ route('dashboard') }}" class="text-xs font-semibold text-slate-400 hover:text-slate-600">Cancel</a>
                    <button type="submit" class="bg-[#5B63EE] hover:bg-[#4B52DC] text-white font-medium px-6 py-2.5 rounded-xl text-sm transition shadow-sm">
                        Submit for Admin Review
                    </button>
                </div>
            </form>
        </div>
    </main>

    <!-- Client Script Validation -->
    <script>
        function validateLanguageScript() {
            const lang = document.getElementById('selectedLanguage').value;
            const title = document.getElementById('articleTitle').value.trim();
            const content = document.getElementById('articleContent').value.trim();

            const errorBox = document.getElementById('languageError');
            const errorMsg = document.getElementById('languageErrorMessage');

            const kannadaRegex = /[\u0C80-\u0CFF]/;
            const devanagariRegex = /[\u0900-\u097F]/;

            errorBox.classList.add('hidden');

            if (lang === 'Kannada') {
                if (!kannadaRegex.test(title)) {
                    errorMsg.innerText = "Title mismatch! You selected Kannada, but the title is not written in Kannada script.";
                    errorBox.classList.remove('hidden');
                    return false;
                }
                if (!kannadaRegex.test(content)) {
                    errorMsg.innerText = "Content mismatch! You selected Kannada, but the content is not written in Kannada script.";
                    errorBox.classList.remove('hidden');
                    return false;
                }
            }

            if (lang === 'Hindi' || lang === 'Sanskrit') {
                if (!devanagariRegex.test(title)) {
                    errorMsg.innerText = "Title mismatch! You selected " + lang + ", but the title is not written in " + lang + " (Devanagari) script.";
                    errorBox.classList.remove('hidden');
                    return false;
                }
                if (!devanagariRegex.test(content)) {
                    errorMsg.innerText = "Content mismatch! You selected " + lang + ", but the content is not written in " + lang + " (Devanagari) script.";
                    errorBox.classList.remove('hidden');
                    return false;
                }
            }

            if (lang === 'English') {
                if (kannadaRegex.test(title) || devanagariRegex.test(title)) {
                    errorMsg.innerText = "Title mismatch! You selected English, but the title contains Indic script characters.";
                    errorBox.classList.remove('hidden');
                    return false;
                }
                if (kannadaRegex.test(content) || devanagariRegex.test(content)) {
                    errorMsg.innerText = "Content mismatch! You selected English, but the content contains Indic script characters.";
                    errorBox.classList.remove('hidden');
                    return false;
                }
            }

            return true;
        }
    </script>

    <footer class="py-6 text-center text-xs text-slate-400 border-t border-gray-100 bg-white">
        &copy; {{ date('Y') }} Inkwell E-MAGAZINE. All rights reserved.
    </footer>

</body>
</html>