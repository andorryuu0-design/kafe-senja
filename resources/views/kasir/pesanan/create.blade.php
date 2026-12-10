
@extends('layouts.app')

@section('title', 'Buat Pesanan')
@section('page-title', 'Buat Pesanan')

@section('content')

<style>
    .order-heading {
        margin-bottom: 24px;
    }

    .order-heading h2 {
        font-size: 21px;
        margin-bottom: 7px;
    }

    .order-heading p {
        color: #89998e;
        font-size: 13px;
    }

    .order-panel {
        background: #fff;
        border: 1px solid #e9f0eb;
        border-radius: 14px;
        padding: 24px;
        margin-bottom: 20px;
    }

    .order-panel-title {
        font-size: 16px;
        font-weight: bold;
        margin-bottom: 20px;
        color: #263b2e;
    }

    .order-info-grid {
        display: grid;
        grid-template-columns: repeat(2, minmax(0, 1fr));
        gap: 20px;
    }

    .order-field label {
        display: block;
        font-size: 12px;
        font-weight: bold;
        color: #607568;
        margin-bottom: 9px;
    }

    .order-field select {
        width: 100%;
        padding: 12px;
        border: 1px solid #dce8df;
        border-radius: 8px;
        background: #fff;
        color: #263b2e;
        outline: none;
    }

    .order-field select:focus {
        border-color: #83bd91;
    }

    .order-table {
        width: 100%;
        border-collapse: collapse;
        min-width: 650px;
    }

    .order-table th {
        text-align: left;
        padding: 14px 15px;
        background: #f4f8f5;
        color: #607568;
        font-size: 12px;
        white-space: nowrap;
    }

    .order-table td {
        padding: 15px;
        border-bottom: 1px solid #edf1ee;
        font-size: 13px;
        color: #405548;
    }

    .order-table tbody tr:last-child td {
        border-bottom: none;
    }

    .order-table tbody tr:hover {
        background: #f8fbf8;
    }

    .quantity-input {
        width: 85px;
        padding: 9px;
        border: 1px solid #dce8df;
        border-radius: 7px;
        outline: none;
        text-align: center;
    }

    .quantity-input:focus {
        border-color: #83bd91;
    }

    .availability {
        display: inline-block;
        padding: 6px 10px;
        border-radius: 20px;
        font-size: 11px;
        font-weight: bold;
    }

    .available {
        background: #e9f5ec;
        color: #287c47;
    }

    .unavailable {
        background: #fff0ef;
        color: #cf5550;
    }

    .order-summary {
        max-width: 470px;
        margin-left: auto;
    }

    .summary-row {
        display: flex;
        justify-content: space-between;
        gap: 15px;
        margin-bottom: 15px;
        color: #718077;
        font-size: 13px;
    }

    .summary-row strong {
        color: #263b2e;
    }

    .summary-divider {
        border: 0;
        border-top: 1px solid #e9f0eb;
        margin: 18px 0;
    }

    .summary-total {
        display: flex;
        justify-content: space-between;
        align-items: center;
        gap: 15px;
        margin-bottom: 22px;
    }

    .summary-total span {
        font-size: 14px;
        font-weight: bold;
    }

    .summary-total strong {
        font-size: 23px;
        color: #287c47;
    }

    .order-actions {
        display: flex;
        justify-content: flex-end;
        gap: 10px;
        flex-wrap: wrap;
    }

    .btn-back {
        display: inline-flex;
        align-items: center;
        justify-content: center;
        padding: 11px 17px;
        border-radius: 8px;
        border: 1px solid #dce8df;
        color: #607568 !important;
        text-decoration: none;
        font-size: 12px;
        font-weight: bold;
    }

    .error-box {
        background: #fff0ef;
        border: 1px solid #f5d3d1;
        color: #b42318;
        padding: 15px 18px;
        border-radius: 10px;
        margin-bottom: 20px;
        font-size: 13px;
    }

    .error-box ul {
        padding-left: 20px;
        margin-top: 7px;
    }

    .menu-count {
        font-size: 12px;
        color: #89998e;
    }

    @media (max-width: 650px) {
        .order-panel {
            padding: 16px;
        }

        .order-info-grid {
            grid-template-columns: 1fr;
        }

        .order-summary {
            max-width: 100%;
        }

        .order-actions {
            flex-direction: column;
        }

        .order-actions .btn,
        .order-actions .btn-back {
            width: 100%;
        }
    }
</style>

<div class="order-heading">
    <h2>Buat Pesanan Baru</h2>
    <p>Pilih menu, tentukan jumlah, dan lengkapi informasi pesanan pelanggan.</p>
</div>

