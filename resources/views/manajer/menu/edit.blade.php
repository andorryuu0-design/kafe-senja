
@extends('layouts.app')

@section('content')
<style>
    .menu-form-page { max-width: 850px; color: #263b30; }
    .menu-form-header { margin-bottom: 22px; }
    .menu-form-header h1 { margin: 0 0 6px; color: #234b35; font-size: 27px; }
    .menu-form-header p { margin: 0; color: #819087; font-size: 14px; }
    .menu-form-card {
        background: white; border: 1px solid #e7eee8;
        border-radius: 14px; padding: 27px;
        box-shadow: 0 4px 15px rgba(35,75,53,.04);
    }
    .menu-form-group { margin-bottom: 20px; }
    .menu-form-group label {
        display: block; margin-bottom: 8px;
        color: #405b48; font-size: 13px; font-weight: 700;
    }
    .menu-form-group input, .menu-form-group select,
    .menu-form-group textarea {
        width: 100%; box-sizing: border-box;
        border: 1px solid #dce6de; border-radius: 8px;
        padding: 12px 13px; font-size: 13px;
        color: #354b3b; background: #fff; outline: none;
    }
    .menu-form-group input:focus, .menu-form-group select:focus,
    .menu-form-group textarea:focus {
        border-color: #65a779;
        box-shadow: 0 0 0 3px rgba(101,167,121,.12);
    }
    .menu-form-group textarea { resize: vertical; min-height: 100px; }
    .menu-form-group small { display: block; color: #c34d47; margin-top: 6px; }
    .menu-form-actions {
        display: flex; gap: 10px; flex-wrap: wrap;
        border-top: 1px solid #edf1ed; padding-top: 20px; margin-top: 8px;
    }
    .menu-form-btn {
        display: inline-flex; justify-content: center; align-items: center;
        padding: 11px 18px; border: 0; border-radius: 8px;
        font-size: 13px; font-weight: 600; text-decoration: none; cursor: pointer;
    }
    .menu-form-save { background: #287c47; color: white; }
    .menu-form-save:hover { background: #20663a; color: white; }
    .menu-form-cancel { background: #f0f3f0; color: #596b5e; }
    .menu-form-cancel:hover { background: #e5ebe6; color: #405b48; }
    .menu-form-error {
        background: #fff0ef; color: #bd4942;
        padding: 13px 17px; border-radius: 9px;
        margin-bottom: 17px; font-size: 13px;
    }
    .menu-current-info {
        background: #f3f8f4; border: 1px solid #e4eee5;
        padding: 13px 15px; border-radius: 9px;
        margin-bottom: 20px; font-size: 12px; color: #58705e;
    }
</style>

<div class="menu-form-page">
    <div class="menu-form-header">
        <h1>Edit Menu</h1>
        <p>Perbarui informasi menu Cafe Senja.</p>
    </div>

    @if($errors->any())
        <div class="menu-form-error">
            <strong>Periksa kembali data yang dimasukkan:</strong>
            <ul style="margin:8px 0 0;padding-left:20px;">
                @foreach($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    <div class="menu-form-card">
        <div class="menu-current-info">
            Sedang mengedit menu: <strong>{{ $menu->name }}</strong>
        </div>

        <form action="{{ route('manajer.menu.update', $menu->id) }}" method="POST">
            @csrf
            @method('PUT')

            <div class="menu-form-group">
                <label for="name">Nama Menu</label>
                <input type="text" id="name" name="name"
                       value="{{ old('name', $menu->name) }}" required>
                @error('name')
                    <small>{{ $message }}</small>
                @enderror
            </div>

            <div class="menu-form-group">
                <label for="category_id">Kategori Menu</label>
                <select id="category_id" name="category_id" required>
                    <option value="">-- Pilih Kategori --</option>
                    @foreach($categories as $category)
                        <option value="{{ $category->id }}"
                            {{ old('category_id', $menu->category_id) == $category->id ? 'selected' : '' }}>
                            {{ $category->name }}
                        </option>
                    @endforeach
                </select>
                @error('category_id')
                    <small>{{ $message }}</small>
                @enderror
            </div>

            <div class="menu-form-group">
                <label for="description">Deskripsi</label>
                <textarea id="description" name="description"
                          placeholder="Tuliskan deskripsi singkat menu...">{{ old('description', $menu->description) }}</textarea>
                @error('description')
                    <small>{{ $message }}</small>
                @enderror
            </div>

            <div class="menu-form-group">
                <label for="price">Harga Jual (Rp)</label>
                <input type="number" id="price" name="price"
                       value="{{ old('price', $menu->price) }}"
                       min="0" step="1" required>
                @error('price')
                    <small>{{ $message }}</small>
                @enderror
            </div>

            <div class="menu-form-actions">
                <button type="submit" class="menu-form-btn menu-form-save">
                    Simpan Perubahan
                </button>
                <a href="{{ route('manajer.menu.index') }}"
                   class="menu-form-btn menu-form-cancel">
                    Batal
                </a>
            </div>
        </form>
    </div>
</div>
@endsection
