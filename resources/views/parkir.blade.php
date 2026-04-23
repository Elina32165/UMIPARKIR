@extends('layout.app')

@section('page-title', 'Data Riwayat Parkir')

@section('content')
    <div class="stats-grid">
        <div class="stat-card">
            <div class="stat-value">0</div>
            <div class="stat-label">Kendaraan Parkir</div>
        </div>
        <div class="stat-card">
            <div class="stat-value">Rp 0</div>
            <div class="stat-label">Total Pendapatan</div>
        </div>
    </div>

    <div style="background: white; padding: 25px; border-radius: 16px; border: 1px solid var(--border);">
        <div style="display: flex; justify-content: space-between; align-items: center;">
            <h3 style="font-size: 16px;"><i class="fas fa-list"></i> Log Parkir Terbaru</h3>
            <button class="modal-btn modal-btn-confirm" style="padding: 10px 20px;">
                <i class="fas fa-plus"></i> Tambah Log
            </button>
        </div>

        <table class="rental-table">
            <thead>
                <tr>
                    <th>No. Plat</th>
                    <th>Waktu Masuk</th>
                    <th>Waktu Keluar</th>
                    <th>Durasi</th>
                    <th>Biaya</th>
                    <th>Status</th>
                    <th>Aksi</th>
                </tr>
            </thead>
            <tbody>
                {{-- Data akan muncul di sini dari @foreach --}}
                @forelse($parkir as $item)
                <tr>
                    <td><strong>{{ $item->no_plat }}</strong></td>
                    <td>{{ $item->waktu_masuk }}</td>
                    <td>{{ $item->waktu_keluar ?? '-' }}</td>
                    <td>{{ $item->durasi ?? '-' }}</td>
                    <td>Rp {{ number_format($item->biaya, 0, ',', '.') }}</td>
                    <td>
                        <span class="status-badge {{ $item->status == 'Parkir' ? 'status-active' : 'status-completed' }}">
                            {{ $item->status }}
                        </span>
                    </td>
                    <td>
                        <button class="modal-btn" style="color: var(--warning); background: none;"><i class="fas fa-trash"></i></button>
                    </td>
                </tr>
                @empty
                <tr>
                    <td colspan="7" style="text-align: center; padding: 50px; color: var(--text-light);">
                        <i class="fas fa-car-side" style="font-size: 30px; display: block; margin-bottom: 10px;"></i>
                        Belum ada data parkir hari ini.
                    </td>
                </tr>
                @endforelse
            </tbody>
        </table>
    </div>
@endsection