<?php

namespace App\Http\Controllers;

use App\Models\CustomerOrder;
use Illuminate\Http\Request;

class ReceiptController extends Controller
{
    public function show($orderId)
    {
        $order = CustomerOrder::with('materials')->findOrFail($orderId);

        return view('pages.admin-side.receipt', compact('order'));
    }
}
