
@extends('layouts.app')

@section('title', 'Detail Pesanan')
@section('page-title', 'Detail Pesanan')

@section('content')

<style>
    .detail-heading {
        display: flex;
        justify-content: space-between;
        align-items: center;
        gap: 15px;
        margin-bottom: 24px;
    }

    .detail-heading h2 {
        font-size: 21px;
        margin-bottom: 6px;
    }

    .detail-heading p {
        font-size: 13px;
        color: #89998e;
    }

    .detail-grid {
        display: grid;
        grid-template-columns: repeat(2, minmax(0, 1fr));
        gap: 18px;
        margin-bottom: 20px;
    }

    .detail-card {
        background: #fff;
        border: 1px solid #e9f0eb;
        border-radius: 14px;
        padding: 22px;
    }

    .detail-card h3 {
        font-size: 15px;
        margin-bottom: 20px;
    }

    .detail-info {
        display: flex;
        justify-content: space-between;
        gap: 15px;
        padding: 12px 0;
        border-bottom: 1px solid #edf1ee;
        font-size: 13px;
    }

    .detail-info:last-child {
        border-bottom: none;
    }

    .detail-info span {
        color: #89998e;
    }

    .detail-info strong {
        text-align: right;
        color: #354b3c;
    }

    .detail-table-wrap {
        width: 100%;
        overflow-x: auto;
    }

    .detail-table {
        width: 100%;
        border-collapse: collapse;
        min-width: 520px;
    }

    .detail-table th {
        padding: 14px;
        background: #f4f8f5;
        text-align: left;
        color: #607568;
        font-size: 12px;
    }

    .detail-table td {
        padding: 15px 14px;
        border-bottom: 1px solid #edf1ee;
        font-size: 13px;
        color: #405548;
    }

    .detail-table tbody tr:last-child td {
        border-bottom: none;
    }

    .payment-summary {
        max-width: 450px;
        margin-left: auto;
    }

    .payment-row {
        display: flex;
        justify-content: space-between;
        gap: 15px;
        margin-bottom: 15px;
        font-size: 13px;
        color: #718077;
    }

    .payment-row strong {
        color: #354b3c;
    }

    .payment-total {
        border-top: 1px solid #e9f0eb;
        padding-top: 18px;
        margin-top: 18px;
        display: flex;
        justify-content: space-between;
        align-items: center;
        gap: 15px;
    }

    .payment-total span {
        font-weight: bold;
        font-size: 14px;
    }

    .payment-total strong {
        font-size: 22px;
        color: #287c47;
    }

    .detail-status {
        display: inline-block;
        padding: 7px 12px;
        border-radius: 20px;
        font-size: 11px;
        font-weight: bold;
    }

    .status-baru {
        background: #fff5df;
        color: #a87519;
    }

    .status-diproses {
        background: #eaf2ff;
        color: #3566a5;
    }

    .status-selesai {
        background: #e9f5ec;
        color: #287c47;
    }

    .status-dibatalkan {
        background: #fff0ef;
        color: #cf5550;
    }

    .detail-actions {
        display: flex;
        flex-wrap: wrap;
        gap: 10px;
        margin-top: 20px;
    }

    .detail-actions form {
        margin: 0;
    }

    .btn-cancel {
        padding: 10px 16px;
        border: none;
        border-radius: 8px;
        background: #fff0ef;
        color: #cf5550;
        font-size: 12px;
        font-weight: bold;
        cursor: pointer;
    }

    .btn-cancel:hover {
        background: #ffe2e0;
    }

    .btn-back-detail {
        display: inline-flex;
        align-items: center;
        padding: 10px 16px;
        border: 1px solid #dce8df;
        border-radius: 8px;
        color: #607568 !important;
        text-decoration: none;
        font-size: 12px;
        font-weight: bold;
    }

    .detail-notice {
        margin-top: 18px;
        padding: 14px 16px;
        border-radius: 9px;
        background: #f4f8f5;
        color: #607568;
        font-size: 12px;
    }

    @media(max-width: 700px) {
        .detail-grid {
            grid-template-columns: 1fr;
        }

        .detail-heading {
            align-items: flex-start;
            flex-direction: column;
        }

        .detail-card {
            padding: 16px;
        }

        .payment-summary {
            max-width: 100%;
        }
    }
</style>

<div class="detail-heading">
    <div>
        <h2>Detail Pesanan #{{ $order->id }}</h2>
        <p>Informasi lengkap transaksi Cafe Senja.</p>
    </div>

    <a href="{{ route('kasir.pesanan.index') }}" class="btn-back-detail">
        ← Kembali ke Pesanan
    </a>
</div>

@if(session('success'))
    <div class="alert alert-success">
        {{ session('success') }}
    </div>
@endif

@if($errors->any())
    <div class="alert alert-danger">
        @foreach($errors->all() as $error)
            <div>{{ $error }}</div>
        @endforeach
    </div>
