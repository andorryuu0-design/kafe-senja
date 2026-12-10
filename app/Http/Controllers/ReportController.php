<?php

namespace App\Http\Controllers;

use App\Models\Order;
use App\Models\Ingredient;
use App\Models\Menu;
use Illuminate\Http\Request;
use Carbon\Carbon;

class ReportController extends Controller
{
    public function index(Request $request)
    {
        $validated = $request->validate([
            'start_date' => ['nullable', 'date'],
            'end_date' => ['nullable', 'date', 'after_or_equal:start_date'],
        ]);

        $startDate = $validated['start_date']
            ?? now()->startOfMonth()->toDateString();

        $endDate = $validated['end_date']
            ?? now()->toDateString();

        // Laporan penjualan: hanya pesanan selesai
        $orders = Order::with('items')
            ->where('status', 'selesai')
            ->whereBetween('created_at', [
                Carbon::parse($startDate)->startOfDay(),
                Carbon::parse($endDate)->endOfDay(),
            ])
            ->get();

        // Kelompokkan penjualan berdasarkan nama menu
        $sales = $orders
            ->flatMap(fn ($order) => $order->items)
            ->groupBy('menu_name')
            ->map(function ($items, $name) {
                return (object) [
                    'menu_name' => $name,
                    'quantity' => $items->sum('quantity'),
                    'total' => $items->sum('subtotal'),
                ];
            })
            ->sortByDesc('quantity')
            ->values();

        $totalOrders = $orders->count();
        $totalRevenue = $orders->sum('total');

        // Bahan menipis
        $lowStockIngredients = Ingredient::whereColumn(
            'stock',
            '<=',
            'min_stock'
        )->orderBy('name')->get();

        // HPP dan margin setiap menu
        $menus = Menu::with('recipeItems.ingredient')
            ->orderBy('name')
            ->get();

        $margins = $menus->map(function ($menu) {
            $hpp = $menu->recipeItems->sum(function ($item) {
                return (float) $item->quantity
                    * (float) $item->ingredient->price_per_base_unit;
            });

            return (object) [
                'name' => $menu->name,
                'price' => (float) $menu->price,
                'hpp' => $hpp,
                'margin' => (float) $menu->price - $hpp,
                'has_recipe' => $menu->recipeItems->isNotEmpty(),
            ];
        });

        return view('manajer.reports.index', compact(
            'sales',
            'totalOrders',
            'totalRevenue',
            'lowStockIngredients',
            'margins',
            'startDate',
            'endDate'
        ));
    }
}
