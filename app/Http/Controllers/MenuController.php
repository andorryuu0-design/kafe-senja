<?php

namespace App\Http\Controllers;

use App\Models\Menu;
use App\Models\Category;
use Illuminate\Http\Request;

class MenuController extends Controller
{
    // Menampilkan daftar menu
    public function index()
    {
        $menus = Menu::with('category')
            ->orderBy('name')
            ->get();

        return view('manajer.menu.index', compact('menus'));
    }

    // Menampilkan form tambah menu
    public function create()
    {
        $categories = Category::orderBy('name')->get();

        return view('manajer.menu.create', compact('categories'));
    }

    // Menyimpan menu baru
    public function store(Request $request)
    {
        $validated = $request->validate([
            'category_id' => ['required', 'exists:categories,id'],
            'name' => ['required', 'string', 'max:255'],
            'description' => ['nullable', 'string'],
            'price' => ['required', 'numeric', 'min:0'],
        ]);

        $validated['is_active'] = true;

        Menu::create($validated);

        return redirect()
            ->route('manajer.menu.index')
            ->with('success', 'Menu berhasil ditambahkan.');
    }

    // Menampilkan form edit menu
    public function edit(Menu $menu)
    {
        $categories = Category::orderBy('name')->get();

        return view('manajer.menu.edit', compact('menu', 'categories'));
    }

    // Memperbarui menu
    public function update(Request $request, Menu $menu)
    {
        $validated = $request->validate([
            'category_id' => ['required', 'exists:categories,id'],
            'name' => ['required', 'string', 'max:255'],
            'description' => ['nullable', 'string'],
            'price' => ['required', 'numeric', 'min:0'],
        ]);

        $menu->update($validated);

        return redirect()
            ->route('manajer.menu.index')
            ->with('success', 'Menu berhasil diperbarui.');
    }

    // Mengaktifkan atau menonaktifkan menu
    public function toggleStatus(Menu $menu)
    {
        $menu->update([
            'is_active' => !$menu->is_active,
        ]);

        return back()->with(
            'success',
            'Status menu berhasil diperbarui.'
        );
    }
}

