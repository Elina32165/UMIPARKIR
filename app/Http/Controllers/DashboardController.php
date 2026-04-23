<?php

namespace App\Http\Controllers;

use App\Models\User;
use App\Models\Kendaraan;
use App\Models\Transaksi;
use Illuminate\Http\Request;

class DashboardController extends Controller
{
    public function index()
    {
        // Statistik untuk stat-cards
        $totalMobil = Kendaraan::where('jenis', 'mobil')->count();
        $totalMotor = Kendaraan::where('jenis', 'motor')->count();
        $parkirAktif = Transaksi::where('status', 'parkir')->count();
        $totalMahasiswa = User::where('role', 'mahasiswa')->count();

        // Ambil 5 riwayat parkir terbaru dengan relasi kendaraan
        $recentLogs = Transaksi::with('kendaraan')->latest()->take(5)->get();

        return view('dashboard', compact(
            'totalMobil', 
            'totalMotor', 
            'parkirAktif', 
            'totalMahasiswa', 
            'recentLogs'
        ));
    }
}
