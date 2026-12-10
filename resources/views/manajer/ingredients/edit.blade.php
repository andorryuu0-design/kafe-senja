
@extends('layouts.app')

@section('content')
<style>
    .ingredient-page { max-width:1050px; margin:auto; }
    .ingredient-heading {
        display:flex; justify-content:space-between; align-items:center;
        gap:16px; margin-bottom:24px;
    }
    .ingredient-heading h1 { margin:0; color:#173f2c; font-size:26px; }
    .ingredient-heading p { margin:7px 0 0; color:#718078; }
    .ingredient-card {
        background:white; border:1px solid #e3eee7;
        border-radius:14px; overflow:hidden;
        box-shadow:0 5px 20px rgba(28,76,48,.05);
        margin-bottom:20px;
    }
    .ingredient-card-title {
        padding:18px 22px; background:#f2f8f4;
        border-bottom:1px solid #e3eee7;
    }
    .ingredient-card-title h3 { margin:0; color:#24583a; font-size:16px; }
    .ingredient-card-title p { margin:5px 0 0; color:#75877b; font-size:13px; }
    .ingredient-table { width:100%; border-collapse:collapse; }
    .ingredient-table th, .ingredient-table td {
        padding:15px 22px; text-align:left;
        border-bottom:1px solid #edf1ee; vertical-align:middle;
    }
    .ingredient-table th {
        width:32%; color:#405b49; background:#fbfdfb;
        font-size:13px; font-weight:600;
    }
    .ingredient-table td { color:#34483b; }
    .ingredient-table input, .ingredient-table select {
        width:100%; padding:11px 13px;
        border:1px solid #d8e5dc; border-radius:8px;
        background:white; color:#263d2e; outline:none;
    }
    .ingredient-table input:focus, .ingredient-table select:focus {
        border-color:#39945b;
        box-shadow:0 0 0 3px rgba(57,148,91,.10);
    }
    .ingredient-table input[readonly] {
        background:#f4f7f5; color:#617067; cursor:not-allowed;
    }
    .ingredient-hint { display:block; margin-top:6px; color:#849188; font-size:12px; }
    .ingredient-note {
        margin:18px 22px; padding:14px 16px;
        background:#f0f8f2; border:1px solid #dceee0;
        border-radius:9px; color:#386347; font-size:13px;
    }
    .ingredient-actions {
        display:flex; justify-content:flex-end; gap:10px;
        padding:18px 22px; border-top:1px solid #edf1ee;
    }
    .ingredient-btn {
        display:inline-flex; align-items:center; justify-content:center;
        padding:10px 17px; border-radius:8px;
        text-decoration:none; border:0; cursor:pointer;
        font-weight:600; font-size:13px;
    }
    .ingredient-primary { background:#287849; color:white; }
    .ingredient-primary:hover { background:#1f623b; }
    .ingredient-secondary { background:#edf2ee; color:#536459; }
    .ingredient-error {
        padding:14px 18px; margin-bottom:18px;
        border-radius:9px; background:#fff0f0; color:#a33333;
        border:1px solid #f1d1d1;
    }
    @media(max-width:650px) {
        .ingredient-table th, .ingredient-table td { display:block; width:100%; }
        .ingredient-table th { padding-bottom:5px; border:0; }
        .ingredient-table td { padding-top:5px; }
        .ingredient-heading { align-items:flex-start; }
    }
</style>

<div class="ingredient-page">
    <div class="ingredient-heading">
        <div>
            <h1>Edit Bahan Baku</h1>
            <p>Perbarui informasi {{ $ingredient->name }}.</p>
        </div>
        <a href="{{ route('manajer.bahan-baku.index') }}" class="ingredient-btn ingredient-secondary">
            ← Kembali
        </a>
    </div>

    @if($errors->any())
        <div class="ingredient-error">
            <strong>Periksa kembali data berikut:</strong>
            <ul style="margin:8px 0 0;">
                @foreach($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    <div class="ingredient-card">
        <div class="ingredient-card-title">
            <h3>Informasi Bahan</h3>
            <p>Ubah identitas dan pengaturan persediaan bahan.</p>
        </div>

        <form action="{{ route('manajer.bahan-baku.update', $ingredient) }}" method="POST">
            @csrf
            @method('PUT')

            <table class="ingredient-table">
                <tbody>
                    <tr>
                        <th><label for="name">Nama Bahan</label></th>
                        <td>
                            <input id="name" type="text" name="name"
                                   value="{{ old('name', $ingredient->name) }}" required>
                        </td>
                    </tr>
                    <tr>
                        <th><label for="base_unit">Satuan Dasar</label></th>
                        <td>
                            <select id="base_unit" name="base_unit" required>
                                <option value="g" {{ old('base_unit', $ingredient->base_unit) == 'g' ? 'selected' : '' }}>Gram (g)</option>
                                <option value="ml" {{ old('base_unit', $ingredient->base_unit) == 'ml' ? 'selected' : '' }}>Mililiter (ml)</option>
                                <option value="pcs" {{ old('base_unit', $ingredient->base_unit) == 'pcs' ? 'selected' : '' }}>Pcs (buah)</option>
                            </select>
                            <span class="ingredient-hint">Jangan ubah satuan jika bahan sudah digunakan dalam resep.</span>
                        </td>
                    </tr>
                    <tr>
                        <th><label for="min_stock">Batas Minimum Stok</label></th>
                        <td>
                            <input id="min_stock" type="number" name="min_stock"
                                   min="0" step="0.001"
                                   value="{{ old('min_stock', $ingredient->min_stock) }}" required>
                        </td>
                    </tr>
                    <tr>
                        <th>Stok Saat Ini</th>
                        <td>
                            <input type="text" readonly
                                   value="{{ number_format($ingredient->stock, 3, ',', '.') . ' ' . $ingredient->base_unit }}">
                            <span class="ingredient-hint">Stok hanya dapat diubah melalui menu Stok Masuk.</span>
                        </td>
                    </tr>
                    <tr>
                        <th>Harga per Satuan Dasar</th>
                        <td>
                            <input type="text" readonly
                                   value="Rp {{ number_format($ingredient->price_per_base_unit, 2, ',', '.') }}">
                            <span class="ingredient-hint">Harga dikelola melalui Supplier API.</span>
                        </td>
                    </tr>
                </tbody>
            </table>

            <div class="ingredient-note">
                <strong>Perhatian:</strong> Perubahan batas minimum akan memengaruhi indikator stok menipis pada halaman Bahan Baku.
            </div>

            <div class="ingredient-actions">
                <a href="{{ route('manajer.bahan-baku.index') }}" class="ingredient-btn ingredient-secondary">Batal</a>
                <button type="submit" class="ingredient-btn ingredient-primary">Simpan Perubahan</button>
            </div>
        </form>
    </div>
</div>
@endsection
