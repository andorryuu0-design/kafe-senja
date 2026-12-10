
@extends('layouts.app')

@section('title', 'Kelola Pesanan')
@section('page-title', 'Kelola Pesanan')

@section('content')

<style>
    .orders-heading {
        display: flex;
        justify-content: space-between;
        align-items: center;
        gap: 15px;
        margin-bottom: 24px;
    }

    .orders-heading h2 {
        font-size: 21px;
        margin-bottom: 6px;
    }

    .orders-heading p {
        color: #89998e;
        font-size: 13px;
    }

    .orders-card {
        background: #fff;
        border: 1px solid #e9f0eb;
        border-radius: 14px;
        padding: 24px;
    }

    .orders-card-header {
        display: flex;
        justify-content: space-between;
        align-items: center;
        gap: 12px;
        margin-bottom: 20px;
    }

    .orders-card-header h3 {
        font-size: 16px;
    }

    .orders-count {
        color: #89998e;
        font-size: 12px;
    }

    .orders-table-wrap {
        width: 100%;
        overflow-x: auto;
    }

    .orders-table {
        width: 100%;
        border-collapse: collapse;
        min-width: 720px;
    }

    .orders-table th {
        background: #f4f8f5;
        color: #607568;
        padding: 14px;
        text-align: left;
        font-size: 12px;
        white-space: nowrap;
    }

    .orders-table td {
        padding: 16px 14px;
        border-bottom: 1px solid #edf1ee;
        color: #405548;
        font-size: 13px;
        white-space: nowrap;
    }

    .orders-table tbody tr:hover {
        background: #f8fbf8;
    }

    .order-code {
        font-weight: bold;
        color: #287c47;
    }

    .order-status {
        display: inline-block;
        padding: 6px 11px;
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

    .detail-button {
        display: inline-flex;
        align-items: center;
        justify-content: center;
        padding: 8px 13px;
        border-radius: 7px;
        background: #e9f5ec;
        color: #287c47 !important;
        text-decoration: none;
        font-size: 12px;
        font-weight: bold;
    }

    .detail-button:hover {
        background: #dcefe1;
    }

    .orders-empty {
        padding: 35px 15px;
        text-align: center;
        color: #89998e;
        font-size: 13px;
    }

    .orders-pagination {
        margin-top: 20px;
    }

    @media(max-width: 650px) {
        .orders-heading {
            align-items: flex-start;
            flex-direction: column;
        }

        .orders-card {
            padding: 15px;
        }
    }
</style>

<div class="orders-heading">
    <div>
        <h2>Kelola Pesanan</h2>
        <p>Lihat transaksi dan pesanan pelanggan Cafe Senja.</p>
    </div>

    <a href="{{ route('kasir.pesanan.create') }}" class="btn btn-primary">
        + Buat Pesanan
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

<div class="orders-card">
    <div class="orders-card-header">
        <h3>Daftar Pesanan</h3>
        <span class="orders-count">
            {{ $orders->total() }} pesanan
        </span>
    </div>

    <div class="orders-table-wrap">
        <table class="orders-table">
            <thead>
                <tr>
                    <th>Kode Pesanan</th>
                    <th>Meja</th>
                    <th>Tanggal</th>
                    <th>Pembayaran</th>
                    <th>Total</th>
                    <th>Status</th>
                    <th>Detail</th>
                </tr>
            </thead>

            <tbody>
                @forelse($orders as $order)
                    <tr>
                        <td class="order-code">
                            #{{ $order->id }}
                        </td>

                        <td>
                            {{ $order->table_number ? 'Meja '.$order->table_number : '-' }}
                        </td>

                        <td>
                            {{ $order->created_at->format('d/m/Y H:i') }}
                        </td>

                        <td>
                            {{ strtoupper($order->payment_method) }}
                        </td>

                        <td>
                            Rp{{ number_format($order->total, 0, ',', '.') }}
                        </td>

                        <td>
                            @if($order->status === 'baru')
                                <span class="order-status status-baru">Baru</span>
                            @elseif($order->status === 'diproses')
                                <span class="order-status status-diproses">Diproses</span>
                            @elseif($order->status === 'selesai')
                                <span class="order-status status-selesai">Selesai</span>
                            @elseif($order->status === 'dibatalkan')
                                <span class="order-status status-dibatalkan">Dibatalkan</span>
                            @else
                                <span class="order-status">{{ ucfirst($order->status) }}</span>
                            @endif
                        </td>

                        <td>
                            <a href="{{ route('kasir.pesanan.show', $order->id) }}"
                               class="detail-button">
                                Lihat Detail
                            </a>
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="7">
                            <div class="orders-empty">
                                Belum ada pesanan yang tercatat.
                            </div>
                        </td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>

    @if(method_exists($orders, 'links'))
        <div class="orders-pagination">
            {{ $orders->links() }}
        </div>
    @endif
</div>

@endsection
