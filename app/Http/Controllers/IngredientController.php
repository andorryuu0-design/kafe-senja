<?php

namespace App\Http\Controllers;

use App\Models\Ingredient;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;

class IngredientController extends Controller
{
    public function index()
    {
        $ingredients = Ingredient::orderBy('name')->get();

        return view('manajer.ingredients.index', compact('ingredients'));
    }

    public function create()
    {
        return view('manajer.ingredients.create');
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'base_unit' => ['required', Rule::in(['g', 'ml', 'pcs'])],
            'min_stock' => ['required', 'numeric', 'min:0'],
        ]);

        Ingredient::create([
            'name' => trim($validated['name']),
            'base_unit' => $validated['base_unit'],
            'stock' => 0,
            'min_stock' => $validated['min_stock'],
            'price_per_base_unit' => 0,
        ]);

        return redirect()
            ->route('manajer.bahan-baku.index')
            ->with('success', 'Bahan baku berhasil ditambahkan. Stok awal masih 0 dan harga menunggu Supplier API.');
    }

    public function edit(Ingredient $bahan_baku)
    {
        return view('manajer.ingredients.edit', [
            'ingredient' => $bahan_baku,
        ]);
    }

    public function update(Request $request, Ingredient $bahan_baku)
    {
        $validated = $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'base_unit' => ['required', Rule::in(['g', 'ml', 'pcs'])],
            'min_stock' => ['required', 'numeric', 'min:0'],
        ]);

        $bahan_baku->update([
            'name' => trim($validated['name']),
            'base_unit' => $validated['base_unit'],
            'min_stock' => $validated['min_stock'],
        ]);

        return redirect()
            ->route('manajer.bahan-baku.index')
            ->with('success', 'Bahan baku berhasil diperbarui.');
    }
}
