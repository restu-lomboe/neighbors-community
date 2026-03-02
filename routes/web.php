<?php

use Illuminate\Support\Facades\Route;
use Illuminate\Support\Facades\Auth;
use App\Services\NeighborhoodAssignmentService;

Route::get('/', function () {
    return view('dashboard');
})->name('home');

// Authentication routes
Route::get('/register', function () {
    return view('auth.register');
})->middleware('guest')->name('register');

Route::post('/register', function () {
    $validated = request()->validate([
        'name' => 'required|string|max:255',
        'email' => 'required|string|email|max:255|unique:users',
        'password' => 'required|string|min:8|confirmed',
        'address' => 'required|string|max:500',
        'neighborhood_id' => 'required|exists:neighborhoods,id',
    ]);

    Auth::login(\App\Models\User::create([
        'name' => $validated['name'],
        'email' => $validated['email'],
        'password' => bcrypt($validated['password']),
        'address' => $validated['address'],
        'neighborhood_id' => $validated['neighborhood_id'],
    ]));

    return redirect('/');
})->middleware('guest')->name('register.post');

// API route to get neighborhood suggestions
Route::post('/api/neighborhoods/suggest', function () {
    $address = request()->input('address', '');

    if (strlen($address) < 3) {
        return response()->json(['suggestions' => []]);
    }

    $suggestions = NeighborhoodAssignmentService::suggestNeighborhoods($address);

    return response()->json([
        'suggestions' => array_map(function ($s) {
            return [
                'id' => $s['neighborhood']->id,
                'name' => $s['neighborhood']->name,
                'score' => $s['score'],
            ];
        }, $suggestions),
    ]);
})->middleware('guest');

Route::get('/login', function () {
    return view('auth.login');
})->middleware('guest')->name('login');

Route::post('/login', function () {
    $credentials = request()->validate([
        'email' => 'required|email',
        'password' => 'required',
    ]);

    if (Auth::attempt($credentials)) {
        request()->session()->regenerate();
        return redirect('/');
    }

    return back()->withErrors([
        'email' => 'The provided credentials do not match our records.',
    ]);
})->middleware('guest')->name('login.post');

Route::post('/logout', function () {
    Auth::logout();
    request()->session()->invalidate();
    request()->session()->regenerateToken();
    return redirect('/');
})->middleware('auth')->name('logout');

Route::middleware('auth')->group(function () {
    Route::get('/post/create', function () {
        return view('posts.create');
    })->name('posts.create');

    Route::get('/post/{id}', function ($id) {
        return view('posts.show', ['id' => $id]);
    })->name('posts.show');

    Route::get('/profile/{userId?}', function ($userId = null) {
        return view('profile', ['userId' => $userId]);
    })->name('profile');

    Route::get('/neighbors', function () {
        return view('neighbors');
    })->name('neighbors');
});


