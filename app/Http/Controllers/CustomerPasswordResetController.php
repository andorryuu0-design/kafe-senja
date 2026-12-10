<?php

namespace App\Http\Controllers;

use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;

class CustomerPasswordResetController extends Controller
{
    public function index(Request $request)
    {
        $customers = User::where('role', 'pelanggan')
            ->when($request->search, function ($query, $search) {
                $query->where(function ($q) use ($search) {
                    $q->where('name', 'like', "%{$search}%")
                      ->orWhere('phone', 'like', "%{$search}%");
                });
            })
            ->orderBy('name')
            ->paginate(15)
            ->withQueryString();

        return view('kasir.pelanggan.index', compact('customers'));
    }

    public function reset(User $customer)
    {
        abort_unless($customer->role === 'pelanggan', 404);

        $temporaryPassword = 'CafeSenja123';

        $customer->update([
            'password' => Hash::make($temporaryPassword),
            'must_change_password' => true,
        ]);

        return back()->with(
            'success',
            "Password sementara pelanggan {$customer->name} berhasil diatur menjadi: {$temporaryPassword}"
        );
    }
}
