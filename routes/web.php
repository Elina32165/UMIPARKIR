<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\ParkirController;

// 1. Route Dashboard (Halaman Utama)
// Hapus route 'welcome' supaya tidak bentrok dengan Dashboard
Route::get('/', [DashboardController::class, 'index'])->name('dashboard');

// 2. Route Parkir
// Sesuaikan URL dan Name agar konsisten dengan link di Sidebar
Route::get('/parkir', [ParkirController::class, 'index'])->name('parkir.index');

// Jika kamu punya route lain seperti riwayat, tambahkan di bawahnya
// Route::get('/riwayat', [ParkirController::class, 'history'])->name('parkir.history');