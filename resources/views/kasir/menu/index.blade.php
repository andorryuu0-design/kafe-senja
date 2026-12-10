
@extends('layouts.app')

@section('title', 'Daftar Menu')
@section('page-title', 'Daftar Menu')

@section('content')

<style>
    .menu-heading {
        display: flex;
        justify-content: space-between;
        align-items: center;
        gap: 15px;
        margin-bottom: 24px;
    }

    .menu-heading h2 {
        font-size: 21px;
        margin-bottom: 6px;
    }

    .menu-heading p {
        color: #89998e;
        font-size: 13px;
    }

    .menu-card {
        background: #fff;
        border: 1px solid #e9f0eb;
        border-radius: 14px;
        padding: 24px;
    }

    .menu-card-header {
        display: flex;
        justify-content: space-between;
        align-items: center;
        margin-bottom: 20px;
    }

    .menu-card-header h3 {
        font-size: 16px;
    }

    .menu-count {
        color: #89998e;
        font-size: 12px;
    }

    .menu-table-wrap {
        width: 100%;
        overflow-x: auto;
    }

    .menu-table {
        width: 100%;
        border-collapse: collapse;
        min-width: 650px;
    }

    .menu-table th {
        background: #f4f8f5;
        color: #607568;
        padding: 14px;
        text-align: left;
        font-size: 12px;
        white-space: nowrap;
    }

    .menu-table td {
        padding: 16px 14px;
        border-bottom: 1px solid #edf1ee;
        color: #405548;
        font-size: 13px;
    }

    .menu-table tbody tr:last-child td {
        border-bottom: none;
    }

    .menu-table tbody tr:hover {
        background: #f8fbf8;
    }

    .menu-name {
        font-weight: bold;
        color: #304b39;
    }

    .menu-price {
        font-weight: bold;
        color: #287c47;
    }

    .menu-badge {
        display: inline-block;
        padding: 6px 11px;
        border-radius: 20px;
        font-size: 11px;
        font-weight: bold;
        white-space: nowrap;
    }

    .badge-available {
        background: #e9f5ec;
        color: #287c47;
    }

    .badge-unavailable {
        background: #fff0ef;
        color: #cf5550;
    }

    .menu-empty {
        padding: 35px 15px;
        text-align: center;
        color: #89998e;
        font-size: 13px;
    }

    @media(max-width: 650px) {
        .menu-heading {
            align-items: flex-start;
            flex-direction: column;
        }

        .menu-card {
            padding: 15px;
        }
    }
</style>

<div class="menu-heading">
    <div>
        <h2>Daftar Menu</h2>
        <p>Lihat daftar menu dan ketersediaannya untuk pesanan pelanggan.</p>
    </div>

    <a href="{{ route('kasir.pesanan.create') }}" class="btn btn-primary">
        + Buat Pesanan
    </a>
</div>

<div class="menu-card">
    <div class="menu-card-header">
        <h3>Menu Cafe Senja</h3>
        <span class="menu-count">{{ $menus->count() }} menu</span>
    </div>

    <div class="menu-table-wrap">
        <table class="menu-table">
            <thead>
                <tr>
                    <th>No.</th>
                    <th>Nama Menu</th>
                    <th>Kategori</th>
                    <th>Harga</th>
                    <th>Ketersediaan</th>
                </tr>
            </thead>

            <tbody>
                @forelse($menus as $index => $menu)
                    <tr>
                        <td>{{ $index + 1 }}</td>

                        <td class="menu-name">
                            {{ $menu->name }}
                        </td>

                        <td>
                            {{ $menu->category->name ?? '-' }}
                        </td>

                        <td class="menu-price">
                            Rp{{ number_format($menu->price, 0, ',', '.') }}
                        </td>

                        <td>
                            @if(!$menu->is_active)
                                <span class="menu-badge badge-unavailable">
                                    Nonaktif
                                </span>
                            @elseif(!$menu->has_recipe)
                                <span class="menu-badge badge-unavailable">
                                    Belum Ada Resep
                                </span>
                            @elseif(!$menu->stock_available)
                                <span class="menu-badge badge-unavailable">
                                    Stok Tidak Cukup
                                </span>
                            @else
                                <span class="menu-badge badge-available">
                                    Tersedia
                                </span>
                            @endif
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="5">
                            <div class="menu-empty">
                                Belum ada menu yang terdaftar.
                            </div>
                        </td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>

@endsection