@if($errors->any())
    <div class="error-box">
        <strong>Pesanan belum dapat disimpan:</strong>
        <ul>
            @foreach($errors->all() as $error)
                <li>{{ $error }}</li>
            @endforeach
        </ul>
    </div>
@endif

<form action="{{ route('kasir.pesanan.store') }}" method="POST">
    @csrf

    <div class="order-panel">
        <h3 class="order-panel-title">Informasi Pesanan</h3>

        <div class="order-info-grid">
            <div class="order-field">
                <label for="table_number">Nomor Meja</label>
                <select name="table_number" id="table_number" required>
                    <option value="">Pilih meja</option>
                    @for($i = 1; $i <= 10; $i++)
                        <option value="{{ $i }}"
                            @selected(old('table_number') == $i)>
                            Meja {{ $i }}
                        </option>
                    @endfor
                </select>
            </div>

            <div class="order-field">
                <label for="payment_method">Metode Pembayaran</label>
                <select name="payment_method" id="payment_method" required>
                    <option value="cash"
                        @selected(old('payment_method', 'cash') == 'cash')>
                        Tunai
                    </option>
                    <option value="qris"
                        @selected(old('payment_method') == 'qris')>
                        QRIS
                    </option>
                </select>
            </div>
        </div>
    </div>

    <div class="order-panel">
        <div class="panel-header">
            <h3 class="order-panel-title" style="margin-bottom:0;">
                Pilih Menu
            </h3>
            <span class="menu-count">{{ $menus->count() }} menu</span>
        </div>

        <div style="overflow-x:auto;">
            <table class="order-table">
                <thead>
                    <tr>
                        <th>Nama Menu</th>
                        <th>Kategori</th>
                        <th>Harga</th>
                        <th>Ketersediaan</th>
                        <th>Jumlah</th>
                    </tr>
                </thead>

                <tbody>
                    @forelse($menus as $menu)
                        <tr>
                            <td>
                                <strong>{{ $menu->name }}</strong>
                            </td>

                            <td>
                                {{ $menu->category->name ?? '-' }}
                            </td>

                            <td>
                                Rp{{ number_format($menu->price, 0, ',', '.') }}
                            </td>

                            <td>
                                @if($menu->can_order)
                                    <span class="availability available">
                                        Tersedia
                                    </span>
                                @else
                                    <span class="availability unavailable">
                                        Tidak tersedia
                                    </span>
                                @endif
                            </td>

                            <td>
                                <input
                                    type="number"
                                    name="items[{{ $menu->id }}]"
                                    class="quantity-input"
                                    data-price="{{ $menu->price }}"
                                    min="0"
                                    max="99"
                                    value="{{ old('items.'.$menu->id, 0) }}"
                                    @disabled(!$menu->can_order)
                                >
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="5" style="text-align:center;padding:30px;">
                                Belum ada menu yang tersedia.
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>

    <div class="order-panel">
        <h3 class="order-panel-title">Ringkasan Pembayaran</h3>

        <div class="order-summary">
            <div class="summary-row">
                <span>Subtotal</span>
                <strong id="subtotal">Rp0</strong>
            </div>

            <div class="summary-row">
                <span>Biaya layanan (5%)</span>
                <strong id="service">Rp0</strong>
            </div>

            <div class="summary-row">
                <span>Pajak (10%)</span>
                <strong id="tax">Rp0</strong>
            </div>

            <hr class="summary-divider">

            <div class="summary-total">
                <span>Total Pembayaran</span>
                <strong id="total">Rp0</strong>
            </div>
        </div>

        <div class="order-actions">
            <a href="{{ route('kasir.pesanan.index') }}" class="btn-back">
                Kembali
            </a>

            <button type="submit" class="btn btn-primary">
                Simpan Pesanan
            </button>
        </div>
    </div>
</form>

<script>
document.addEventListener('DOMContentLoaded', function () {
    const inputs = document.querySelectorAll('.quantity-input');

    function rupiah(number) {
        return 'Rp' + Math.round(number).toLocaleString('id-ID');
    }

    function calculate() {
        let subtotal = 0;

        inputs.forEach(input => {
            const quantity = Math.max(0, parseInt(input.value) || 0);
            const price = parseFloat(input.dataset.price) || 0;

            subtotal += quantity * price;
        });

        const service = Math.round(subtotal * 0.05 * 100) / 100;
        const tax = Math.round((subtotal + service) * 0.10 * 100) / 100;
        const total = subtotal + service + tax;

        document.getElementById('subtotal').textContent = rupiah(subtotal);
        document.getElementById('service').textContent = rupiah(service);
        document.getElementById('tax').textContent = rupiah(tax);
        document.getElementById('total').textContent = rupiah(total);
    }

    inputs.forEach(input => {
        input.addEventListener('input', calculate);
    });

    calculate();
});
</script>

@endsection
