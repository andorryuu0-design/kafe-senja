
@extends('layouts.app')

@section('title', 'Dashboard Manajer')
@section('page-title', 'Dashboard Manajer')

@section('content')

<div class="welcome">
    <h2>Selamat datang, {{ auth()->user()->name }}!</h2>
    <p>
        Kelola operasional Cafe Senja melalui satu tempat.
        Pantau menu, bahan baku, resep, dan laporan usaha.
    </p>
</div>

<h3 class="section-title">Ringkasan Usaha</h3>

<div class="stats">

    {{-- TOTAL PENJUALAN --}}
    <div class="stat-card">
        <div class="stat-top">
            <small>Total Penjualan</small>
            <div class="stat-icon">💰</div>
        </div>
        <h3>Rp {{ number_format($totalRevenue, 0, ',', '.') }}</h3>
        <small>Penjualan dari pesanan selesai</small>
    </div>

    {{-- TOTAL PESANAN --}}
    <div class="stat-card">
        <div class="stat-top">
            <small>Total Pesanan</small>
            <div class="stat-icon">🧾</div>
        </div>
        <h3>{{ $totalOrders }}</h3>
        <small>Pesanan selesai</small>
    </div>

    {{-- MENU AKTIF --}}
    <div class="stat-card">
        <div class="stat-top">
            <small>Menu Aktif</small>
            <div class="stat-icon">☕</div>
        </div>
        <h3>{{ $activeMenus }}</h3>
        <small>Menu tersedia</small>
    </div>

    {{-- STOK MINIMUM --}}
    <div class="stat-card">
        <div class="stat-top">
            <small>Stok Minimum</small>
            <div class="stat-icon">📦</div>
        </div>
        <h3>{{ $lowStock }}</h3>
        <small>Bahan perlu diperhatikan</small>
    </div>

</div>

{{-- AKSES PENGELOLAAN --}}
<div class="panel">
    <div class="panel-header">
        <h3>Akses Pengelolaan</h3>
        <span>Menu manajer</span>
    </div>

    <div class="quick-links">

        <a href="{{ route('manajer.menu.index') }}" class="quick-link">
            <div class="quick-icon">☕</div>
            <strong>Kelola Menu</strong>
            <small>Tambah dan atur menu Cafe Senja</small>
        </a>

        <a href="{{ route('manajer.bahan-baku.index') }}" class="quick-link">
            <div class="quick-icon">📦</div>
            <strong>Bahan Baku</strong>
            <small>Kelola bahan dan batas minimum stok</small>
        </a>

        <a href="{{ route('manajer.resep.index') }}" class="quick-link">
            <div class="quick-icon">📋</div>
            <strong>Resep</strong>
            <small>Atur komposisi bahan setiap menu</small>
        </a>

        <a href="{{ route('manajer.stock-in.index') }}" class="quick-link">
            <div class="quick-icon">↗</div>
            <strong>Stok Masuk</strong>
            <small>Catat penambahan stok bahan</small>
        </a>

        <a href="{{ route('manajer.laporan.index') }}" class="quick-link">
            <div class="quick-icon">📊</div>
            <strong>Laporan</strong>
            <small>Lihat penjualan, stok, dan margin</small>
        </a>

    </div>
</div>

{{-- INFORMASI STOK --}}
<div class="panel">
    <div class="panel-header">
        <h3>Informasi Stok</h3>
        <span>Pemantauan bahan baku</span>
    </div>

    <div class="empty-state">
        Informasi persediaan dapat dilihat melalui halaman Bahan Baku.
    </div>
</div>

@endsection
