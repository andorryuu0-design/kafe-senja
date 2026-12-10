<?php

namespace App\Http\Controllers;

use App\Models\Menu;

class CashierMenuController extends Controller
{
    public function index()
    {
        $menus = Menu::with([
            'category',
            'recipeItems.ingredient'
        ])
        ->orderBy('name')
        ->get();

        $menus->each(function ($menu) {
            $hasRecipe = $menu->recipeItems->isNotEmpty();

            $stockAvailable = $hasRecipe &&
                $menu->recipeItems->every(function ($item) {
                    return $item->ingredient &&
                        $item->ingredient->stock >= $item->quantity;
                });

            $menu->has_recipe = $hasRecipe;
            $menu->stock_available = $stockAvailable;

            $menu->can_order = $menu->is_active &&
                $hasRecipe &&
                $stockAvailable;
        });

        return view('kasir.menu.index', compact('menus'));
    }
}
