<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Quotation;
use Illuminate\View\View;

class OrderViewController extends Controller
{
    public function __invoke(Quotation $quotation): View
    {
        $quotation->load(['items.product']);

        return view('admin.orders.show', [
            'quotation' => $quotation,
        ]);
    }
}
