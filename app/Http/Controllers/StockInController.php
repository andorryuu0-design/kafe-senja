<?php

namespace App\Http\Controllers;

use App\Models\Ingredient;
use App\Models\StockMovement;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;

class StockInController extends Controller
{
    public function index()
    {
        $movements = StockMovement::with('ingredient', 'creator')
            ->where('type', 'masuk')
            ->latest('occurred_at')
            ->latest()
            ->get();

        return view('manajer.stock-in.index', compact('movements'));
    }

    public function create()
    {
        $ingredients = Ingredient::orderBy('name')->get();

        return view('manajer.stock-in.create', compact('ingredients'));
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'ingredient_id' => ['required', 'exists:ingredients,id'],
            'quantity' => ['required', 'numeric', 'gt:0'],
            'occurred_at' => ['required', 'date'],
            'note' => ['nullable', 'string', 'max:500'],
        ]);

        DB::transaction(function () use ($validated) {
            $ingredient = Ingredient::whereKey($validated['ingredient_id'])
                ->lockForUpdate()
                ->firstOrFail();

            $ingredient->increment('stock', $validated['quantity']);

            StockMovement::create([
                'ingredient_id' => $ingredient->id,
                'order_id' => null,
                'created_by' => Auth::id(),
                'type' => 'masuk',
                'quantity' => $validated['quantity'],
                'occurred_at' => $validated['occurred_at'],
                'note' => $validated['note'] ?? null,
            ]);
        });

        return redirect()
            ->route('manajer.stock-in.index')
            ->with('success', 'Stok berhasil ditambahkan.');
    }
}