@endif

<div class="detail-grid">
    <div class="detail-card">
        <h3>Informasi Transaksi</h3>

        <div class="detail-info">
            <span>Kode Pesanan</span>
            <strong>#{{ $order->id }}</strong>
        </div>

        <div class="detail-info">
            <span>Nomor Meja</span>
            <strong>
                {{ $order->table_number ? 'Meja '.$order->table_number : '-' }}
            </strong>
        </div>

        <div class="detail-info">
            <span>Tanggal Pesanan</span>
            <strong>{{ $order->created_at->format('d/m/Y H:i') }}</strong>
        </div>

        <div class="detail-info">
            <span>Metode Pembayaran</span>
            <strong>{{ strtoupper($order->payment_method) }}</strong>
        </div>
    </div>

    <div class="detail-card">
        <h3>Status Pesanan</h3>

        <div class="detail-info">
            <span>Status Saat Ini</span>
            <strong>
                @if($order->status === 'baru')
                    <span class="detail-status status-baru">Baru</span>
                @elseif($order->status === 'diproses')
                    <span class="detail-status status-diproses">Diproses</span>
                @elseif($order->status === 'selesai')
                    <span class="detail-status status-selesai">Selesai</span>
                @elseif($order->status === 'dibatalkan')
                    <span class="detail-status status-dibatalkan">Dibatalkan</span>
                @else
                    {{ ucfirst($order->status) }}
                @endif
            </strong>
        </div>

        <div class="detail-info">
            <span>Kasir</span>
            <strong>{{ $order->cashier?->name ?? '-' }}</strong>
        </div>

        @if($order->cancelled_at)
            <div class="detail-info">
                <span>Waktu Pembatalan</span>
                <strong>{{ $order->cancelled_at->format('d/m/Y H:i') }}</strong>
            </div>
        @endif
    </div>
</div>

<div class="detail-card" style="margin-bottom:20px;">
    <h3>Daftar Menu Pesanan</h3>

    <div class="detail-table-wrap">
        <table class="detail-table">
            <thead>
                <tr>
                    <th>Nama Menu</th>
                    <th>Harga</th>
                    <th>Jumlah</th>
                    <th>Subtotal</th>
                </tr>
            </thead>

            <tbody>
                @forelse($order->items as $item)
                    <tr>
                        <td><strong>{{ $item->menu_name }}</strong></td>
                        <td>
                            Rp{{ number_format($item->unit_price, 0, ',', '.') }}
                        </td>
                        <td>{{ $item->quantity }}</td>
                        <td>
                            Rp{{ number_format($item->subtotal, 0, ',', '.') }}
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="4" style="text-align:center;">
                            Tidak ada item pesanan.
                        </td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>

<div class="detail-card">
    <h3>Rincian Pembayaran</h3>

    <div class="payment-summary">
        <div class="payment-row">
            <span>Subtotal</span>
            <strong>Rp{{ number_format($order->subtotal, 0, ',', '.') }}</strong>
        </div>

        <div class="payment-row">
            <span>Biaya Layanan (5%)</span>
            <strong>Rp{{ number_format($order->service_charge, 0, ',', '.') }}</strong>
        </div>

        <div class="payment-row">
            <span>Pajak (10%)</span>
            <strong>Rp{{ number_format($order->tax, 0, ',', '.') }}</strong>
        </div>

        <div class="payment-total">
            <span>Total Pembayaran</span>
            <strong>Rp{{ number_format($order->total, 0, ',', '.') }}</strong>
        </div>
    </div>

    <div class="detail-actions">
        @if($order->status === 'baru')
            <form action="{{ route('kasir.pesanan.status', $order->id) }}" method="POST">
                @csrf
                @method('PATCH')
                <input type="hidden" name="status" value="diproses">

                <button type="submit" class="btn btn-primary">
                    Proses Pesanan
                </button>
            </form>

            <form action="{{ route('kasir.pesanan.cancel', $order->id) }}"
                  method="POST"
                  onsubmit="return confirm('Yakin ingin membatalkan pesanan ini?')">
                @csrf

                <button type="submit" class="btn-cancel">
                    Batalkan Pesanan
                </button>
            </form>

        @elseif($order->status === 'diproses')
            <form action="{{ route('kasir.pesanan.status', $order->id) }}" method="POST">
                @csrf
                @method('PATCH')
                <input type="hidden" name="status" value="selesai">

                <button type="submit" class="btn btn-primary">
                    Tandai Selesai
                </button>
            </form>

        @else
            <div class="detail-notice">
                @if($order->status === 'selesai')
                    Pesanan telah selesai. Tidak ada perubahan status lagi.
                @elseif($order->status === 'dibatalkan')
                    Pesanan telah dibatalkan dan stok bahan telah dikembalikan.
                @endif
            </div>
        @endif
    </div>
</div>

@endsection
