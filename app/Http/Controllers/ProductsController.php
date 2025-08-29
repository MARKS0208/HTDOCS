<?php

namespace App\Http\Controllers;

use App\Models\Fabric;
use App\Models\Category;
use App\Models\Products;
use Illuminate\Http\Request;

class ProductsController extends Controller
{
    public function Products(Request $request)
    {

        $searchTerm   = $request->input('search');
        $categoryName = $request->input('category');
        $gender       = $request->input('gender');
        $clothingType = $request->input('clothing_type');
        $products = Products::with(['category', 'images', 'fabric'])
            ->when($searchTerm, function ($query, $searchTerm) {
                $query->where('product_name', 'like', '%' . $searchTerm . '%')
                    ->orWhereHas('category', function ($query) use ($searchTerm) {
                        $query->where('category_name', 'like', '%' . $searchTerm . '%');
                    });
            })
            ->when($categoryName && $categoryName !== 'All', function ($query) use ($categoryName) {
                $query->whereHas('category', function ($q) use ($categoryName) {
                    $q->where('category_name', $categoryName);
                });
            })
            ->when($gender && $gender !== 'All', function ($query) use ($gender) {
                $query->whereHas('category', function ($q) use ($gender) {
                    $q->where('gender', $gender);
                });
            })
            ->when($clothingType && $clothingType !== 'All', function ($query) use ($clothingType) {
                $query->where('clothing_part', $clothingType);
            })
            ->get();
        $categories = Category::all();
        $fabrics = Fabric::all();
        $countProducts = Products::count();
        $countCategories = Category::count();
        return view("pages.admin-side.products", compact("categories", "fabrics", "products", "countCategories", "countProducts"));
    }
    public function destroy($id)
    {
        $product = Products::findOrFail($id);
        $product->delete();

        return redirect()->back()->with('success', 'Product deleted successfully.');
    }
    public function filterByCategory(Request $request)
    {

        $categoryId = $request->input('category_id');

        if ($categoryId === 'all') {
            $products = Products::with('category', 'fabric', 'images')->get();
        } else {
            $products = Products::with('category', 'fabric', 'images')
                ->where('category_id', $categoryId)
                ->get();
        }

        return response()->json($products);
    }

    public function store(Request $request)
    {
        // dd($request->all());
        $request->validate([
            'product_name' => 'required|string|max:255',
            'clothing_part' => 'required|string|max:255',
            'description' => 'required|string|max:255',
            'garment_category_id' => 'required|exists:categories,id',
            'type_of_fabric_id' => 'required|exists:fabrics,id',
            'size_small' => 'required|numeric|min:0',
            'size_medium' => 'required|numeric|min:0',
            'size_large' => 'required|numeric|min:0',
            'size_extra_large' => 'required|numeric|min:0',
            'price' => 'required|numeric|min:0',
            'images.*' => 'image|mimes:jpg,jpeg,png|max:2048',
        ]);

        $product = Products::create([
            'product_name' => $request->product_name,
            'clothing_part' => $request->clothing_part,
            'garment_category_id' => $request->garment_category_id,
            'type_of_fabric_id' => $request->type_of_fabric_id,
            'size_small' => $request->size_small,
            'description' => $request->description,
            'size_medium' => $request->size_medium,
            'size_large' => $request->size_large,
            'size_extra_large' => $request->size_extra_large,
            'price' => $request->price,
        ]);

        if ($request->hasFile('images')) {
            foreach ($request->file('images') as $image) {
                $path = $image->store('products', 'public');
                $product->images()->create(['image_path' => $path]);
            }
        }

        return redirect()->back()->with('success', 'Producs Created Successfully!');
    }
    public function View_Product_Customer($id)
    {
        $product = Products::with(['fabric', 'category'])->findOrFail($id);

        $relatedProducts = Products::where('garment_category_id', $product->garment_category_id)
            ->where('id', '!=', $id)
            ->limit(4)
            ->get();

        return view("pages.user-side.view_product", compact('product', 'relatedProducts'));
    }
    public function View_Product_Administrator($id)
    {
        $product = Products::with(['fabric', 'category'])->findOrFail($id);

        $relatedProducts = Products::where('garment_category_id', $product->garment_category_id)
            ->where('id', '!=', $id)
            ->limit(4)
            ->get();

        return view("pages.admin-side.view_product", compact('product', 'relatedProducts'));
    }
}
