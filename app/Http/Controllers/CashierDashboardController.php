<?php

namespace App\Http\Controllers;

use App\Models\Order;

class CashierDashboardController extends Controller
{
    public function index()
    {
        $totalBaru = Order::where('status', 'baru')->count();

        $totalDiproses = Order::where('status', 'diproses')->count();

        $totalSelesai = Order::where('status', 'selesai')->count();

        $totalPesanan = Order::count();

        $pesananTerbaru = Order::latest()
            ->take(5)
            ->get();

        return view('kasir.dashboard', compact(
            'totalBaru',
            'totalDiproses',
            'totalSelesai',
            'totalPesanan',
            'pesananTerbaru'
        ));
    }
}
