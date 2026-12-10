
@extends('layouts.app')

@section('content')

<div class="report-page">

    {{-- HEADER --}}
    <div class="page-header">
        <div>
            <h1>Laporan Cafe Senja</h1>
            <p>Ringkasan penjualan, persediaan, dan keuntungan menu.</p>
        </div>
    </div>

    {{-- RINGKASAN --}}
    <div class="report-summary">

        <div class="report-card summary-card">
            <div class="summary-icon green">▤</div>
            <small>Pesanan Selesai</small>
            <h2>{{ $totalOrders }}</h2>
            <span>Dalam periode terpilih</span>
        </div>

        <div class="report-card summary-card">
            <div class="summary-icon green">Rp</div>
            <small>Total Penjualan</small>
            <h2>Rp {{ number_format($totalRevenue, 0, ',', '.') }}</h2>
            <span>Pesanan berstatus Selesai</span>
        </div>

        <div class="report-card summary-card">
            <div class="summary-icon orange">!</div>
            <small>Bahan Menipis</small>
            <h2 class="orange-text">{{ $lowStockIngredients->count() }}</h2>
            <span>Bahan perlu diperhatikan</span>
        </div>

    </div>

    {{-- FILTER TANGGAL --}}
    <div class="report-card section-card">
        <div class="section-heading">
            <h3>Filter Laporan Penjualan</h3>
            <p>Pilih periode untuk melihat data penjualan.</p>
        </div>

        <form method="GET"
              action="{{ route('manajer.laporan.index') }}"
              class="report-filter">

            <div class="filter-group">
                <label>Dari Tanggal</label>
                <input type="date" name="start_date"
                       value="{{ $startDate }}" required>
            </div>

            <div class="filter-group">
                <label>Sampai Tanggal</label>
                <input type="date" name="end_date"
                       value="{{ $endDate }}" required>
            </div>

            <button type="submit" class="report-btn primary-btn">
                Terapkan Filter
            </button>

            <a href="{{ route('manajer.laporan.index') }}"
               class="report-btn secondary-btn">
                Reset
            </a>
        </form>
    </div>

    {{-- PENJUALAN PER MENU --}}
    <div class="report-card section-card">
        <div class="section-heading">
            <h3>Laporan Penjualan per Menu</h3>
            <p>
                Periode
                {{ \Carbon\Carbon::parse($startDate)->format('d/m/Y') }}
                sampai
                {{ \Carbon\Carbon::parse($endDate)->format('d/m/Y') }}
            </p>
        </div>

        <div class="table-responsive">
            <table class="report-table">
                <thead>
                    <tr>
                        <th>No</th>
                        <th>Nama Menu</th>
                        <th>Jumlah Terjual</th>
                        <th>Total Penjualan</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($sales as $sale)
                        <tr>
                            <td>{{ $loop->iteration }}</td>
                            <td><strong>{{ $sale->menu_name }}</strong></td>
                            <td>{{ $sale->quantity }}</td>
                            <td class="money">
                                Rp {{ number_format($sale->total, 0, ',', '.') }}
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="4" class="empty-data">
                                <span>▤</span>
                                <strong>Belum ada penjualan</strong>
                                <small>Belum ada penjualan selesai pada periode ini.</small>
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>

    {{-- BAHAN MENIPIS --}}
    <div class="report-card section-card">
        <div class="section-heading">
            <h3>Daftar Bahan Menipis</h3>
            <p>Bahan dengan stok sama dengan atau di bawah batas minimum.</p>
        </div>

        <div class="table-responsive">
            <table class="report-table">
                <thead>
                    <tr>
                        <th>No</th>
                        <th>Nama Bahan</th>
                        <th>Stok Saat Ini</th>
                        <th>Batas Minimum</th>
                        <th>Status</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($lowStockIngredients as $ingredient)
                        <tr>
                            <td>{{ $loop->iteration }}</td>
                            <td><strong>{{ $ingredient->name }}</strong></td>
                            <td>
                                {{ number_format($ingredient->stock, 3, ',', '.') }}
                                {{ $ingredient->base_unit }}
                            </td>
                            <td>
                                {{ number_format($ingredient->min_stock, 3, ',', '.') }}
                                {{ $ingredient->base_unit }}
                            </td>
                            <td>
                                <span class="stock-warning">Stok Menipis</span>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="5" class="empty-data">
                                <span>✓</span>
                                <strong>Persediaan aman</strong>
                                <small>Semua bahan berada di atas batas minimum.</small>
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>

    {{-- HPP DAN MARGIN --}}
    <div class="report-card section-card">
        <div class="section-heading">
            <h3>Laporan HPP dan Margin Menu</h3>
            <p>Perhitungan berdasarkan resep dan harga bahan yang tersimpan.</p>
        </div>

        <div class="table-responsive">
            <table class="report-table">
                <thead>
                    <tr>
                        <th>No</th>
                        <th>Nama Menu</th>
                        <th>Harga Jual</th>
                        <th>HPP</th>
                        <th>Margin</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($margins as $item)
                        <tr>
                            <td>{{ $loop->iteration }}</td>
                            <td><strong>{{ $item->name }}</strong></td>
                            <td class="money">
                                Rp {{ number_format($item->price, 0, ',', '.') }}
                            </td>
                            <td>
                                @if($item->has_recipe)
                                    Rp {{ number_format($item->hpp, 2, ',', '.') }}
                                @else
                                    <span class="no-recipe">Belum ada resep</span>
                                @endif
                            </td>
                            <td>
                                @if($item->has_recipe)
                                    <strong class="{{ $item->margin >= 0 ? 'positive-margin' : 'negative-margin' }}">
                                        Rp {{ number_format($item->margin, 2, ',', '.') }}
                                    </strong>
                                @else
                                    -
                                @endif
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="5" class="empty-data">
                                Belum ada data menu.
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>

