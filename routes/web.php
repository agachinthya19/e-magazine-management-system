<?php

use Illuminate\Support\Facades\Route;
use Illuminate\Support\Facades\Mail;
use App\Mail\ArticleStatusMail;
use App\Mail\UserWelcomeMail;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Storage;
use App\Models\User;
use App\Models\Message;
use App\Models\Article;
use App\Models\Edition;
use App\Models\Review;

// 1. Homepage Route with Search & Category Filtering
Route::get('/', function (Request $request) {
    $search = trim($request->query('search', ''));
    $selectedCategory = trim($request->query('category', ''));

    // Search Curated Special Editions
    $approvedEditions = Edition::with(['user', 'articles' => function ($q) {
        $q->where('status', 'approved')->with('user');
    }])
    ->where('status', 'approved')
    ->when($search, function ($query, $search) {
        $query->where(function ($q) use ($search) {
            $q->where('title', 'like', "%{$search}%")
              ->orWhere('theme_tag', 'like', "%{$search}%")
              ->orWhere('description', 'like', "%{$search}%");
        });
    })
    ->latest()
    ->get();

    // Search & Filter Articles
    $approvedArticles = Article::with(['user', 'reviews.user', 'edition'])
        ->where('status', 'approved')
        ->when(!$search, function ($query) {
            $query->whereNull('edition_id');
        })
        ->when($selectedCategory, function ($query, $cat) {
            $query->where('category', $cat);
        })
        ->when($search, function ($query, $search) {
            $query->where(function ($q) use ($search) {
                $q->where('title', 'like', "%{$search}%")
                  ->orWhere('content', 'like', "%{$search}%")
                  ->orWhere('category', 'like', "%{$search}%")
                  ->orWhere('language', 'like', "%{$search}%")
                  ->orWhereHas('user', function ($uq) use ($search) {
                      $uq->where('name', 'like', "%{$search}%");
                  });
            });
        })
        ->orderByDesc('admin_rating')
        ->latest()
        ->get();

    // Live Notification Updates
    $recentApproved = Article::with('user')->where('status', 'approved')->latest()->take(6)->get();
    $notifications = [];

    foreach ($approvedEditions as $ed) {
        $notifications[] = [
            'id'         => null,
            'type'       => 'edition',
            'icon'       => 'fa-award',
            'title'      => 'Special Edition Released!',
            'book_title' => $ed->title,
            'author'     => optional($ed->user)->name ?? 'Chief Author',
            'category'   => $ed->theme_tag ?? 'Special Issue',
            'language'   => 'All Languages',
            'bio'        => optional($ed->user)->bio ?? 'Curated Campus Issue',
            'avatar'     => optional($ed->user)->avatar ? asset('storage/' . $ed->user->avatar) : '',
            'content'    => $ed->description ?? 'Explore all stories inside this curated edition.',
            'message'    => 'Special Issue: "' . $ed->title . '" is now live!',
            'time'       => $ed->updated_at ? $ed->updated_at->diffForHumans() : 'Recently',
        ];
    }

    foreach ($recentApproved as $book) {
        $notifications[] = [
            'id'         => $book->id,
            'type'       => 'article',
            'icon'       => 'fa-book-open',
            'title'      => 'New Book Published!',
            'book_title' => $book->title,
            'author'     => optional($book->user)->name ?? 'Campus Author',
            'category'   => $book->category,
            'language'   => $book->language,
            'bio'        => optional($book->user)->bio ?? 'No author bio available.',
            'avatar'     => optional($book->user)->avatar ? asset('storage/' . $book->user->avatar) : '',
            'content'    => $book->content,
            'message'    => '"' . $book->title . '" is now live in the magazine.',
            'time'       => $book->updated_at ? $book->updated_at->diffForHumans() : 'Recently',
        ];
    }

    return view('welcome', compact('approvedArticles', 'approvedEditions', 'search', 'selectedCategory', 'notifications'));
})->name('home');

// 2. Handle Contact / Feedback Form Submission
Route::post('/contact', function (Request $request) {
    $request->validate([
        'first_name' => 'required|string|max:255',
        'email'      => 'required|email|max:255',
        'subject'    => 'required|string|max:255',
        'message'    => 'required|string',
    ]);

    Message::create([
        'first_name' => $request->first_name,
        'last_name'  => $request->last_name,
        'email'      => $request->email,
        'subject'    => $request->subject,
        'message'    => $request->message,
    ]);

    return back()->with('contact_success', 'Thank you! Your feedback message has been sent to the Admin.');
})->name('contact.submit');

