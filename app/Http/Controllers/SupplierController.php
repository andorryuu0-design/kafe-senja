<?php

namespace App\Http\Controllers;

use App\Services\SupplierService;
use Illuminate\Http\RedirectResponse;

class SupplierController extends Controller
{
    public function updatePrices(SupplierService $supplierService): RedirectResponse
    {
        $result = $supplierService->updatePrices();

        return redirect()
            ->route('manajer.bahan-baku.index')
            ->with(
                $result['success'] ? 'success' : 'error',
                $result['message']
            );
    }
}
