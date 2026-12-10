
@extends('layouts.app')

@section('content')
@php
    $recipeItems = old('items', $menu->recipeItems->map(fn($item) => [
        'ingredient_id' => $item->ingredient_id,
        'quantity' => $item->quantity,
    ])->toArray());

    if (count($recipeItems) === 0) {
        $recipeItems = [['ingredient_id' => '', 'quantity' => '']];
    }
@endphp

<style>
    .recipe-form-page { color: #263b32; max-width: 1050px; }
    .recipe-form-header { margin-bottom: 22px; }
    .recipe-form-header h1 { margin: 0 0 6px; color: #244b38; font-size: 27px; }
    .recipe-form-header p { margin: 0; color: #718078; }
    .recipe-breadcrumb {
        display: inline-block; margin-bottom: 12px; color: #398158;
        text-decoration: none; font-size: 13px; font-weight: 600;
    }
    .recipe-breadcrumb:hover { text-decoration: underline; }
    .recipe-form-card {
        background: #fff; border: 1px solid #e2ebe5; border-radius: 14px;
        padding: 24px; box-shadow: 0 3px 12px rgba(31,73,48,.045);
        margin-bottom: 18px;
    }
    .recipe-section-title {
        color: #285b3e; font-size: 16px; font-weight: 700;
        margin: 0 0 16px;
    }
    .recipe-menu-info {
        padding: 14px 16px; background: #f1f8f2;
        border: 1px solid #dcecdf; border-radius: 9px;
    }
    .recipe-menu-info small {
        display: block; color: #7b8c80; margin-bottom: 4px;
    }
    .recipe-menu-info strong { color: #285b3e; font-size: 16px; }
    .ingredient-table-wrap { overflow-x: auto; }
    .ingredient-table {
        width: 100%; min-width: 560px; border-collapse: collapse;
    }
    .ingredient-table th {
        background: #f1f7f2; color: #456653; text-align: left;
        padding: 12px; font-size: 13px; border-bottom: 1px solid #e0ebe2;
    }
    .ingredient-table td {
        padding: 10px 12px; border-bottom: 1px solid #edf1ee;
    }
    .ingredient-table tr:last-child td { border-bottom: 0; }
    .recipe-control {
        display: block; width: 100%; box-sizing: border-box;
        min-height: 42px; padding: 10px 12px; border: 1px solid #d7e2da;
        border-radius: 8px; background: #fff; color: #34483b; font-size: 14px;
        outline: none;
    }
    .recipe-control:focus {
        border-color: #55a875; box-shadow: 0 0 0 3px rgba(68,155,99,.12);
    }
    .recipe-btn {
        display: inline-flex; align-items: center; justify-content: center;
        padding: 10px 16px; border-radius: 9px; border: 1px solid transparent;
        text-decoration: none; font-size: 14px; font-weight: 600; cursor: pointer;
        transition: .2s;
    }
    .recipe-btn-primary { background: #287a50; color: white; }
    .recipe-btn-primary:hover { background: #206541; color: white; }
    .recipe-btn-add { background: #edf7ef; color: #287a50; border-color: #cfe5d5; }
    .recipe-btn-add:hover { background: #e1f0e5; }
    .recipe-btn-remove { background: #fff1f0; color: #bd5149; border-color: #f3d4d1; }
    .recipe-btn-remove:hover { background: #ffe5e2; }
    .recipe-btn-back { background: #f4f6f4; color: #5d6b62; border-color: #e0e6e1; }
    .recipe-actions { display: flex; gap: 10px; flex-wrap: wrap; margin-top: 20px; }
    .recipe-alert {
        padding: 13px 16px; margin-bottom: 18px; border-radius: 9px;
        background: #fff0ef; color: #a33d36; border: 1px solid #f0d0cd;
    }
    .recipe-alert ul { margin: 0; padding-left: 20px; }
    .recipe-help { color: #829087; font-size: 12px; margin-top: 12px; }
    @media(max-width: 600px) {
        .recipe-form-card { padding: 16px; }
        .recipe-form-header h1 { font-size: 23px; }
    }
</style>

<div class="recipe-form-page">
    <div class="recipe-form-header">
        <a href="{{ route('manajer.resep.index') }}" class="recipe-breadcrumb">
            ← Kembali ke Resep Menu
        </a>
        <h1>Edit Resep</h1>
        <p>Perbarui komposisi bahan baku untuk menu ini.</p>
    </div>

    @if($errors->any())
        <div class="recipe-alert">
            <strong>Periksa kembali data berikut:</strong>
            <ul>
                @foreach($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    <form method="POST" action="{{ route('manajer.resep.update', $menu->id) }}">
        @csrf
        @method('PUT')

        <div class="recipe-form-card">
            <h3 class="recipe-section-title">Informasi Menu</h3>
            <div class="recipe-menu-info">
                <small>Resep untuk menu</small>
                <strong>{{ $menu->name }}</strong>
            </div>
        </div>

        <div class="recipe-form-card">
            <h3 class="recipe-section-title">Daftar Bahan Baku</h3>

            <div class="ingredient-table-wrap">
                <table class="ingredient-table">
                    <thead>
                        <tr>
                            <th style="width: 55%;">Nama Bahan</th>
                            <th style="width: 30%;">Jumlah per Porsi</th>
                            <th style="width: 15%;">Aksi</th>
                        </tr>
                    </thead>
                    <tbody id="ingredient-list">
                        @foreach($recipeItems as $i => $item)
                            <tr class="ingredient-row">
                                <td>
                                    <select name="items[{{ $i }}][ingredient_id]"
                                            class="recipe-control" required>
                                        <option value="">-- Pilih Bahan --</option>
                                        @foreach($ingredients as $ingredient)
                                            <option value="{{ $ingredient->id }}"
                                                {{ ($item['ingredient_id'] ?? '') == $ingredient->id ? 'selected' : '' }}>
                                                {{ $ingredient->name }} ({{ $ingredient->base_unit }})
                                            </option>
                                        @endforeach
                                    </select>
                                </td>
                                <td>
                                    <input type="number" step="0.001" min="0.001"
                                           name="items[{{ $i }}][quantity]"
                                           class="recipe-control"
                                           value="{{ $item['quantity'] ?? '' }}"
                                           placeholder="Contoh: 15" required>
                                </td>
                                <td>
                                    <button type="button" class="recipe-btn recipe-btn-remove remove-row">
                                        Hapus
                                    </button>
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>

            <div style="margin-top: 16px;">
                <button type="button" id="add-row" class="recipe-btn recipe-btn-add">
                    + Tambah Bahan
                </button>
            </div>

            <div class="recipe-help">
                Jumlah bahan dihitung untuk satu porsi menu. Pastikan satuan sesuai dengan satuan dasar bahan baku.
            </div>
        </div>

        <div class="recipe-actions">
            <button type="submit" class="recipe-btn recipe-btn-primary">
                Simpan Perubahan
            </button>
            <a href="{{ route('manajer.resep.index') }}" class="recipe-btn recipe-btn-back">
                Kembali
            </a>
        </div>
    </form>
</div>

<script>
let ingredientIndex = {{ count($recipeItems) }};

document.getElementById('add-row').addEventListener('click', function () {
    const list = document.getElementById('ingredient-list');
    const row = document.createElement('tr');

    row.className = 'ingredient-row';
    row.innerHTML = `
        <td>
            <select name="items[${ingredientIndex}][ingredient_id]"
                    class="recipe-control" required>
                <option value="">-- Pilih Bahan --</option>
                @foreach($ingredients as $ingredient)
                    <option value="{{ $ingredient->id }}">
                        {{ $ingredient->name }} ({{ $ingredient->base_unit }})
                    </option>
                @endforeach
            </select>
        </td>
        <td>
            <input type="number" step="0.001" min="0.001"
                   name="items[${ingredientIndex}][quantity]"
                   class="recipe-control" placeholder="Contoh: 15" required>
        </td>
        <td>
            <button type="button" class="recipe-btn recipe-btn-remove remove-row">
                Hapus
            </button>
        </td>
    `;

    list.appendChild(row);
    ingredientIndex++;
});

document.getElementById('ingredient-list').addEventListener('click', function (event) {
    if (event.target.closest('.remove-row')) {
        const rows = document.querySelectorAll('.ingredient-row');

        if (rows.length > 1) {
            event.target.closest('.ingredient-row').remove();
        }
    }
});
</script>
@endsection
