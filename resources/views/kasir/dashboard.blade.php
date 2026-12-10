@extends('layouts.app')

@section('title', 'Dashboard Kasir')
@section('page-title', 'Dashboard Kasir')

@section('content')

<style>
    .table-wrap {
        overflow-x: auto;
        margin-top: 16px;
    }

    .order-table {
        width: 100%;
        border-collapse: collapse;
        font-size: 14px;
    }

    .order-table th {
        text-align: left;
        padding: 12px 16px;
        font-size: 12px;
        font-weight: 600;
        letter-spacing: .04em;
        text-transform: uppercase;
        color: #6b7a72;
        background: #f4f8f5;
        border-bottom: 1px solid #e3ece6;
        white-space: nowrap;
    }

    .order-table th:first-child { border-radius: 10px 0 0 10px; }
    .order-table th:last-child  { border-radius: 0 10px 10px 0; }

    .order-table td {
        padding: 14px 16px;
        color: #26342c;
        border-bottom: 1px solid #eef3ef;
        white-space: nowrap;
    }

    .order-table tbody tr:hover { background: #f9fcfa; }
    .order-table tbody tr:last-child td { border-bottom: none; }

    .order-table .kode { font-weight: 600; color: #1f7a4d; }
    .order-table .text-right { text-align: right; }

    .badge {
        display: inline-block;
        padding: 4px 12px;
        border-radius: 999px;
        font-size: 12px;
        font-weight: 600;
    }
    .badge-baru     { background: #fff4d6; color: #a66a00; }
    .badge-diproses { background: #dfeeff; color: #1d5fb0; }
    .badge-selesai  { background: #dcf3e5; color: #1f7a4d; }
</style>

<div class="welcome">
    <h2>Selamat bertugas, {{ auth()->user()->name }}!</h2>
    <p>
        Kelola pesanan pelanggan Cafe Senja,
        perbarui status pesanan, dan bantu pelanggan dengan layanan terbaik.
    </p>
</div>

<h3 class="section-title">Ringkasan Pesanan</h3>

<div class="stats">
    <div class="stat-card">
        <div class="stat-top">
            <small>Pesanan Baru</small>
            <div class="stat-icon">🧾</div>
        </div>
        <h3>{{ $totalBaru }}</h3>
        <small>Menunggu diproses</small>
    </div>

    <div class="stat-card">
        <div class="stat-top">
            <small>Diproses</small>
            <div class="stat-icon">⏳</div>
        </div>
        <h3>{{ $totalDiproses }}</h3>
        <small>Sedang disiapkan</small>
    </div>

    <div class="stat-card">
        <div class="stat-top">
            <small>Selesai</small>
            <div class="stat-icon">✓</div>
        </div>
        <h3>{{ $totalSelesai }}</h3>
        <small>Pesanan selesai</small>
    </div>

    <div class="stat-card">
        <div class="stat-top">
            <small>Total Pesanan</small>
            <div class="stat-icon">▤</div>
        </div>
        <h3>{{ $totalPesanan }}</h3>
        <small>Seluruh pesanan tercatat</small>
    </div>
</div>

<div class="panel">
    <div class="panel-header">
        <h3>Akses Kasir</h3>
        <span>Menu transaksi</span>
    </div>

    <div class="quick-links">

        <a href="{{ route('kasir.pesanan.index') }}" class="quick-link">
            <div class="quick-icon">🧾</div>
            <strong>Pesanan</strong>
            <small>Lihat dan kelola pesanan pelanggan</small>
        </a>

        <a href="{{ route('kasir.menu.index') }}" class="quick-link">
            <div class="quick-icon">☕</div>
            <strong>Daftar Menu</strong>
            <small>Lihat daftar menu dan ketersediaan stok</small>
        </a>

        <a href="{{ route('kasir.pesanan.create') }}" class="quick-link">
            <div class="quick-icon">＋</div>
            <strong>Buat Pesanan</strong>
            <small>Catat transaksi pelanggan baru</small>
        </a>

    </div>
</div>

<div class="panel" id="aktivitas-pesanan">
    <div class="panel-header">
        <h3>Aktivitas Pesanan</h3>
        <span>5 pesanan terbaru</span>
    </div>

    @if($pesananTerbaru->isEmpty())
        <div class="empty-state">
            Belum ada pesanan yang tercatat.
        </div>
    @else
        <div class="table-wrap">
            <table class="order-table">
                <thead>
                    <tr>
                        <th>Kode Pesanan</th>
                        <th>Meja</th>
                        <th>Tanggal</th>
                        <th class="text-right">Total</th>
                        <th>Status</th>
                    </tr>
                </thead>

                <tbody>
                    @foreach($pesananTerbaru as $pesanan)
                        <tr>
                            <td class="kode">#{{ $pesanan->id }}</td>
                            <td>{{ $pesanan->table_number }}</td>
                            <td>{{ $pesanan->created_at->format('d/m/Y H:i') }}</td>
                            <td class="text-right">
                                Rp{{ number_format($pesanan->total, 0, ',', '.') }}
                            </td>
                            <td>
                                <span class="badge badge-{{ strtolower($pesanan->status) }}">
                                    {{ ucfirst($pesanan->status) }}
                                </span>
                            </td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
    @endif
</div>

@endsection 