// 3. Login & Register View Routes
Route::get('/login', function () {
    return view('auth.login');
})->name('login');

Route::get('/register', function () {
    return view('auth.login');
})->name('register');

// 4. Handle Registration Form Submission (Enforce Single Admin with Alert)
Route::post('/register', function (Request $request) {
    $request->validate([
        'email'    => 'required|email|unique:users,email',
        'password' => 'required|min:4',
        'role'     => 'required|string',
    ]);

    $requestedRole = $request->role;

    // Check if an Admin already exists in the database
    if ($requestedRole === 'Admin') {
        $adminExists = User::where('role', 'Admin')->exists();
        if ($adminExists) {
            return back()->withErrors([
                'role' => 'Access Denied: An Administrator account already exists for this platform. New accounts cannot be created with the Admin role.'
            ])->withInput();
        }
    }

    $fullName = trim(($request->first_name ?? '') . ' ' . ($request->last_name ?? ''));
    if (empty($fullName)) {
        $fullName = 'Campus User';
    }

    $user = User::create([
        'name'     => $fullName,
        'email'    => $request->email,
        'password' => Hash::make($request->password),
        'role'     => $requestedRole,
    ]);

    Auth::login($user);

    try {
        Mail::to($user->email)->send(new UserWelcomeMail($user, 'registration'));
    } catch (\Exception $e) {
        \Log::error('Registration Mail Error: ' . $e->getMessage());
    }

    return redirect()->route('dashboard')->with('status', 'Welcome! Account created successfully.');
});

// 5. Handle Login Form Submission
Route::post('/login', function (Request $request) {
    $credentials = $request->only('email', 'password');

    if (Auth::attempt($credentials)) {
        $request->session()->regenerate();
        $user = Auth::user();

        try {
            Mail::to($user->email)->send(new UserWelcomeMail($user, 'login'));
        } catch (\Exception $e) {
            \Log::error('Login Mail Error: ' . $e->getMessage());
        }

        return redirect()->route('dashboard');
    }

    return back()->withErrors([
        'email' => 'Invalid credentials provided.',
    ]);
});

