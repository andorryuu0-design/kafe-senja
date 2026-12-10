
@extends('layouts.app')

@section('content')
<style>
    .ingredient-index {
        max-width: 1400px;
        margin: 0 auto;
    }

    .ingredient-header {
        display: flex;
        justify-content: space-between;
        align-items: center;
        gap: 20px;
        margin-bottom: 25px;
        flex-wrap: wrap;
    }

    .ingredient-header h1 {
        margin: 0;
        font-size: 27px;
        color: #19452e;
        font-weight: 700;
    }

    .ingredient-header p {
        margin: 7px 0 0;
        color: #78877d;
        font-size: 14px;
    }

    .ingredient-header-actions {
        display: flex;
        gap: 10px;
        flex-wrap: wrap;
    }

    .ingredient-btn {
        display: inline-flex;
        justify-content: center;
        align-items: center;
        gap: 7px;
        padding: 11px 17px;
        border-radius: 9px;
        font-size: 13px;
        font-weight: 600;
        text-decoration: none;
        border: 0;
        cursor: pointer;
        transition: .2s;
    }

    .ingredient-btn-api {
        background: #edf5ef;
        color: #286341;
        border: 1px solid #d8e8dc;
    }

    .ingredient-btn-api:hover {
        background: #e0eee3;
    }

    .ingredient-btn-add {
        background: #287849;
        color: white;
    }

    .ingredient-btn-add:hover {
        background: #1e603a;
    }

    .ingredient-alert {
        padding: 14px 18px;
        border-radius: 10px;
        margin-bottom: 18px;
        font-size: 13px;
    }

    .ingredient-alert-success {
        background: #edf8f0;
        color: #267044;
        border: 1px solid #d4ebda;
    }

    .ingredient-alert-danger {
        background: #fff0f0;
        color: #a33b3b;
        border: 1px solid #f1d5d5;
    }

    .ingredient-table-card {
        background: white;
        border: 1px solid #e3ece5;
        border-radius: 14px;
        overflow: hidden;
        box-shadow: 0 5px 22px rgba(32, 76, 48, .045);
    }

    .ingredient-table-top {
        padding: 19px 22px;
        display: flex;
        justify-content: space-between;
        align-items: center;
        gap: 12px;
        border-bottom: 1px solid #e9f0eb;
    }

    .ingredient-table-top h3 {
        margin: 0;
        color: #244b33;
        font-size: 16px;
    }

    .ingredient-table-top span {
        color: #829087;
        font-size: 12px;
    }

    .ingredient-table-wrap {
        width: 100%;
        overflow-x: auto;
    }

    .ingredient-table {
        width: 100%;
        min-width: 850px;
        border-collapse: collapse;
        text-align: left;
    }

    .ingredient-table thead th {
        background: #f1f7f2;
        color: #47634f;
        padding: 15px 17px;
        font-size: 12px;
        font-weight: 700;
        white-space: nowrap;
        border-bottom: 1px solid #e1ebe3;
    }

    .ingredient-table tbody td {
        padding: 16px 17px;
        border-bottom: 1px solid #edf1ee;
        color: #45564a;
        font-size: 13px;
        vertical-align: middle;
    }

    .ingredient-table tbody tr:last-child td {
        border-bottom: none;
    }

    .ingredient-table tbody tr:hover {
        background: #f8fbf8;
    }

    .ingredient-name {
        color: #254c34;
        font-weight: 700;
        font-size: 13px;
        margin-bottom: 5px;
    }

    .ingredient-unit {
        display: inline-block;
        padding: 3px 8px;
        background: #f0f4f1;
        color: #75847a;
        border-radius: 5px;
        font-size: 11px;
    }

    .ingredient-number {
        font-weight: 600;
        color: #344b3b;
        white-space: nowrap;
    }

    .ingredient-price {
        color: #245f3b;
        font-weight: 700;
        white-space: nowrap;
    }

    .ingredient-date {
        display: block;
        color: #89958c;
        font-size: 11px;
        margin-top: 5px;
    }

    .ingredient-status {
        display: inline-flex;
        align-items: center;
        gap: 6px;
        padding: 6px 10px;
        border-radius: 20px;
        font-size: 11px;
        font-weight: 700;
        white-space: nowrap;
    }

    .ingredient-status-danger {
        color: #b34b43;
        background: #fff0ed;
    }

    .ingredient-status-success {
        color: #267447;
        background: #eaf6ed;
    }

    .ingredient-edit {
        display: inline-flex;
        align-items: center;
        justify-content: center;
        padding: 7px 13px;
        border-radius: 7px;
        background: #edf5ef;
        color: #286341;
        border: 1px solid #dce9df;
        text-decoration: none;
        font-size: 12px;
        font-weight: 600;
        transition: .2s;
    }

    .ingredient-edit:hover {
        background: #dceee0;
    }

    .ingredient-empty {
        padding: 45px 20px !important;
        text-align: center;
        color: #89958c !important;
    }

    .ingredient-empty strong {
        display: block;
        color: #42634b;
        font-size: 15px;
        margin-bottom: 6px;
    }

    @media(max-width: 700px) {
        .ingredient-header {
            align-items: flex-start;
        }

        .ingredient-header-actions {
            width: 100%;
        }

        .ingredient-header-actions form,
        .ingredient-header-actions a {
            flex: 1;
        }

        .ingredient-btn {
            width: 100%;
        }
    }
