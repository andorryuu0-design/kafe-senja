<?php

namespace App\Http\Controllers;

use App\Models\Order;
use App\Models\OrderItem;
use App\Models\Menu;
use App\Models\Ingredient;
use App\Models\StockMovement;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\ValidationException;

class CashierOrderController extends Controller
{
    public function index()
    {
        $orders = Order::with('items')
            ->latest()
            ->paginate(15);

        return view('kasir.pesanan.index', compact('orders'));
    }

    public function create()
    {
        $menus = Menu::with(['category', 'recipeItems.ingredient'])
            ->where('is_active', true)
            ->orderBy('name')
            ->get();

        $menus->each(function ($menu) {
            $menu->can_order = $menu->recipeItems->isNotEmpty()
                && $menu->recipeItems->every(function ($item) {
                    return $item->ingredient
                        && $item->ingredient->stock >= $item->quantity;
                });
        });

        return view('kasir.pesanan.create', compact('menus'));
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'table_number' => ['required', 'integer', 'between:1,10'],
            'payment_method' => ['required', 'in:cash,qris'],
            'items' => ['required', 'array'],
            'items.*' => ['nullable', 'integer', 'min:0', 'max:99'],
        ]);

        $selectedItems = collect($validated['items'])
            ->filter(fn ($quantity) => (int) $quantity > 0);

        if ($selectedItems->isEmpty()) {
            throw ValidationException::withMessages([
                'items' => 'Pilih minimal satu menu.',
            ]);
        }

        DB::transaction(function () use ($validated, $selectedItems) {

            $menus = Menu::with('recipeItems.ingredient')
                ->whereIn('id', $selectedItems->keys())
                ->lockForUpdate()
                ->get()
                ->keyBy('id');

            if ($menus->count() !== $selectedItems->count()) {
                throw ValidationException::withMessages([
                    'items' => 'Ada menu yang tidak ditemukan.',
                ]);
            }

            $requirements = [];

            foreach ($selectedItems as $menuId => $quantity) {
                $menu = $menus->get($menuId);

                if (!$menu->is_active) {
                    throw ValidationException::withMessages([
                        'items' => "Menu {$menu->name} sudah tidak aktif.",
                    ]);
                }

                if ($menu->recipeItems->isEmpty()) {
                    throw ValidationException::withMessages([
                        'items' => "Menu {$menu->name} belum memiliki resep.",
                    ]);
                }

                foreach ($menu->recipeItems as $recipe) {
                    $ingredientId = $recipe->ingredient_id;

                    $requirements[$ingredientId] =
                        ($requirements[$ingredientId] ?? 0)
                        + ((float) $recipe->quantity * (int) $quantity);
                }
            }

            $ingredients = Ingredient::whereIn(
                'id',
                array_keys($requirements)
            )
                ->orderBy('id')
                ->lockForUpdate()
                ->get()
                ->keyBy('id');

            foreach ($requirements as $ingredientId => $required) {
                $ingredient = $ingredients->get($ingredientId);

                if (!$ingredient || (float) $ingredient->stock < $required) {
                    $name = $ingredient?->name ?? 'Bahan tidak ditemukan';

                    throw ValidationException::withMessages([
                        'items' => "Stok {$name} tidak mencukupi.",
                    ]);
                }
            }

            $subtotal = 0;

            foreach ($selectedItems as $menuId => $quantity) {
                $menu = $menus->get($menuId);
                $subtotal += (float) $menu->price * (int) $quantity;
            }

            $service = round($subtotal * 0.05, 2);
            $tax = round(($subtotal + $service) * 0.10, 2);
            $total = $subtotal + $service + $tax;

            $order = Order::create([
                'customer_id' => null,
                'cashier_id' => auth()->id(),
                'table_number' => $validated['table_number'],
                'payment_method' => $validated['payment_method'],
                'status' => 'baru',
                'subtotal' => $subtotal,
                'service_charge' => $service,
                'tax' => $tax,
                'total' => $total,
            ]);

            foreach ($selectedItems as $menuId => $quantity) {
                $menu = $menus->get($menuId);

                OrderItem::create([
                    'order_id' => $order->id,
                    'menu_id' => $menu->id,
                    'menu_name' => $menu->name,
                    'quantity' => $quantity,
                    'unit_price' => $menu->price,
                    'subtotal' => $menu->price * $quantity,
                ]);
            }

            foreach ($requirements as $ingredientId => $required) {
                $ingredient = $ingredients->get($ingredientId);

                $ingredient->decrement('stock', $required);

                StockMovement::create([
                    'ingredient_id' => $ingredientId,
                    'order_id' => $order->id,
                    'created_by' => auth()->id(),
                    'type' => 'keluar',
                    'quantity' => $required,
                    'occurred_at' => now()->toDateString(),
                    'note' => "Pemakaian bahan untuk pesanan #{$order->id}",
                ]);
            }
        });

        return redirect()
            ->route('kasir.pesanan.index')
            ->with('success', 'Pesanan berhasil dibuat dan stok bahan telah diperbarui.');
    }

    public function show(Order $order)
    {
        $order->load('items');

        return view('kasir.pesanan.show', compact('order'));
    }

    public function updateStatus(Request $request, Order $order)
    {
        $validated = $request->validate([
            'status' => ['required', 'in:diproses,selesai'],
        ]);

        DB::transaction(function () use ($order, $validated) {
            $lockedOrder = Order::whereKey($order->id)
                ->lockForUpdate()
                ->firstOrFail();

            $nextStatus = $validated['status'];

            $allowed = (
                $lockedOrder->status === 'baru'
                && $nextStatus === 'diproses'
            ) || (
                $lockedOrder->status === 'diproses'
                && $nextStatus === 'selesai'
            );

            if (!$allowed) {
                throw ValidationException::withMessages([
                    'status' => 'Perubahan status pesanan tidak diperbolehkan.',
                ]);
            }

            $lockedOrder->update([
                'status' => $nextStatus,
            ]);
        });

        return redirect()
            ->route('kasir.pesanan.show', $order->id)
            ->with('success', 'Status pesanan berhasil diperbarui.');
    }

    public function cancel(Order $order)
    {
        DB::transaction(function () use ($order) {
            $lockedOrder = Order::whereKey($order->id)
                ->lockForUpdate()
                ->firstOrFail();

            if ($lockedOrder->status !== 'baru') {
                throw ValidationException::withMessages([
                    'order' => 'Hanya pesanan berstatus Baru yang dapat dibatalkan.',
                ]);
            }

            $movements = StockMovement::where('order_id', $lockedOrder->id)
                ->where('type', 'keluar')
                ->get();

            foreach ($movements as $movement) {
                $ingredient = Ingredient::whereKey($movement->ingredient_id)
                    ->lockForUpdate()
                    ->first();

                if (!$ingredient) {
                    throw ValidationException::withMessages([
                        'order' => 'Bahan pesanan tidak ditemukan.',
                    ]);
                }

                $ingredient->increment('stock', $movement->quantity);

                StockMovement::create([
                    'ingredient_id' => $ingredient->id,
                    'order_id' => $lockedOrder->id,
                    'created_by' => auth()->id(),
                    'type' => 'masuk',
                    'quantity' => $movement->quantity,
                    'occurred_at' => now()->toDateString(),
                    'note' => "Pengembalian stok pembatalan pesanan #{$lockedOrder->id}",
                ]);
            }

            $lockedOrder->update([
                'status' => 'dibatalkan',
                'cancelled_at' => now(),
            ]);
        });

        return redirect()
            ->route('kasir.pesanan.index')
            ->with('success', 'Pesanan berhasil dibatalkan dan stok telah dikembalikan.');
    }
}
