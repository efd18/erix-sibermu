<?php

use App\Http\Controllers\Admin\UmkmApprovalController;
use App\Http\Controllers\Auth\LoginController;
use App\Http\Controllers\Auth\RegisterController;
use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return view('welcome');
});

Route::view('/login', 'auth.login')->name('login');

Route::post('/login', [LoginController::class, 'store'])
    ->name('login.authenticate');

Route::post('/logout', [LoginController::class, 'destroy'])
    ->middleware('auth')
    ->name('logout');

Route::view('/dashboard', 'dashboard')
    ->middleware('auth')
    ->name('dashboard');

Route::get('/admin/umkm-approvals', [UmkmApprovalController::class, 'index'])
    ->middleware('auth')
    ->name('admin.umkm-approvals.index');

Route::post('/admin/umkm-approvals/{user}/approve', [UmkmApprovalController::class, 'approve'])
    ->middleware('auth')
    ->name('admin.umkm-approvals.approve');

Route::post('/admin/umkm-approvals/{user}/reject', [UmkmApprovalController::class, 'reject'])
    ->middleware('auth')
    ->name('admin.umkm-approvals.reject');
    
Route::get('/register', [RegisterController::class, 'create'])
    ->name('register');

Route::post('/register', [RegisterController::class, 'store'])
    ->name('register.store');
    