<?php

namespace App\Http\Controllers;

use App\Models\Products;
use App\Models\Fabric;
use App\Models\Appointments;
use App\Models\User;
use App\Models\Revenue;
use Illuminate\Support\Facades\Auth;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class DashboardController extends Controller
{
    public function Dashboard_Admin()
    {
        $totalRevenue = Revenue::sum('amount');
        $currentUser = Auth::user();
        $myBranch = $currentUser->branch;
        $Users = User::where('branch', $myBranch)
            ->whereIn('user_level', ['Administrator', 'Designer'])
            ->get();

        $totalUsers = $Users->where('user_level', 'Administrator')->count();
        $totalAppointments = Appointments::where('branch', $myBranch)->count();
        $ordersPerBranch = DB::table('orders')
            ->join('appointments', 'orders.appointment_id', '=', 'appointments.id')
            ->select('appointments.branch', DB::raw('count(orders.id) as total_orders'))
            ->groupBy('appointments.branch')
            ->get();

        return view("pages.admin-side.dashboard", compact(
            "totalRevenue",
            "totalUsers",
            "totalAppointments",
            "ordersPerBranch"
        ));
    }
    public function Dashboard_Designer()
    {
        return view("pages.designer-side.dashboard");
    }
    public function Dashboard_Customer(Request $request)
    {
        $searchTerm   = $request->input('search');
        $categoryName = $request->input('category');
        $rawGender    = $request->input('gender');
        $clothingType = $request->input('clothing_type');
        $gender = $rawGender ? ucfirst(strtolower($rawGender)) : null;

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
                    if ($gender === 'Adult') {
                        $q->whereIn('gender', ['Men', 'Women', 'Unisex']);
                    } else {
                        $q->whereRaw('LOWER(gender) = ?', [strtolower($gender)]);
                    }
                });
            })
            ->when($clothingType && $clothingType !== 'All', function ($query) use ($clothingType) {
                $query->where('clothing_part', $clothingType);
            })
            ->get();

        $countProduct = $products->count();
        $fabrics      = Fabric::all();
        return view("pages.user-side.dashboard", compact("products", "countProduct", "fabrics"));
    }
}
