<?php

use App\Http\Controllers\ProfileController;
use App\Http\Controllers\OrderController;
use App\Http\Controllers\AppointmentsController;
use App\Http\Controllers\CategoryController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\FabricController;
use App\Http\Controllers\ProductsController;
use App\Http\Controllers\MeasurementsController;
use App\Http\Controllers\UserController;
use App\Http\Controllers\ReceiptController;
use App\Http\Controllers\OrderMaterialController;
use App\Http\Controllers\VirtualController;
use App\Http\Controllers\MaterialController;
use App\Http\Middleware\Administrator;
use App\Http\Middleware\Customer;
use Illuminate\Support\Facades\Auth;
use App\Models\Appointments;
use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return view('welcome');
});

// Route::get('/dashboard', function () {
//     return view('dashboard');
// })->middleware(['auth', 'verified'])->name('dashboard');

Route::middleware('auth')->group(function () {

    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');

    Route::middleware([Administrator::class])->group(function () {

        //ADMIN AND DESIGNER CONTROLLER PAGE
        Route::get('/dashboard', [DashboardController::class, 'Dashboard_Admin'])->name('dashboard');
        Route::get('/dashboard-designer', [DashboardController::class, 'Dashboard_Designer'])->name('dashboard.designer');
        Route::get('/order-management', [OrderController::class, 'Orders'])->name('order.management');
        Route::get('/appointments', [AppointmentsController::class, 'Appointments'])->name('appointments.appointments');
        Route::get('/custom-gown-creation', [AppointmentsController::class, 'Custom_Gown_Creation'])->name('appointments.custom-gown-creation');
        Route::get('/users-management', [UserController::class, 'Users'])->name('users.management');
        Route::get('/products-management', [ProductsController::class, 'Products'])->name('product.management');
        Route::get('/customer-measurements', [MeasurementsController::class, 'Measurements'])->name('customer.measurement');
        Route::get('/virtual/products/{id}', [ProductsController::class, 'View_Product_Administrator'])->name('product.administrator');
        Route::get('/appointments/chart-data', [AppointmentsController::class, 'getAppointmentsChartData']);
        Route::get('/virtual-/products/{id}', [VirtualController::class, 'Virtual_Product_Administrator'])
            ->name('virtual.product.administrator');
        Route::get('/appointments/events', function () {
            $currentUser = Auth::user();
            $userBranch = $currentUser->branch;

            $appointments = Appointments::with('product', 'customer')
                ->where('branch', $userBranch)
                ->where('status', 'pending')
                ->get()
                ->map(function ($appt) {
                    $typeColor = match ($appt->types_of_service) {
                        'Custom Suit Creation' => '#0ea5e9', // blue-500
                        'Custom Gown Creation' => '#ec4899', // pink-500
                        'Design Consultation' => '#f59e0b',  // amber-500
                        'Fitting Appointment' => '#8b5cf6',  // purple-500
                        default => '#34d399',               // green-400
                    };

                    return [
                        'id' => $appt->id,
                        'title' => $appt->customer->name,
                        'start' => $appt->rescheduled_datetime ?? $appt->datetime,
                        'backgroundColor' => $typeColor,
                        'borderColor' => $typeColor,
                        'textColor' => '#ffffff',
                        'extendedProps' => [
                            'product_name' => $appt->product->product_name,
                            'customer_name' => $appt->customer->name,
                            'branch' => $appt->branch,
                            'status' => $appt->status,
                            'notes' => $appt->notes,
                            'original' => $appt->datetime,
                            'rescheduled' => $appt->rescheduled_datetime,
                            'types_of_service' => $appt->types_of_service,
                        ],
                    ];
                });

            return response()->json($appointments);
        });

        //SHOW CONTROLLER PAGE
        Route::get('/fabrics-management', [FabricController::class, 'Add_Fabrics'])->name('product.fabrics');
        Route::get('/materials', [MaterialController::class, 'Materials_List'])->name('materials.materials');
        Route::get('/point-of-sales', [MaterialController::class, 'Point_of_sales'])->name('materials.pos');
        Route::get('/transaction', [MaterialController::class, 'Transactions'])->name('materials.transaction');
        Route::get('/receipt/{order}', [ReceiptController::class, 'show'])->name('receipt.show');
        Route::get('/product-category', [CategoryController::class, 'Add_Category'])->name('product.category');
        Route::get('/orders', [OrderController::class, 'Orders'])->name('orders.index');
        Route::get('/virtual-room', [VirtualController::class, 'Virtual_Room'])->name('virtual.room');
        Route::get('/appointment/history', [AppointmentsController::class, 'Appointments_History'])->name('appointments.history');
        Route::get('/measurements/{id}', [MeasurementsController::class, 'show'])->name('measurements.show');

        //POST CONTROLLER
        Route::post('/new-user', [UserController::class, 'store'])->name('new-user.store');
        Route::post('/new-product', [ProductsController::class, 'store'])->name('products.store');
        Route::post('/new-material', [MaterialController::class, 'Material_Store'])->name('materials.store');
        Route::post('/new-category', [CategoryController::class, 'store'])->name('categories.store');
        Route::post('/new-order', [OrderController::class, 'store_order'])->name('order.store');
        Route::post('/new-fabrics', [FabricController::class, 'store'])->name('fabrics.store');
        Route::post('/orders/{id}/update', [OrderController::class, 'update'])->name('orders.update');
        Route::post('/checkout', [OrderMaterialController::class, 'checkout']);
        Route::post('/measurements', [MeasurementsController::class, 'store'])->name('measurements.store');

        //PUT CONTROLLER
        Route::put('/users/{user}', [UserController::class, 'update'])->name('users.update');
        Route::put('/appointments/{id}/status', [AppointmentsController::class, 'updateStatus']);
        Route::put('/materials/{id}/update', [MaterialController::class, 'update'])->name('materials.update');
        Route::put('/categories/{id}', [CategoryController::class, 'update'])->name('categories.update');

        //DELETE CONTROLLER
        Route::delete('/measurement/{id}', [MeasurementsController::class, 'destroy'])->name('measurements.destroy');
        Route::delete('/users/{user}', [UserController::class, 'destroy']);
        Route::delete('/delete/{id}', [ProductsController::class, 'destroy'])->name('products.destroy');
        Route::delete('/categories/{id}', [CategoryController::class, 'destroy'])->name('categories.destroy');
        Route::delete('/materials/{id}/delete', [MaterialController::class, 'destroy'])->name('materials.destroy');
    });
    Route::middleware([Customer::class])->group(function () {

        Route::get('/dashboard-customer', [DashboardController::class, 'Dashboard_Customer'])->name('dashboard.customer');
        Route::get('/virtual-room/products/{id}', [VirtualController::class, 'Virtual_Room_Customer'])->name('virtual.customer');
        Route::get('/view-products/{id}', [ProductsController::class, 'View_Product_Customer'])->name('product.customer');

        // Route::get('/add/appointments', [AppointmentsController::class, 'View_Product_Customer'])->name('appointments.customer');
        Route::post('/appointments/now', [AppointmentsController::class, 'store'])->name('appointments.store');
        Route::post('/orders', [OrderController::class, 'store'])->name('orders.store');
    });
});

require __DIR__ . '/auth.php';
