@extends('layouts.app')

@section('content')
<div class="container">

    <div style="display:flex; justify-content:space-between; align-items:center; margin-bottom:25px;">
        <div>
            <h2>Stok Masuk</h2>
            <p style="color:#89998e;">Riwayat penambahan stok bahan baku.</p>
        </div>

        <a href="{{ route('manajer.stock-in.create') }}"
           style="background:#27834a; color:white; padding:12px 18px; border-radius:8px; text-decoration:none;">
            + Tambah Stok
        </a>
    </div>

    @if(session('success'))
        <div style="background:#e3f3e7; color:#246b3d; padding:13px; border-radius:8px; margin-bottom:15px;">
            {{ session('success') }}
        </div>
    @endif

    <div style="background:white; padding:20px; border-radius:12px; border:1px solid #e5eee7; overflow-x:auto;">

        <table style="width:100%; border-collapse:collapse;">
            <thead>
                <tr style="text-align:left; color:#89998e;">
                    <th style="padding:12px;">Tanggal</th>
                    <th style="padding:12px;">Bahan Baku</th>
                    <th style="padding:12px;">Jumlah Masuk</th>
                    <th style="padding:12px;">Dicatat Oleh</th>
                    <th style="padding:12px;">Keterangan</th>
                </tr>
            </thead>

            <tbody>
                @forelse($movements as $movement)
                    <tr>
                        <td style="padding:12px; border-top:1px solid #edf1ee;">
                            {{ \Carbon\Carbon::parse($movement->occurred_at)->format('d-m-Y') }}
                        </td>

                        <td style="padding:12px; border-top:1px solid #edf1ee;">
                            {{ $movement->ingredient->name ?? '-' }}
                        </td>

                        <td style="padding:12px; border-top:1px solid #edf1ee;">
                            {{ $movement->quantity }}
                            {{ $movement->ingredient->base_unit ?? '' }}
                        </td>

                        <td style="padding:12px; border-top:1px solid #edf1ee;">
                            {{ $movement->creator->name ?? '-' }}
                        </td>

                        <td style="padding:12px; border-top:1px solid #edf1ee;">
                            {{ $movement->note ?? '-' }}
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="5" style="padding:25px; text-align:center; color:#89998e;">
                            Belum ada riwayat stok masuk.
                        </td>
                    </tr>
                @endforelse
            </tbody>
        </table>

    </div>
</div>
@endsection
