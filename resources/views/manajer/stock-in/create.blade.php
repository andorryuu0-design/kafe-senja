@extends('layouts.app')

@section('content')
<div class="container">

    <div style="margin-bottom:25px;">
        <h2>Tambah Stok Bahan Baku</h2>
        <p style="color:#89998e;">
            Catat penambahan stok bahan baku Cafe Senja.
        </p>
    </div>

    @if($errors->any())
        <div style="background:#fde8e8; color:#a83232; padding:15px; border-radius:8px; margin-bottom:20px;">
            <strong>Periksa kembali data berikut:</strong>
            <ul style="margin-bottom:0; margin-top:8px;">
                @foreach($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    <div style="background:white; border:1px solid #e5eee7; border-radius:12px; padding:25px; max-width:700px;">

        <form method="POST" action="{{ route('manajer.stock-in.store') }}">
            @csrf

            <div style="margin-bottom:20px;">
                <label style="display:block; margin-bottom:8px; font-weight:600;">
                    Pilih Bahan Baku
                </label>

                <select name="ingredient_id" required
                        style="width:100%; padding:12px; border:1px solid #dce5de; border-radius:8px;">
                    <option value="">-- Pilih Bahan Baku --</option>

                    @foreach($ingredients as $ingredient)
                        <option value="{{ $ingredient->id }}"
                            {{ old('ingredient_id') == $ingredient->id ? 'selected' : '' }}>
                            {{ $ingredient->name }} ({{ $ingredient->base_unit }})
                        </option>
                    @endforeach
                </select>
            </div>

            <div style="margin-bottom:20px;">
                <label style="display:block; margin-bottom:8px; font-weight:600;">
                    Jumlah Stok Masuk
                </label>

                <input type="number"
                       name="quantity"
                       step="0.001"
                       min="0.001"
                       value="{{ old('quantity') }}"
                       placeholder="Contoh: 500"
                       required
                       style="width:100%; padding:12px; border:1px solid #dce5de; border-radius:8px;">

                <small style="color:#89998e;">
                    Masukkan jumlah sesuai satuan dasar bahan (g, ml, atau pcs).
                </small>
            </div>

            <div style="margin-bottom:20px;">
                <label style="display:block; margin-bottom:8px; font-weight:600;">
                    Tanggal Stok Masuk
                </label>

                <input type="date"
                       name="occurred_at"
                       value="{{ old('occurred_at', now()->format('Y-m-d')) }}"
                       required
                       style="width:100%; padding:12px; border:1px solid #dce5de; border-radius:8px;">
            </div>

            <div style="margin-bottom:25px;">
                <label style="display:block; margin-bottom:8px; font-weight:600;">
                    Keterangan (Opsional)
                </label>

                <textarea name="note"
                          rows="3"
                          placeholder="Contoh: Pembelian bahan baku dari supplier"
                          style="width:100%; padding:12px; border:1px solid #dce5de; border-radius:8px;">{{ old('note') }}</textarea>
            </div>

            <button type="submit"
                    style="background:#27834a; color:white; border:none; padding:12px 22px; border-radius:8px; cursor:pointer;">
                Simpan Stok
            </button>

            <a href="{{ route('manajer.stock-in.index') }}"
               style="display:inline-block; margin-left:10px; color:#65756a; text-decoration:none;">
                Kembali
            </a>

        </form>
    </div>
</div>
@endsection
