<?php

namespace App\Http\Controllers;

use App\Models\Materials;
use App\Models\OrderMaterial;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Storage;
use Illuminate\Http\Request;

class MaterialController extends Controller
{
    public function Materials_List()
    {

        $materials = Materials::all();
        $countMaterials = Materials::count();
        return view("pages.admin-side.materials", compact("materials", "countMaterials"));
    }
    public function Point_of_sales()
    {

        $materials = Materials::all();
        $countMaterials = Materials::count();

        return view("pages.admin-side.material_pos", compact("materials", "countMaterials"));
    }

    public function Material_Store(Request $request)
    {
        $request->validate([
            'material_name' => 'required|string|max:255',
            'description' => 'nullable|string|max:255',
            'units' => 'required|string|max:50',
            'color' => 'required|string|max:50',
            'quantity' => 'required|numeric',
            'storage_room' => 'required|string|max:100',
            'price' => 'required|numeric',
            'image_path' => 'nullable|image|mimes:jpeg,png,jpg|max:2048',
        ]);

        $imagePath = $request->file('image_path') ? $request->file('image_path')->store('materials', 'public') : null;

        Materials::create([
            'material_name' => $request->material_name,
            'description' => $request->description,
            'units' => $request->units,
            'color' => $request->color,
            'quantity' => $request->quantity,
            'storage_room' => $request->storage_room,
            'price' => $request->price,
            'image_path' => $imagePath,
        ]);

        return redirect()->back()->with('success', 'Material Added Successfully!');
    }
    public function destroy($id)
    {
        $material = Materials::findOrFail($id);
        if ($material->image_path) {
            Storage::delete('public/' . $material->image_path);
        }

        $material->delete();

        return redirect()->back()->with('success', 'Material deleted successfully.');
    }
    public function update(Request $request, $id)
    {
        $material = Materials::findOrFail($id);

        $request->validate([
            'material_name' => 'required|string|max:255',
            'description'   => 'nullable|string',
            'units'         => 'required|string',
            'color'         => 'nullable|string|max:100',
            'quantity'      => 'required|integer|min:0',
            'storage_room'  => 'nullable|string|max:255',
            'price'         => 'required|numeric|min:0',
            'image_path'    => 'nullable|image|mimes:jpg,jpeg,png,gif|max:2048',
        ]);
        $material->material_name = $request->material_name;
        $material->description   = $request->description;
        $material->units         = $request->units;
        $material->color         = $request->color;
        $material->quantity      = $request->quantity;
        $material->storage_room  = $request->storage_room;
        $material->price         = $request->price;

        if ($request->hasFile('image_path')) {
            if ($material->image_path) {
                Storage::delete('public/' . $material->image_path);
            }
            $path = $request->file('image_path')->store('materials', 'public');
            $material->image_path = $path;
        }

        $material->save();

        return redirect()->back()->with('success', 'Material updated successfully.');
    }
    public function Transactions()
    {
        $transactions = OrderMaterial::with('material')
            ->orderBy('order_id', 'desc')
            ->orderBy('created_at', 'desc')
            ->get()
            ->groupBy('order_id');
        $stockData = Materials::select('material_name', 'quantity')->get();
        return view('pages.admin-side.pos_transaction', compact('transactions', 'stockData'));
    }
}
