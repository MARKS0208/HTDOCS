<?php

namespace App\Http\Controllers;

use App\Models\CustomerOrder;
use App\models\OrderMaterial;
use Illuminate\Support\Facades\Auth;
use App\Models\Materials;
use Illuminate\Http\Request;

class OrderMaterialController extends Controller
{
    public function checkout(Request $request)
    {
        $currentUser = Auth::user();
        $myBranch = $currentUser->branch;
        $cart = json_decode($request->input('cart'), true);

        $totalAmount = 0;

        foreach ($cart as $item) {
            $totalAmount += $item['price'] * $item['qty'];
        }
        $order = CustomerOrder::create([
            'total_amount' => $totalAmount,
            'status' => 'Completed',
        ]);
        foreach ($cart as $item) {
            $total = $item['price'] * $item['qty'];

            OrderMaterial::create([
                'order_id'   => $order->id,
                'material_id' => $item['id'],
                'quantity'   => $item['qty'],
                'price'      => $item['price'],
                'total'      => $total,
            ]);


            $material = Materials::find($item['id']);
            if ($material) {
                if ($material->quantity >= $item['qty']) {
                    $material->quantity -= $item['qty'];
                    $material->save();
                } else {
                    return back()->with('error', 'Not enough stock for: ' . $material->material_name);
                }
            }
        }

        $order = CustomerOrder::with('materials.material')->findOrFail($order->id);
        $materials = Materials::all();
        return view("pages.admin-side.material_pos", [
            'materials' => $materials,
            'order'     => $order,
        ]);
    }

    public function receipt($id)
    {
        $order = CustomerOrder::with('materials.material')->findOrFail($id);
        $materials = Materials::all();

        return view('pages.admin-side.material_pos', [
            'materials' => $materials,
            'order'     => $order,
        ]);
    }
}