</style>

<div class="ingredient-index">

    <div class="ingredient-header">
        <div>
            <h1>Bahan Baku</h1>
            <p>Kelola bahan dan pantau persediaan Cafe Senja.</p>
        </div>

        <div class="ingredient-header-actions">
            <form action="{{ route('manajer.supplier.update-prices') }}" method="POST">
                @csrf
                <button type="submit" class="ingredient-btn ingredient-btn-api">
                    ↻ Perbarui Harga API
                </button>
            </form>

            <a href="{{ route('manajer.bahan-baku.create') }}"
               class="ingredient-btn ingredient-btn-add">
                + Tambah Bahan
            </a>
        </div>
    </div>

    @if(session('success'))
        <div class="ingredient-alert ingredient-alert-success">
            ✓ {{ session('success') }}
        </div>
    @endif

    @if(session('error'))
        <div class="ingredient-alert ingredient-alert-danger">
            {{ session('error') }}
        </div>
    @endif

    @if($errors->any())
        <div class="ingredient-alert ingredient-alert-danger">
            <strong>Terjadi kesalahan:</strong>
            <ul style="margin:8px 0 0;">
                @foreach($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    <div class="ingredient-table-card">
        <div class="ingredient-table-top">
            <h3>Daftar Persediaan Bahan</h3>
            <span>{{ $ingredients->count() }} bahan terdaftar</span>
        </div>

        <div class="ingredient-table-wrap">
            <table class="ingredient-table">
                <thead>
                    <tr>
                        <th>NO.</th>
                        <th>Nama Bahan</th>
                        <th>Stok Saat Ini</th>
                        <th>Batas Minimum</th>
                        <th>Harga / Satuan Dasar</th>
                        <th>Status Stok</th>
                        <th>Aksi</th>
                    </tr>
                </thead>

                <tbody>
                    @forelse($ingredients as $ingredient)
                        <tr>
                            <td>{{ $loop->iteration }}</td>

                            <td>
                                <div class="ingredient-name">
                                    {{ $ingredient->name }}
                                </div>
                                <span class="ingredient-unit">
                                    {{ $ingredient->base_unit }}
                                </span>
                            </td>

                            <td>
                                <span class="ingredient-number">
                                    {{ number_format((float) $ingredient->stock, 3, ',', '.') }}
                                    {{ $ingredient->base_unit }}
                                </span>
                            </td>

                            <td>
                                {{ number_format((float) $ingredient->min_stock, 3, ',', '.') }}
                                {{ $ingredient->base_unit }}
                            </td>

                            <td>
                                <span class="ingredient-price">
                                    Rp {{ number_format((float) $ingredient->price_per_base_unit, 2, ',', '.') }}
                                </span>

                                <span class="ingredient-date">
                                    @if($ingredient->price_updated_at)
                                        Diperbarui: {{ $ingredient->price_updated_at->format('d/m/Y') }}
                                    @else
                                        Belum diperbarui
                                    @endif
                                </span>
                            </td>

                            <td>
                                @if($ingredient->stock <= $ingredient->min_stock)
                                    <span class="ingredient-status ingredient-status-danger">
                                        ● Stok Menipis
                                    </span>
                                @else
                                    <span class="ingredient-status ingredient-status-success">
                                        ● Aman
                                    </span>
                                @endif
                            </td>

                            <td>
                                <a href="{{ route('manajer.bahan-baku.edit', $ingredient) }}"
                                   class="ingredient-edit">
                                    ✎ Edit
                                </a>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="7" class="ingredient-empty">
                                <strong>Belum ada bahan baku</strong>
                                Tambahkan bahan baku untuk mulai mengelola persediaan.
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>

</div>
@endsection
