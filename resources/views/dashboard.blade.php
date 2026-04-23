@extends('layout.app')

@section('title', 'Dashboard - Sistem Parkir')
@section('page-title', 'Dashboard')

@section('content')
    <div class="stats-grid">
        <div class="stat-card">
            <div class="stat-icon" style="background-color: #E6F3FF; color: var(--primary);">
                <i class="fas fa-car"></i>
            </div>
            <div class="stat-value">{{ $totalMobil ?? 0 }}</div>
            <div class="stat-label">Total Mobil</div>
        </div>

        <div class="stat-card">
            <div class="stat-icon" style="background-color: #E6FFFA; color: #38A169;">
                <i class="fas fa-motorcycle"></i>
            </div>
            <div class="stat-value">{{ $totalMotor ?? 0 }}</div>
            <div class="stat-label">Total Motor</div>
        </div>

        <div class="stat-card">
            <div class="stat-icon" style="background-color: #FFF5F5; color: #E53E3E;">
                <i class="fas fa-parking"></i>
            </div>
            <div class="stat-value">{{ $kendaraanParkir ?? 0 }}</div>
            <div class="stat-label">Kendaraan Parkir</div>
        </div>

        <div class="stat-card">
            <div class="stat-icon" style="background-color: #F5F3FF; color: #7C3AED;">
                <i class="fas fa-users"></i>
            </div>
            <div class="stat-value">{{ $totalMahasiswa ?? 0 }}</div>
            <div class="stat-label">Mahasiswa Terdaftar</div>
        </div>
    </div>

    <div style="background: white; padding: 25px; border-radius: 16px; border: 1px solid var(--border); box-shadow: 0 4px 6px rgba(0,0,0,0.02);">
        <div style="display: flex; justify-content: space-between; align-items: center; margin-bottom: 20px;">
            <h3 style="font-size: 16px; font-weight: 700; color: var(--text-dark);">
                <i class="fas fa-history" style="margin-right: 8px; color: var(--primary);"></i> Log Parkir Terbaru
            </h3>
            <a href="{{ route('parkir.index') }}" style="font-size: 13px; color: var(--primary); text-decoration: none; font-weight: 600;">Lihat Semua <i class="fas fa-arrow-right"></i></a>
        </div>

        <div style="overflow-x: auto;">
            <table style="width: 100%; border-collapse: collapse; text-align: left;">
                <thead>
                    <tr style="border-bottom: 2px solid var(--bg-light);">
                        <th style="padding: 12px; color: var(--text-light); font-size: 13px; font-weight: 600;">PLAT NOMOR</th>
                        <th style="padding: 12px; color: var(--text-light); font-size: 13px; font-weight: 600;">MERK</th>
                        <th style="padding: 12px; color: var(--text-light); font-size: 13px; font-weight: 600;">WAKTU MASUK</th>
                        <th style="padding: 12px; color: var(--text-light); font-size: 13px; font-weight: 600;">STATUS</th>
                    </tr>
                </thead>
                <tbody>
                    <tr>
                        <td colspan="4" style="padding: 40px; text-align: center; color: var(--text-light); font-size: 14px;">
                            <i class="fas fa-info-circle" style="display: block; font-size: 24px; margin-bottom: 10px;"></i>
                            Belum ada aktivitas parkir hari ini.
                        </td>
                    </tr>
                </tbody>
            </table>
        </div>
    </div>
@endsection