// 6. Role-Based Dashboard Route
Route::get('/dashboard', function (Request $request) {
    $user = Auth::user();

    $recentApproved = Article::with('user')->where('status', 'approved')->latest()->take(6)->get();
    $notifications = [];

    // Curated Editions Notification Broadcast
    $recentEditions = Edition::where('status', 'approved')->latest()->take(3)->get();
    foreach ($recentEditions as $ed) {
        $notifications[] = [
            'id'         => null,
            'type'       => 'edition',
            'icon'       => 'fa-award',
            'title'      => 'Special Edition Released!',
            'book_title' => $ed->title,
            'author'     => optional($ed->user)->name ?? 'Chief Author',
            'category'   => $ed->theme_tag ?? 'Special Issue',
            'language'   => 'All Languages',
            'bio'        => optional($ed->user)->bio ?? 'Curated Issue',
            'avatar'     => optional($ed->user)->avatar ? asset('storage/' . $ed->user->avatar) : '',
            'content'    => $ed->description ?? 'Explore all stories inside this curated edition.',
            'message'    => 'Special Issue: "' . $ed->title . '" is now live!',
            'time'       => $ed->updated_at ? $ed->updated_at->diffForHumans() : 'Recently',
        ];
    }

    foreach ($recentApproved as $book) {
        $notifications[] = [
            'id'         => $book->id,
            'type'       => 'article',
            'icon'       => 'fa-book-open',
            'title'      => 'New Book Published!',
            'book_title' => $book->title,
            'author'     => optional($book->user)->name ?? 'Campus Author',
            'category'   => $book->category,
            'language'   => $book->language,
            'bio'        => optional($book->user)->bio ?? 'No author bio available.',
            'avatar'     => optional($book->user)->avatar ? asset('storage/' . $book->user->avatar) : '',
            'content'    => $book->content,
            'message'    => '"' . $book->title . '" is now live in the magazine.',
            'time'       => $book->updated_at ? $book->updated_at->diffForHumans() : 'Recently',
        ];
    }

    // USER / STUDENT ROLE
    if ($user->role === 'User' || $user->role === 'Student') {
        $publishedArticles = Article::with(['user', 'reviews.user'])
            ->where('status', 'approved')
            ->whereNull('edition_id')
            ->orderByDesc('admin_rating')
            ->latest()
            ->get();

        $approvedEditions = Edition::with(['user', 'articles' => function ($q) {
            $q->where('status', 'approved')->with('user');
        }])->where('status', 'approved')->latest()->get();

        return view('dashboard', compact('publishedArticles', 'approvedEditions', 'notifications'));
    }

    // AUTHOR ROLE
    if ($user->role === 'Author') {
        $userArticles = Article::with(['edition', 'reviews.user'])->where('user_id', $user->id)->latest()->get();
        $userEditions = Edition::where('user_id', $user->id)->latest()->get();
        $approvedEditions = Edition::where('status', 'approved')->latest()->get();

        foreach ($userArticles as $art) {
            if ($art->status === 'approved') {
                array_unshift($notifications, [
                    'id'         => $art->id,
                    'type'       => 'status',
                    'icon'       => 'fa-circle-check',
                    'title'      => 'Article Approved!',
                    'book_title' => $art->title,
                    'author'     => $user->name,
                    'category'   => $art->category,
                    'language'   => $art->language,
                    'bio'        => $user->bio ?? 'No author bio available.',
                    'avatar'     => $user->avatar ? asset('storage/' . $user->avatar) : '',
                    'content'    => $art->content,
                    'message'    => 'Your article "' . $art->title . '" was approved and published.',
                    'time'       => $art->updated_at ? $art->updated_at->diffForHumans() : 'Recently',
                ]);
            } elseif ($art->status === 'rejected') {
                array_unshift($notifications, [
                    'id'         => $art->id,
                    'type'       => 'rejection',
                    'icon'       => 'fa-circle-xmark',
                    'title'      => 'Submission Rejected',
                    'book_title' => $art->title,
                    'author'     => $user->name,
                    'category'   => $art->category,
                    'language'   => $art->language,
                    'bio'        => $user->bio ?? 'No author bio available.',
                    'avatar'     => $user->avatar ? asset('storage/' . $user->avatar) : '',
                    'content'    => $art->content,
                    'message'    => 'Reason for "' . $art->title . '": ' . ($art->admin_feedback ?? 'No reason provided.'),
                    'time'       => $art->updated_at ? $art->updated_at->diffForHumans() : 'Recently',
                ]);
            }
        }

        return view('dashboard', compact('userArticles', 'userEditions', 'approvedEditions', 'notifications'));
    }

    // ADMIN ROLE
    $categoryFilter = $request->query('category');
    $languageFilter = $request->query('language');

    $pendingArticles = Article::with('user', 'edition')
        ->where('status', 'pending')
        ->when($categoryFilter, function ($query, $cat) {
            return $query->where('category', $cat);
        })
        ->when($languageFilter, function ($query, $lang) {
            return $query->where('language', $lang);
        })
        ->latest()
        ->get();

    $pendingEditions = Edition::with('user', 'articles')->where('status', 'pending')->latest()->get();

    // Stats Counters
    $authorsCount   = User::where('role', 'Author')->count();
    $readersCount   = User::whereIn('role', ['User', 'Student'])->count();
    $publishedCount = Article::where('status', 'approved')->count();
    $pendingCount   = Article::where('status', 'pending')->count();
    $messagesCount  = Message::count();

    // Directory Collections for Modals & Modern Card Grid
    $allAuthors = User::where('role', 'Author')
        ->withCount([
            'articles',
            'articles as approved_count' => function ($q) {
                $q->where('status', 'approved');
            },
            'articles as pending_count' => function ($q) {
                $q->where('status', 'pending');
            }
        ])
        ->latest()
        ->get();

    $allReaders = User::whereIn('role', ['User', 'Student'])
        ->withCount('reviews')
        ->latest()
        ->get();

    $publishedArticles = Article::with(['user', 'reviews.user'])
        ->where('status', 'approved')
        ->orderByDesc('admin_rating')
        ->latest()
        ->get();

    $allMessages = Message::latest()->get();

    return view('dashboard', compact(
        'user',
        'notifications',
        'pendingArticles',
        'pendingEditions',
        'authorsCount',
        'readersCount',
        'publishedCount',
        'pendingCount',
        'messagesCount',
        'allAuthors',
        'allReaders',
        'publishedArticles',
        'allMessages'
    ));
})->middleware('auth')->name('dashboard');

