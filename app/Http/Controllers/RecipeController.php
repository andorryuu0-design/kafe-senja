<?php

namespace App\Http\Controllers;

use App\Models\Menu;
use App\Models\Ingredient;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class RecipeController extends Controller
{
    public function index()
    {
        $menus = Menu::with(['category', 'recipeItems.ingredient'])
            ->orderBy('name')
            ->get();

        return view('manajer.recipes.index', compact('menus'));
    }

    public function create()
    {
        $menus = Menu::whereDoesntHave('recipeItems')
            ->orderBy('name')
            ->get();

        $ingredients = Ingredient::orderBy('name')->get();

        return view('manajer.recipes.create', compact('menus', 'ingredients'));
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'menu_id' => ['required', 'exists:menus,id'],
            'items' => ['required', 'array', 'min:1'],
            'items.*.ingredient_id' => [
                'required',
                'distinct',
                'exists:ingredients,id',
            ],
            'items.*.quantity' => ['required', 'numeric', 'gt:0'],
        ]);

        $menu = Menu::findOrFail($validated['menu_id']);

        if ($menu->recipeItems()->exists()) {
            return back()
                ->withInput()
                ->withErrors(['menu_id' => 'Menu ini sudah memiliki resep.']);
        }

        DB::transaction(function () use ($menu, $validated) {
            $menu->recipeItems()->createMany($validated['items']);
        });

        return redirect()
            ->route('manajer.resep.index')
            ->with('success', 'Resep berhasil ditambahkan.');
    }

    public function edit(Menu $menu)
    {
        $menu->load('recipeItems.ingredient');

        $ingredients = Ingredient::orderBy('name')->get();

        return view('manajer.recipes.edit', compact('menu', 'ingredients'));
    }

    public function update(Request $request, Menu $menu)
    {
        $validated = $request->validate([
            'items' => ['required', 'array', 'min:1'],
            'items.*.ingredient_id' => [
                'required',
                'distinct',
                'exists:ingredients,id',
            ],
            'items.*.quantity' => ['required', 'numeric', 'gt:0'],
        ]);

        DB::transaction(function () use ($menu, $validated) {
            $menu->recipeItems()->delete();

            $menu->recipeItems()->createMany($validated['items']);
        });

        return redirect()
            ->route('manajer.resep.index')
            ->with('success', 'Resep berhasil diperbarui.');
    }
}
