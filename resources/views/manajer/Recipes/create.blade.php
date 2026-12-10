
@extends('layouts.app')

@section('content')
<style>
    .recipe-form-page { color: #263b32; max-width: 1050px; }
    .recipe-form-header { margin-bottom: 22px; }
    .recipe-form-header h1 { margin: 0 0 6px; color: #244b38; font-size: 27px; }
    .recipe-form-header p { margin: 0; color: #718078; }
    .recipe-form-card {
        background: #fff; border: 1px solid #e2ebe5; border-radius: 14px;
        padding: 24px; box-shadow: 0 3px 12px rgba(31,73,48,.045);
        margin-bottom: 18px;
    }
    .recipe-section-title {
        color: #285b3e; font-size: 16px; font-weight: 700;
        margin: 0 0 16px;
    }
    .recipe-field { margin-bottom: 20px; }
    .recipe-field label {
        display: block; margin-bottom: 8px; color: #40584a;
        font-size: 14px; font-weight: 600;
    }
    .recipe-control {
        display: block; width: 100%; box-sizing: border-box;
        min-height: 44px; padding: 10px 12px; border: 1px solid #d7e2da;
        border-radius: 8px; background: #fff; color: #34483b; font-size: 14px;
        outline: none;
    }
    .recipe-control:focus {
        border-color: #55a875; box-shadow: 0 0 0 3px rgba(68,155,99,.12);
    }
    .recipe-help { color: #829087; font-size: 12px; margin-top: 6px; }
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
    .ingredient-table .recipe-control { min-height: 40px; }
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
    @media(max-width: 600px) {
        .recipe-form-card { padding: 16px; }
        .recipe-form-header h1 { font-size: 23px; }
    }
</style>

<div class="recipe-form-page">
    <div class="recipe-form-header">
        <h1>Tambah Resep</h1>
        <p>Atur bahan baku dan jumlah yang dibutuhkan untuk membuat satu porsi menu.</p>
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

    <form method="POST" action="{{ route('manajer.resep.store') }}">
        @csrf

        <div class="recipe-form-card">
            <h3 class="recipe-section-title">Informasi Menu</h3>

            <div class="recipe-field" style="margin-bottom: 0;">
                <label for="menu_id">Pilih Menu</label>
                <select name="menu_id" id="menu_id" class="recipe-control" required>
                    <option value="">-- Pilih Menu --</option>
                    @foreach($menus as $menu)
                        <option value="{{ $menu->id }}"
                            {{ old('menu_id') == $menu->id ? 'selected' : '' }}>
                            {{ $menu->name }}
                        </option>
                    @endforeach
                </select>
                <div class="recipe-help">Pilih menu yang akan diatur komposisi resepnya.</div>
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
                        @foreach(old('items', [['ingredient_id' => '', 'quantity' => '']]) as $i => $item)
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
                                           placeholder="Contoh: 15"
                                           value="{{ $item['quantity'] ?? '' }}" required>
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
                Masukkan jumlah bahan untuk satu porsi. Gunakan satuan dasar yang tertera pada pilihan bahan.
            </div>
        </div>

        <div class="recipe-actions">
            <button type="submit" class="recipe-btn recipe-btn-primary">
                Simpan Resep
            </button>
            <a href="{{ route('manajer.resep.index') }}" class="recipe-btn recipe-btn-back">
                Kembali
            </a>
        </div>
    </form>
</div>

<script>
let ingredientIndex = {{ count(old('items', [['ingredient_id' => '', 'quantity' => '']])) }};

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