// 7. Author Edition & Article Submission Routes
Route::get('/articles/create', function (Request $request) {
    $editions = Edition::where('status', 'approved')->latest()->get();
    $selectedEditionId = $request->query('edition_id');
    return view('author_create', compact('editions', 'selectedEditionId'));
})->middleware('auth')->name('articles.create');

Route::post('/articles/store', function (Request $request) {
    $request->validate([
        'title'      => 'required|string|max:255',
        'category'   => 'required|string',
        'language'   => 'required|string',
        'edition_id' => 'nullable|exists:editions,id',
        'content'    => 'required|string',
    ]);

    $title = $request->title;
    $content = $request->content;
    $lang = $request->language;

    $kannadaPattern = '/[\x{0C80}-\x{0CFF}]/u';
    $devanagariPattern = '/[\x{0900}-\x{097F}]/u';

    if ($lang === 'Kannada') {
        if (!preg_match($kannadaPattern, $title)) {
            return back()->withErrors(['title' => 'Title mismatch! You selected Kannada, but the title is not in Kannada script.'])->withInput();
        }
        if (!preg_match($kannadaPattern, $content)) {
            return back()->withErrors(['content' => 'Content mismatch! You selected Kannada, but the content is not in Kannada script.'])->withInput();
        }
    }

    if (in_array($lang, ['Hindi', 'Sanskrit'])) {
        if (!preg_match($devanagariPattern, $title)) {
            return back()->withErrors(['title' => "Title mismatch! You selected {$lang}, but the title is not in Devanagari script."])->withInput();
        }
        if (!preg_match($devanagariPattern, $content)) {
            return back()->withErrors(['content' => "Content mismatch! You selected {$lang}, but the content is not in Devanagari script."])->withInput();
        }
    }

    if ($lang === 'English') {
        if (preg_match($kannadaPattern, $title) || preg_match($devanagariPattern, $title)) {
            return back()->withErrors(['title' => 'Title mismatch! You selected English, but the title contains Indic script characters.'])->withInput();
        }
        if (preg_match($kannadaPattern, $content) || preg_match($devanagariPattern, $content)) {
            return back()->withErrors(['content' => 'Content mismatch! You selected English, but the content contains Indic script characters.'])->withInput();
        }
    }

    Article::create([
        'user_id'      => Auth::id(),
        'edition_id'   => $request->edition_id,
        'title'        => $request->title,
        'category'     => $request->category,
        'language'     => $request->language,
        'content'      => $request->content,
        'status'       => 'pending',
        'admin_rating' => 0,
    ]);

    return redirect()->route('dashboard')->with('status', 'Article submitted successfully! Awaiting Admin review.');
})->middleware('auth')->name('articles.store');

Route::post('/editions/store', function (Request $request) {
    $request->validate([
        'title'       => 'required|string|max:255',
        'theme_tag'   => 'required|string|max:100',
        'month_year'  => 'required|string|max:100',
        'description' => 'required|string|max:1000',
    ]);

    Edition::create([
        'user_id'     => Auth::id(),
        'title'       => $request->title,
        'theme_tag'   => $request->theme_tag,
        'month_year'  => $request->month_year,
        'description' => $request->description,
        'status'      => 'pending',
    ]);

    return back()->with('status', 'Special Edition proposed successfully! Admin will review and publish.');
})->middleware('auth')->name('editions.store');

// 8. Admin Editorial Actions (Approve, Reject, Star-Rank)
Route::put('/editions/{id}/approve', function ($id) {
    $edition = Edition::findOrFail($id);
    $edition->update(['status' => 'approved']);
    return back()->with('status', 'Special Edition approved and published!');
})->middleware('auth')->name('editions.approve');

Route::put('/editions/{id}/reject', function ($id) {
    $edition = Edition::findOrFail($id);
    $edition->update(['status' => 'rejected']);
    return back()->with('status', 'Special Edition rejected.');
})->middleware('auth')->name('editions.reject');

