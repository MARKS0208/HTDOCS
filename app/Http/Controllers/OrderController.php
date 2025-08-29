<?php

namespace App\Http\Controllers;

use App\Models\Orders;
use App\Models\Products;
use App\Models\Revenue;
use App\Models\Appointments;
use Illuminate\Support\Facades\Auth;
use App\Mail\OrderCreatedMail;
use Illuminate\Support\Facades\Mail;
use Illuminate\Http\Request;

class OrderController extends Controller
{

    public function Orders()
    {
        $currentUser = Auth::user();
        $userBranch = $currentUser->branch;

        $appointments = Appointments::where('branch', $userBranch)
            ->where('status', 'accepted')
            ->where('measurement_status', 'accepted')
            ->where('order_status', 'pending')
            ->get();

        $orders = Orders::whereHas('appointment', function ($query) use ($userBranch) {
            $query->where('branch', $userBranch)
                ->where('status', 'accepted')
                ->where('measurement_status', 'accepted');
        })->get();
        $totalRevenue = \App\Models\Revenue::sum('amount');
        $countInProgress = $orders->where('status', 'in_progress')->count();
        $countReadyToPickUp = $orders->where('status', 'ready_to_pick_up')->count();
        $countCompleted = $orders->where('status', 'completed')->count();

        return view("pages.admin-side.orders", compact(
            "appointments",
            "orders",
            "countInProgress",
            "countReadyToPickUp",
            "countCompleted",
            "totalRevenue"
        ));
    }

    public function edit($id)
    {
        $order = Orders::with('appointment.customer')->findOrFail($id);
        return view('partials.order-edit-form', compact('order'));
    }

    public function update(Request $request, $id)
    {
        $validated = $request->validate([
            'appointment_id' => 'required|exists:appointments,id',
            'amount' => 'required|numeric',
            'status' => 'required|in:in_progress,ready_to_pick_up,completed',
        ]);

        $order = Orders::findOrFail($id);
        $order->amount = $validated['amount'];
        $order->status = $validated['status'];
        $order->save();

        $appointment = Appointments::with('customer')->findOrFail($validated['appointment_id']);

        if (
            in_array($validated['status'], ['in_progress', 'ready_to_pick_up']) &&
            $appointment->customer &&
            $appointment->customer->email
        ) {
            Mail::to($appointment->customer->email)->send(new OrderCreatedMail($order));
        }

        if ($validated['status'] === 'completed') {
            $existingRevenue = Revenue::where('order_id', $order->id)->first();

            if (!$existingRevenue) {
                Revenue::create([
                    'order_id' => $order->id,
                    'appointment_id' => $appointment->id,
                    'user_id' => $order->user_id,
                    'branch' => $appointment->branch,
                    'amount' => $order->amount,
                    'recorded_on' => now()->toDateString(),
                ]);
            }
        }

        return redirect()->back()->with('success', 'Order updated successfully.');
    }



    public function store_order(Request $request)
    {
        $request->validate([
            'appointment_id' => 'required|exists:appointments,id',
            'user_id' => 'required|exists:users,id',
            'amount' => 'required|numeric',
            'status' => 'required|in:in_progress,ready_to_pick_up,completed',
        ]);

        $order = Orders::create([
            'appointment_id' => $request->appointment_id,
            'user_id' => $request->user_id,
            'amount' => $request->amount,
            'status' => $request->status,
        ]);

        $appointment = Appointments::with('customer')->findOrFail($request->appointment_id);
        $appointment->order_status = 'in_progress';
        $appointment->save();

        if (
            in_array($request->status, ['in_progress', 'ready_to_pick_up']) &&
            $appointment->customer &&
            $appointment->customer->email
        ) {
            Mail::to($appointment->customer->email)->send(new OrderCreatedMail($order));
        }

        return redirect()->back()->with('success', 'Order created!');
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'product_id'      => 'required|exists:products,id',
            'quantity'        => 'required|integer|min:1',
            'selected_size'   => 'nullable|in:S,M,L,XL',
            'pickup_date'     => 'nullable|date',
            'notes'           => 'nullable|string|max:1000',
            'payment_method'  => 'nullable|string|max:1000',
        ]);

        $product = Products::findOrFail($validated['product_id']);
        $price = $request->price ?? $product->price;
        $totalPrice = $validated['quantity'] * $price;

        if (!empty($validated['selected_size'])) {
            $sizeField = match ($validated['selected_size']) {
                'S'  => 'size_small',
                'M'  => 'size_medium',
                'L'  => 'size_large',
                'XL' => 'size_extra_large',
                default => null
            };

            if ($sizeField && $product->{$sizeField} >= $validated['quantity']) {
                $product->{$sizeField} -= $validated['quantity'];
                $product->save();
            } else {
                return redirect()->back()->with('error', 'Not enough stock for selected size.');
            }
        }

        Orders::create([
            'user_id'        => Auth::id(),
            'product_id'     => $product->id,
            'quantity'       => $validated['quantity'],
            'total_price'    => $totalPrice,
            'selected_size'       => $validated['selected_size'],
            'payment_method' => $validated['payment_method'] ?? 'pickup',
            'status'         => 'pending',
            'pickup_date'    => $validated['pickup_date'] ?? null,
            'notes'          => $validated['notes'] ?? null,
        ]);

        Revenue::create([
            'product_id' => $product->id,
            'amount'     => $totalPrice,
            'quantity'   => $validated['quantity'],
            'earned_at'  => now(), // add earned_at in income table
        ]);

        return redirect()->back()->with('success', 'Order placed successfully!');
    }
}
