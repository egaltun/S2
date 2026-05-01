<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\SimpleAuthController;
use App\Http\Controllers\ComplaintController;

//  kullanıcı paneli routeları

// anasayfa tüm şikayetleri göster
Route::get('/', function () {
    return view('welcome'); 
});

// şikayet oluşturma 
Route::get('/create', function () {
    return view('create'); 
});

// yetkili paneli routeları

// admin giriş sayfası
Route::get('/admin/login', function () {
    // zaten giriş yapmışsa dashboarda yönlendir
    if (session('is_admin_logged_in')) {
        return redirect('/admin/dashboard');
    }
    return view('admin.login');
});

// admin dashboard sayfası
Route::get('/admin/dashboard', function () {
    // giriş kontrolü
    if (!session('is_admin_logged_in')) {
        return redirect('/admin/login');
    }
    return view('admin.dashboard');
});

// API routeları (js fetch için)

// auth 
Route::post('/simple-login', [SimpleAuthController::class, 'login']);
Route::post('/simple-logout', [SimpleAuthController::class, 'logout']);
Route::get('/check-auth', [SimpleAuthController::class, 'checkAuth']);

// şikayet (herkese açık)
Route::get('/complaints', [ComplaintController::class, 'index']);
Route::post('/complaints', [ComplaintController::class, 'store']);

// şikayet (sadece admin)
Route::get('/admin/complaints', [ComplaintController::class, 'adminIndex']);
Route::put('/admin/complaints/{id}', [ComplaintController::class, 'updateStatus']);