Route::put('/articles/{id}/approve', function ($id) {
    $article = Article::with('user')->findOrFail($id);
    $article->update([
        'status'         => 'approved',
        'admin_feedback' => null,
    ]);

    if ($article->user && $article->user->email) {
        Mail::to($article->user->email)->send(new ArticleStatusMail($article, 'approved'));
    }

    return back()->with('status', 'Article approved and notification email sent to author!');
})->middleware('auth')->name('articles.approve');

Route::put('/articles/{id}/reject', function (Request $request, $id) {
    $request->validate(['admin_feedback' => 'required|string']);

    $article = Article::with('user')->findOrFail($id);
    $article->update([
        'status'         => 'rejected',
        'admin_feedback' => $request->admin_feedback,
    ]);

    if ($article->user && $article->user->email) {
        Mail::to($article->user->email)->send(new ArticleStatusMail($article, 'rejected', $request->admin_feedback));
    }

    return back()->with('status', 'Article rejected and feedback email sent to author.');
})->middleware('auth')->name('articles.reject');

Route::put('/articles/{id}/rate', function (Request $request, $id) {
    $request->validate([
        'admin_rating' => 'required|integer|min:0|max:3',
    ]);

    $article = Article::findOrFail($id);
    $article->update([
        'admin_rating' => $request->admin_rating,
    ]);

    return back()->with('status', "Editorial rating of {$request->admin_rating} Star(s) assigned to '{$article->title}'!");
})->middleware('auth')->name('articles.rate');

// 9. Reader Review Submission Route
Route::post('/articles/{id}/reviews', function (Request $request, $id) {
    $request->validate([
        'rating'  => 'required|integer|min:1|max:5',
        'comment' => 'required|string|max:1000',
    ]);

    Review::create([
        'user_id'    => Auth::id(),
        'article_id' => $id,
        'rating'     => $request->rating,
        'comment'    => $request->comment,
    ]);

    return back()->with('status', 'Your review and rating have been posted successfully!');
})->middleware('auth')->name('reviews.store');

// 10. Feedback Message Management
Route::delete('/messages/{id}', function ($id) {
    $message = Message::findOrFail($id);
    $message->delete();
    return back()->with('status', 'Feedback message deleted successfully.');
})->middleware('auth')->name('messages.destroy');

Route::delete('/messages', function () {
    Message::truncate();
    return back()->with('status', 'All feedback messages have been cleared.');
})->middleware('auth')->name('messages.clearAll');

// 11. Profile Management Routes
Route::get('/profile', function () {
    $user = Auth::user();
    $articles = Article::where('user_id', $user->id)->latest()->get();
    return view('profile', compact('user', 'articles'));
})->middleware('auth')->name('profile');

Route::put('/profile/update', function (Request $request) {
    $user = Auth::user();

    $request->validate([
        'first_name' => 'required|string|max:125',
        'last_name'  => 'nullable|string|max:125',
        'email'      => 'required|email|unique:users,email,' . $user->id,
        'bio'        => 'nullable|string|max:1000',
        'avatar'     => 'nullable|image|mimes:jpeg,png,jpg,webp,gif|max:2048',
    ]);

    // Handle Email Change with 2-Times Limit
    if ($request->email !== $user->email) {
        if ($user->email_changes_count >= 2) {
            return back()->withErrors([
                'email' => 'Policy limit reached: You cannot change your email address more than twice.'
            ]);
        }
        $user->email = $request->email;
        $user->email_changes_count += 1;
    }

    $fullName = trim($request->first_name . ' ' . ($request->last_name ?? ''));
    $user->name = $fullName;
    $user->bio = $request->bio;

    if ($request->hasFile('avatar')) {
        if ($user->avatar && Storage::disk('public')->exists($user->avatar)) {
            Storage::disk('public')->delete($user->avatar);
        }
        $path = $request->file('avatar')->store('avatars', 'public');
        $user->avatar = $path;
    }

    $user->save();

    $remaining = 2 - $user->email_changes_count;
    $msg = 'Profile updated successfully!';
    if ($remaining >= 0 && $request->email !== $user->getOriginal('email')) {
        $msg .= " (Email changes remaining: {$remaining}/2)";
    }

    return back()->with('status', $msg);
})->middleware('auth')->name('profile.update');

