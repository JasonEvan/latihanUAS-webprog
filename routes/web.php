<?php

use App\Http\Controllers\CartController;
use App\Http\Controllers\ProductController;
use App\Models\Product;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\App;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    $products = Product::all();
    return view('home', [
        'products' => $products
    ]);
})->middleware(['auth'])->name('home');

Route::resource('cart', CartController::class)->middleware('role:user');
Route::post('/submit-cart', [CartController::class, 'submit'])->middleware('role:user')->name('cart.submit');

Route::resource('product', ProductController::class)->middleware('role:admin');

Route::get('/lang/{locale}', function (Request $request, $locale) {
    if (!in_array($locale, ['en', 'id'])) {
        abort(400);
    }

    $request->session()->put('locale', $locale);

    return back();
})->middleware('auth')->name('lang.change');

Route::get('/login', function () {
    return view('login');
})->name('login');

Route::post('/login', function (Request $request) {
    $request->validate([
        'email' => 'required|email',
        'password' => 'required|min:8',
    ]);

    if (!Auth::attempt($request->only('email', 'password'))) {
        return back()->withErrors([
            'email' => 'Email or password is invalid'
        ]);
    }

    $request->session()->regenerate();

    return redirect()->route('home');
})->name('login.store');

Route::post('/register', function (Request $request) {
    $validatedData = $request->validate([
        'name' => 'required|string|min:8',
        'email' => 'required|email',
        'password' => 'required|min:8',
    ]);

    $user = User::create([
        'name' => $validatedData['name'],
        'email' => $validatedData['email'],
        'password' => Hash::make($validatedData['password']),
        'role' => 'user'
    ]);

    Auth::login($user);

    $request->session()->regenerate();

    return redirect()->route('home');
});

Route::post('/logout', function (Request $request) {
    Auth::logout();

    $request->session()->invalidate();

    $request->session()->regenerateToken();

    return redirect()->route('login');
});