</div>

<style>
/* DASAR */
.report-page {
    color: #34483a;
    padding-bottom: 35px;
}

.report-page .page-header {
    margin-bottom: 25px;
}

.report-page .page-header h1 {
    color: #205c3b;
    font-size: 30px;
    font-weight: 750;
    margin: 0 0 7px;
}

.report-page .page-header p {
    color: #829087;
    font-size: 14px;
    margin: 0;
}

/* KARTU */
.report-page .report-card {
    background: #fff;
    border: 1px solid #e4ede6;
    border-radius: 15px;
    padding: 22px;
    box-shadow: 0 4px 15px rgba(31, 75, 49, .045);
}

.report-page .section-card {
    margin-bottom: 22px;
}

/* RINGKASAN */
.report-page .report-summary {
    display: grid;
    grid-template-columns: repeat(3, minmax(0, 1fr));
    gap: 18px;
    margin-bottom: 22px;
}

.report-page .summary-card {
    position: relative;
    overflow: hidden;
    min-height: 145px;
}

.report-page .summary-card::after {
    content: "";
    position: absolute;
    width: 110px;
    height: 110px;
    background: #f0f7f1;
    border-radius: 50%;
    right: -35px;
    bottom: -45px;
}

.report-page .summary-card small,
.report-page .summary-card h2,
.report-page .summary-card span {
    display: block;
    position: relative;
    z-index: 1;
}

.report-page .summary-card small {
    color: #819087;
    font-size: 13px;
    font-weight: 600;
}

.report-page .summary-card h2 {
    color: #287c47;
    font-size: 27px;
    margin: 12px 0 6px;
    font-weight: 750;
}

.report-page .summary-card span {
    color: #99a39c;
    font-size: 12px;
}

.report-page .summary-icon {
    width: 36px;
    height: 36px;
    border-radius: 10px;
    display: flex;
    align-items: center;
    justify-content: center;
    font-weight: 750;
    margin-bottom: 14px;
}

.report-page .summary-icon.green {
    background: #e9f5ec;
    color: #287c47;
}

.report-page .summary-icon.orange {
    background: #fff2df;
    color: #d97706;
}

.report-page .orange-text {
    color: #d97706 !important;
}

/* JUDUL BAGIAN */
.report-page .section-heading {
    margin-bottom: 18px;
}

.report-page .section-heading h3 {
    color: #285c3d;
    font-size: 18px;
    font-weight: 700;
    margin: 0 0 7px;
}

.report-page .section-heading p {
    color: #89958d;
    font-size: 13px;
    margin: 0;
}

/* FILTER */
.report-page .report-filter {
    display: flex;
    align-items: end;
    gap: 13px;
    flex-wrap: wrap;
}

