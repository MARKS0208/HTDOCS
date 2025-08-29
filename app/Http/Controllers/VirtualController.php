<?php

namespace App\Http\Controllers;

use App\Models\Products;
use Illuminate\Http\Request;

class VirtualController extends Controller
{
    public function Virtual_Room()
    {
        $products = Products::all();
        return view("pages.admin-side.virtual-room", compact("products"));
    }
    public function Virtual_Room_Customer($id)
    {

        $product = Products::with(['fabric', 'category'])->findOrFail($id);
        $products = collect([$product]);

        $relatedProducts = Products::where('garment_category_id', $product->garment_category_id)
            ->where('id', '!=', $id)
            ->limit(4)
            ->get();

        return view("pages.user-side.virtual-room", compact('product', 'products', 'relatedProducts'));
    }
    public function Virtual_Product_Administrator($id)
    {
        $product = Products::with(['fabric', 'category'])->findOrFail($id);
        $products = collect([$product]);
        $relatedProducts = Products::where('garment_category_id', $product->garment_category_id)
            ->where('id', '!=', $id)
            ->limit(4)
            ->get();

        return view("pages.admin-side.view_product_virtual", compact('product', 'products', 'relatedProducts'));
    }
}
