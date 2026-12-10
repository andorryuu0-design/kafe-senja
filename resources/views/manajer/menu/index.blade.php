
@extends('layouts.app')

@section('title', 'Kelola Menu')
@section('page-title', 'Kelola Menu')

@section('content')
<style>
    .menu-page { color: #263b30; }
    .menu-heading {
        display: flex; justify-content: space-between; align-items: center;
        gap: 16px; flex-wrap: wrap; margin-bottom: 22px;
    }
    .menu-heading h1 { margin: 0 0 6px; font-size: 27px; color: #234b35; }
    .menu-heading p { margin: 0; color: #819087; font-size: 14px; }
    .menu-card {
        background: #fff; border: 1px solid #e7eee8;
        border-radius: 14px; padding: 22px;
        box-shadow: 0 4px 15px rgba(35,75,53,.04);
    }
    .menu-table { width: 100%; border-collapse: collapse; min-width: 720px; }
    .menu-table th {
        padding: 15px 14px; background: #f2f7f3;
        color: #54705e; text-align: left; font-size: 12px;
        font-weight: 700; white-space: nowrap;
    }
    .menu-table td {
        padding: 15px 14px; border-bottom: 1px solid #edf1ed;
        font-size: 13px; color: #526258;
    }
    .menu-table tbody tr:hover { background: #fafcfb; }
    .menu-name { color: #294b36; font-weight: 700; }
    .menu-category {
        display: inline-block; padding: 5px 10px;
        background: #f0f5f1; color: #53745d;
        border-radius: 20px; font-size: 11px;
    }
    .menu-price { font-weight: 700; color: #315e40; white-space: nowrap; }
    .menu-status {
        display: inline-block; padding: 6px 11px;
        border-radius: 20px; font-size: 11px; font-weight: 700;
    }
    .menu-active { background: #e7f5eb; color: #27834a; }
    .menu-inactive { background: #f1f2f1; color: #788078; }
    .menu-action { display: flex; align-items: center; gap: 8px; }
    .menu-btn {
        display: inline-flex; align-items: center; justify-content: center;
        border: 0; border-radius: 7px; padding: 8px 11px;
        font-size: 12px; font-weight: 600; text-decoration: none;
        cursor: pointer; white-space: nowrap;
    }
    .menu-btn-primary { background: #287c47; color: white; padding: 11px 16px; }
    .menu-btn-primary:hover { background: #20663a; color: white; }
    .menu-btn-edit { background: #edf5ef; color: #287c47; }
    .menu-btn-edit:hover { background: #dcecdf; }
    .menu-btn-toggle { background: #f3f5f3; color: #596b5e; }
    .menu-btn-toggle:hover { background: #e8eee9; }
    .menu-empty { text-align: center; padding: 45px 15px; color: #87948a; }
    .menu-empty strong { display: block; color: #48634f; margin-bottom: 6px; }
    .menu-alert {
        padding: 13px 16px; border-radius: 9px;
        margin-bottom: 17px; font-size: 13px;
    }
    .menu-success { background: #e8f6ec; color: #287c47; }
    .menu-error { background: #fff0ef; color: #bd4942; }
</style>

<div class="menu-page">
    <div class="menu-heading">
        <div>
            <h1>Kelola Menu</h1>
            <p>Atur daftar makanan dan minuman Cafe Senja.</p>
        </div>

        <a href="{{ route('manajer.menu.create') }}" class="menu-btn menu-btn-primary">
            + Tambah Menu
        </a>
    </div>

    @if(session('success'))
        <div class="menu-alert menu-success">{{ session('success') }}</div>
    @endif

    @if(session('error'))
        <div class="menu-alert menu-error">{{ session('error') }}</div>
    @endif

    <div class="menu-card">
        <div style="margin-bottom:18px;">
            <h3 style="margin:0 0 5px;color:#294b36;font-size:17px;">Daftar Menu Cafe Senja</h3>
            <p style="margin:0;color:#8a978e;font-size:12px;">
                Total {{ $menus->count() }} menu terdaftar
            </p>
        </div>

        @if($menus->isEmpty())
            <div class="menu-empty">
                <strong>Belum ada menu</strong>
                Tambahkan menu pertama Cafe Senja melalui tombol Tambah Menu.
            </div>
        @else
            <div style="overflow-x:auto;">
                <table class="menu-table">
                    <thead>
                        <tr>
                            <th style="width:55px;">No</th>
                            <th>Nama Menu</th>
                            <th>Kategori</th>
                            <th>Harga Jual</th>
                            <th>Status</th>
                            <th style="min-width:170px;">Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach($menus as $menu)
                            <tr>
                                <td>{{ $loop->iteration }}</td>
                                <td>
                                    <span class="menu-name">{{ $menu->name }}</span>
                                </td>
                                <td>
                                    <span class="menu-category">
                                        {{ $menu->category->name ?? 'Tanpa kategori' }}
                                    </span>
                                </td>
                                <td class="menu-price">
                                    Rp {{ number_format($menu->price, 0, ',', '.') }}
                                </td>
                                <td>
                                    @if($menu->is_active)
                                        <span class="menu-status menu-active">Aktif</span>
                                    @else
                                        <span class="menu-status menu-inactive">Nonaktif</span>
                                    @endif
                                </td>
                                <td>
                                    <div class="menu-action">
                                        <a href="{{ route('manajer.menu.edit', $menu) }}"
                                           class="menu-btn menu-btn-edit">
                                            Edit
                                        </a>

                                        <form action="{{ route('manajer.menu.toggle-status', $menu) }}"
                                              method="POST">
                                            @csrf
                                            @method('PATCH')

                                            <button type="submit" class="menu-btn menu-btn-toggle">
                                                {{ $menu->is_active ? 'Nonaktifkan' : 'Aktifkan' }}
                                            </button>
                                        </form>
                                    </div>
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        @endif
    </div>
</div>
@endsection
