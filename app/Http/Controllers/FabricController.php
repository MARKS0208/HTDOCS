<?php

namespace App\Http\Controllers;

use App\Models\Fabric;
use Illuminate\Http\Request;

class FabricController extends Controller
{
    public function Add_Fabrics()
    {
        $fabrics = Fabric::all();
        $countFabrics = Fabric::count();
        return view("pages.admin-side.create.add_fabric", compact("fabrics","countFabrics"));
    }
    public function store(Request $request)
    {
        $request->validate([
            'fabric_name' => 'required|string|max:255',
            'texture' => 'required|string|max:255',
            'image_path' => 'required|image|mimes:jpeg,png,jpg|max:2048',
        ]);

        $imagePath = $request->file('image_path')->store('fabrics', 'public');

        Fabric::create([
            'fabric_name' => $request->fabric_name,
            'texture' => $request->texture,
            'image_path' => $imagePath,
        ]);

        return redirect()->back()->with('success', 'Fabric Added Successfully!');
    }
    public function Fabrics()
    {
        $fabrics = Fabric::all();
        return view("layouts.navigation-customer", compact("fabrics"));
    }
}
