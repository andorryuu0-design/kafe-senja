<?php

namespace App\Http\Controllers;

use App\Models\Order;
use App\Models\Menu;
use App\Models\Ingredient;

class ManagerDashboardController extends Controller
{
    public function index()
    {
        $completedOrders = Order::where('status', 'selesai');

        $totalRevenue = (clone $completedOrders)->sum('total');

        $totalOrders = (clone $completedOrders)->count();

        $activeMenus = Menu::where('is_active', true)->count();

        $lowStock = Ingredient::whereColumn(
            'stock',
            '<=',
            'min_stock'
        )->count();

        return view('manajer.dashboard', compact(
            'totalRevenue',
            'totalOrders',
            'activeMenus',
            'lowStock'
        ));
    }
}
