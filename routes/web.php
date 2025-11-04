<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\HomeController;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\ProductController;
use App\Http\Controllers\AuctionController;
use App\Http\Controllers\BidController;
use App\Http\Controllers\OrderController;

// Home route
Route::get('/', [HomeController::class, 'index'])->name('home');

// Authentication routes
Route::get('/login', [AuthController::class, 'showLoginForm'])->name('login');
Route::post('/login', [AuthController::class, 'login']);
Route::get('/register', [AuthController::class, 'showRegistrationForm'])->name('register');
Route::post('/register', [AuthController::class, 'register']);
Route::post('/logout', [AuthController::class, 'logout'])->name('logout');

// Product routes
Route::get('/products', [ProductController::class, 'index'])->name('product.list');
Route::get('/products/{id}', [ProductController::class, 'show'])->name('product.show');

// Auction routes
Route::get('/auctions', [AuctionController::class, 'index'])->name('auction.list');
Route::get('/auctions/{id}', [AuctionController::class, 'show'])->name('auction.detail');

// Bid routes
Route::post('/auctions/{id}/bid', [BidController::class, 'placeBid'])->name('bid.place');

// Order routes
Route::get('/orders', [OrderController::class, 'index'])->name('order.history');
Route::get('/orders/{id}', [OrderController::class, 'show'])->name('order.detail');