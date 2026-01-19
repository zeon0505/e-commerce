<?php

use Illuminate\Support\Facades\Route;
use App\Livewire\Pages\Products\MenProducts;
use App\Livewire\Pages\Products\WomenProducts;
use App\Livewire\Pages\Products\KidsProducts;
use App\Livewire\Pages\Products\Accessories;
use App\Livewire\Pages\Products\Shoes;
use App\Livewire\Pages\Collections;
use App\Livewire\Pages\Reviews;
use App\Livewire\Pages\Contact;
use App\Livewire\Pages\Account\Profile;
use App\Livewire\Pages\Account\Wishlist;
use App\Livewire\Pages\Account\Settings;
use App\Livewire\Pages\Cart;

// Home
Route::get('/', function () {
    return view('welcome');
})->name('home');

// Products Pages - Livewire
Route::get('/products/men', MenProducts::class)->name('products.men');
Route::get('/products/women', WomenProducts::class)->name('products.women');
Route::get('/products/kids', KidsProducts::class)->name('products.kids');
Route::get('/products/accessories', Accessories::class)->name('products.accessories');
Route::get('/products/shoes', Shoes::class)->name('products.shoes');

// Collections - Livewire
Route::get('/collections', Collections::class)->name('collections');

// Reviews - Livewire
Route::get('/reviews', Reviews::class)->name('reviews');

// Contact - Livewire
Route::get('/contact', Contact::class)->name('contact');

// Auth Pages - Direct Views (Without Layout/Navbar)
Route::get('/login', function () {
    return view('pages.auth.login');
})->name('login');

Route::get('/register', function () {
    return view('pages.auth.register');
})->name('register');

// Account Pages - Livewire
Route::get('/profile', Profile::class)->name('profile');
Route::get('/wishlist', Wishlist::class)->name('wishlist');
Route::get('/settings', Settings::class)->name('settings');

// Cart - Livewire
Route::get('/cart', Cart::class)->name('cart');