Route::put('/profile/password', function (Request $request) {
    $request->validate([
        'current_password' => 'required',
        'new_password'     => 'required|min:4|confirmed',
    ]);

    $user = Auth::user();

    if (!Hash::check($request->current_password, $user->password)) {
        return back()->withErrors(['current_password' => 'Your current password is incorrect.']);
    }

    $user->update([
        'password' => Hash::make($request->new_password),
    ]);

    return back()->with('status', 'Password updated successfully!');
})->middleware('auth')->name('profile.password');

// 12. Password Reset Routes
Route::get('/forgot-password', function () {
    return view('auth.forgot-password');
})->name('password.request');

Route::post('/forgot-password', function (Request $request) {
    $request->validate([
        'email'    => 'required|email|exists:users,email',
        'password' => 'required|min:4|confirmed',
    ], [
        'email.exists' => 'No account found with this email address.',
    ]);

    $user = User::where('email', $request->email)->first();
    $user->update([
        'password' => Hash::make($request->password),
    ]);

    return redirect()->route('login')->with('status', 'Password reset successfully! Please log in with your new password.');
})->name('password.update.forgot');

// 13. Session Logout Route
Route::post('/logout', function (Request $request) {
    Auth::logout();
    $request->session()->invalidate();
    $request->session()->regenerateToken();
    return redirect()->route('home');
})->name('logout');
// ==========================================
// DEMO FIXES: SINGLE ADMIN, EMAIL LIMIT, SAFE DELETE
// ==========================================

// 1. Delete Admin permanently (Keeps articles safe)
Route::delete('/profile/admin/destroy', function (\Illuminate\Http\Request $request) {
    $user = \Illuminate\Support\Facades\Auth::user();

    if (!$user || $user->role !== 'Admin') {
        abort(403);
    }

    $request->validate(['confirm_password' => 'required']);

    if (!\Illuminate\Support\Facades\Hash::check($request->confirm_password, $user->password)) {
        return back()->withErrors(['confirm_password' => 'Incorrect password.']);
    }

    \Illuminate\Support\Facades\Auth::logout();
    $request->session()->invalidate();
    $request->session()->regenerateToken();

    $user->delete();

    return redirect()->route('register')->with('status', 'Admin deleted. All articles remain safe, and a new Admin can now register.');
})->middleware('auth')->name('profile.admin.destroy');

// 2. Block 2nd Admin from Registering
Route::post('/register', function (\Illuminate\Http\Request $request) {
    $request->validate([
        'email'    => 'required|email|unique:users,email',
        'password' => 'required|min:4',
        'role'     => 'required|string',
    ]);

    if ($request->role === 'Admin') {
        $adminExists = \App\Models\User::where('role', 'Admin')->exists();
        if ($adminExists) {
            return back()->withErrors([
                'role' => 'Access Denied: An Administrator already exists. Only one Admin is allowed.'
            ])->withInput();
        }
    }

    $fullName = trim(($request->first_name ?? '') . ' ' . ($request->last_name ?? ''));
    if (empty($fullName)) {
        $fullName = 'Campus Member';
    }

    $user = \App\Models\User::create([
        'name'                => $fullName,
        'email'               => $request->email,
        'password'            => \Illuminate\Support\Facades\Hash::make($request->password),
        'role'                => $request->role,
        'email_changes_count' => 0,
    ]);

    \Illuminate\Support\Facades\Auth::login($user);

    return redirect()->route('dashboard')->with('status', 'Welcome! Account created.');
});

// 3. Max 2 Email Changes on Profile Update
Route::put('/profile/update', function (\Illuminate\Http\Request $request) {
    $user = \Illuminate\Support\Facades\Auth::user();

    $request->validate([
        'first_name' => 'required|string|max:125',
        'email'      => 'required|email|unique:users,email,' . $user->id,
    ]);

    if ($request->email !== $user->email) {
        if (($user->email_changes_count ?? 0) >= 2) {
            return back()->withErrors([
                'email' => 'Policy limit reached: You cannot change your email more than twice.'
            ]);
        }
        $user->email = $request->email;
        $user->email_changes_count = ($user->email_changes_count ?? 0) + 1;
    }

    $user->name = trim($request->first_name . ' ' . ($request->last_name ?? ''));
    $user->bio = $request->bio ?? $user->bio;
    $user->save();

    return back()->with('status', 'Profile updated successfully!');
})->middleware('auth')->name('profile.update');