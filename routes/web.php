<?php

use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return view('welcome');
});

Route::get('/login', function () {
    return view('login');
});

Route::get('/register', function () {
    return view('register');
});



Route::get('/des', function () {
    return view('deskripsi');
});

Route::get('/pay', function () {
    return view('payment');
});

Route::get('/keranjang', [\App\Http\Controllers\CartController::class, 'index'])->name('halaman.about');

Route::post('/cart/add', [\App\Http\Controllers\CartController::class, 'addToCart'])->name('cart.add');
Route::post('/cart/update-quantity', [\App\Http\Controllers\CartController::class, 'updateQuantity'])->name('cart.update');


Route::get('/home', function (\Illuminate\Http\Request $request) {
    $userEmail = $request->session()->get('user_email');
    $cartCount = 0;
    if ($userEmail) {
        $user = \App\Models\User::where('email', $userEmail)->first();
        if ($user) {
            $cartCount = \App\Models\Cart::where('user_id', $user->id)->sum('quantity');
        }
    }
    return view('home', compact('cartCount'));
})->name('halaman.home');

Route::get('/login', function () {
    return view('login'); // Ini akan memanggil file about.blade.php
})->name('halaman.login');

Route::get('/register', function () {
    return view('register'); // Ini akan memanggil file about.blade.php
})->name('halaman.register');

Route::get('/pay', function () {
    return view('payment'); // Ini akan memanggil file about.blade.php
})->name('halaman.payment');

Route::get('/des', function () {
    return view('deskripsi'); // Ini akan memanggil file about.blade.php
})->name('halaman.deskripsi');




Route::post('/login', [\App\Http\Controllers\AuthController::class, 'login'])->name('login.post');

Route::post('/register', [\App\Http\Controllers\AuthController::class, 'register'])->name('register.post');


