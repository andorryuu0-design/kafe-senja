
@extends('layouts.app')

@section('content')
<style>
    .recipe-page { color: #263b32; }
    .recipe-header {
        display: flex; justify-content: space-between; align-items: center;
        gap: 16px; flex-wrap: wrap; margin-bottom: 24px;
    }
    .recipe-header h1 { margin: 0 0 6px; font-size: 28px; color: #244b38; }
    .recipe-header p { margin: 0; color: #718078; }
    .recipe-btn {
        display: inline-flex; align-items: center; justify-content: center;
        gap: 7px; padding: 10px 16px; border-radius: 9px;
        text-decoration: none; font-weight: 600; border: 1px solid transparent;
        cursor: pointer; transition: .2s;
    }
    .recipe-btn-primary { background: #287a50; color: white; }
    .recipe-btn-primary:hover { background: #206541; color: white; }
    .recipe-btn-outline {
        background: #f0f8f2; color: #287a50; border-color: #cfe5d5;
    }
    .recipe-btn-outline:hover { background: #e2f1e6; color: #205f3e; }
    .recipe-card {
        background: white; border: 1px solid #e2ebe5; border-radius: 14px;
        padding: 20px; margin-bottom: 18px;
        box-shadow: 0 3px 12px rgba(31, 73, 48, .045);
    }
    .recipe-card-head {
        display: flex; justify-content: space-between; align-items: center;
        gap: 12px; flex-wrap: wrap; margin-bottom: 14px;
    }
    .recipe-card h3 { margin: 0 0 5px; font-size: 18px; color: #244b38; }
    .recipe-category { color: #829087; font-size: 13px; }
    .recipe-count {
        display: inline-block; margin-top: 8px; padding: 4px 9px;
        background: #edf7ef; color: #287a50; border-radius: 20px;
        font-size: 12px; font-weight: 600;
    }
    .recipe-table-wrap { overflow-x: auto; }
    .recipe-table { width: 100%; border-collapse: collapse; min-width: 420px; }
    .recipe-table th {
        text-align: left; padding: 12px 14px; background: #f2f8f3;
        color: #456653; font-size: 13px; font-weight: 700;
        border-bottom: 1px solid #e0ebe2;
    }
    .recipe-table td {
        padding: 13px 14px; border-bottom: 1px solid #edf1ee;
        color: #42534a; font-size: 14px;
    }
    .recipe-table tr:last-child td { border-bottom: 0; }
    .recipe-empty {
        padding: 18px; background: #f8faf8; border: 1px dashed #d8e4db;
        border-radius: 10px; color: #7b8980; text-align: center;
    }
    .recipe-alert {
        padding: 13px 16px; margin-bottom: 18px; border-radius: 9px;
        background: #eaf6ed; color: #24633d; border: 1px solid #cce8d2;
    }
    @media(max-width: 600px) {
        .recipe-header h1 { font-size: 23px; }
        .recipe-card { padding: 15px; }
    }
</style>

<div class="recipe-page">
    <div class="recipe-header">
        <div>
            <h1>Resep Menu</h1>
            <p>Kelola komposisi bahan baku yang dibutuhkan untuk setiap menu.</p>
        </div>

        <a href="{{ route('manajer.resep.create') }}" class="recipe-btn recipe-btn-primary">
            + Tambah Resep
        </a>
    </div>

    @if(session('success'))
        <div class="recipe-alert">{{ session('success') }}</div>
    @endif

    @forelse($menus as $menu)
        <div class="recipe-card">
            <div class="recipe-card-head">
                <div>
                    <h3>{{ $menu->name }}</h3>
                    <div class="recipe-category">
                        {{ $menu->category->name ?? 'Tanpa kategori' }}
                    </div>
                    <span class="recipe-count">
                        {{ $menu->recipeItems->count() }} bahan resep
                    </span>
                </div>

                <a href="{{ route('manajer.resep.edit', $menu->id) }}"
                   class="recipe-btn recipe-btn-outline">
                    Edit Resep
                </a>
            </div>

            @if($menu->recipeItems->count())
                <div class="recipe-table-wrap">
                    <table class="recipe-table">
                        <thead>
                            <tr>
                                <th style="width: 55px;">No.</th>
                                <th>Bahan Baku</th>
                                <th>Jumlah per Porsi</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach($menu->recipeItems as $item)
                                <tr>
                                    <td>{{ $loop->iteration }}</td>
                                    <td><strong>{{ $item->ingredient->name }}</strong></td>
                                    <td>
                                        {{ number_format((float) $item->quantity, 3, ',', '.') }}
                                        {{ $item->ingredient->base_unit }}
                                    </td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
            @else
                <div class="recipe-empty">
                    Menu ini belum memiliki resep.
                </div>
            @endif
        </div>
    @empty
        <div class="recipe-card">
            <div class="recipe-empty">Belum ada data menu untuk dibuatkan resep.</div>
        </div>
    @endforelse
</div>
@endsection