.report-page .filter-group {
    flex: 1;
    min-width: 180px;
}

.report-page .filter-group label {
    display: block;
    color: #52665a;
    font-size: 13px;
    font-weight: 650;
    margin-bottom: 8px;
}

.report-page .filter-group input {
    width: 100%;
    height: 43px;
    box-sizing: border-box;
    padding: 9px 12px;
    border: 1px solid #dce8df;
    border-radius: 9px;
    background: #fbfdfb;
    color: #34483a;
    font-family: inherit;
    outline: none;
}

.report-page .filter-group input:focus {
    border-color: #398653;
    box-shadow: 0 0 0 3px rgba(57, 134, 83, .12);
}

/* TOMBOL */
.report-page .report-btn {
    min-height: 43px;
    padding: 10px 17px;
    border-radius: 9px;
    font-size: 13px;
    font-weight: 650;
    text-decoration: none;
    display: inline-flex;
    align-items: center;
    justify-content: center;
    cursor: pointer;
    transition: .2s;
    box-sizing: border-box;
}

.report-page .primary-btn {
    background: #287c47;
    color: white;
    border: 1px solid #287c47;
}

.report-page .primary-btn:hover {
    background: #1e6238;
}

.report-page .secondary-btn {
    background: #edf5ef;
    color: #347348;
    border: 1px solid #dceade;
}

.report-page .secondary-btn:hover {
    background: #dceee0;
}

/* TABEL */
.report-page .table-responsive {
    width: 100%;
    overflow-x: auto;
}

.report-page .report-table {
    width: 100%;
    min-width: 550px;
    border-collapse: separate;
    border-spacing: 0;
    font-size: 13px;
}

.report-page .report-table thead th {
    background: #edf6ef;
    color: #326544;
    font-weight: 700;
    padding: 14px 15px;
    text-align: left;
    border-top: 1px solid #e1ede3;
    border-bottom: 1px solid #dce9df;
    white-space: nowrap;
}

.report-page .report-table thead th:first-child {
    border-radius: 9px 0 0 0;
}

.report-page .report-table thead th:last-child {
    border-radius: 0 9px 0 0;
}

.report-page .report-table tbody td {
    padding: 14px 15px;
    color: #52645a;
    border-bottom: 1px solid #edf1ed;
    vertical-align: middle;
}

.report-page .report-table tbody tr:hover {
    background: #f7fbf7;
}

.report-page .report-table tbody td strong {
    color: #304d39;
    font-weight: 650;
}

.report-page .money {
    color: #287c47 !important;
    font-weight: 650;
}

/* STATUS */
.report-page .stock-warning {
    display: inline-block;
    padding: 6px 11px;
    border-radius: 20px;
    font-size: 11px;
    font-weight: 700;
    background: #fff0ed;
    color: #d34c3c;
    border: 1px solid #f9d9d3;
}

.report-page .positive-margin {
    color: #287c47;
}

.report-page .negative-margin {
    color: #dc2626;
}

.report-page .no-recipe {
    color: #9ca3af;
    font-size: 12px;
}

/* DATA KOSONG */
.report-page .empty-data {
    text-align: center;
    padding: 35px 15px !important;
    color: #8b978e !important;
}

.report-page .empty-data span,
.report-page .empty-data strong,
.report-page .empty-data small {
    display: block;
}

.report-page .empty-data span {
    color: #8eb99a;
    font-size: 25px;
    margin-bottom: 8px;
}

.report-page .empty-data strong {
    color: #52665a;
    margin-bottom: 5px;
}

.report-page .empty-data small {
    color: #9aa49d;
}

/* RESPONSIVE */
@media (max-width: 900px) {
    .report-page .report-summary {
        grid-template-columns: repeat(2, minmax(0, 1fr));
    }
}

@media (max-width: 600px) {
    .report-page .report-summary {
        grid-template-columns: 1fr;
    }

    .report-page .page-header h1 {
        font-size: 24px;
    }

    .report-page .report-card {
        padding: 17px;
    }

    .report-page .report-filter {
        flex-direction: column;
        align-items: stretch;
    }

    .report-page .filter-group {
        width: 100%;
    }

    .report-page .report-btn {
        width: 100%;
    }
}
</style>

@endsection
