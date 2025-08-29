<?php

namespace App\Http\Controllers;

use App\Models\Fabric;
use App\Models\Appointments;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Mail;
use App\Mail\notification;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Auth;

class AppointmentsController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function Appointments()
    {
        $currentUser = Auth::user();
        $userBranch = $currentUser->branch;
        $appointments = Appointments::where('branch', $userBranch)->get();

        $countFitting = Appointments::where('branch', $userBranch)
            ->where('status', 'pending')
            ->where('types_of_service', 'Fitting Appointment')
            ->count();

        $countGown = Appointments::where('branch', $userBranch)
            ->where('status', 'pending')
            ->where('types_of_service', 'Custom Gown Creation')
            ->count();

        $countSuit = Appointments::where('branch', $userBranch)
            ->where('status', 'pending')
            ->where('types_of_service', 'Custom Suit Creation')
            ->count();

        $countDesign = Appointments::where('branch', $userBranch)
            ->where('status', 'pending')
            ->where('types_of_service', 'Design Consultation')
            ->count();

        return view("pages.admin-side.appointments", compact("appointments", "countFitting", "countGown", "countSuit", "countDesign"));
    }

    public function Custom_Gown_Creation()
    {
        return view("pages.admin-side.custom-creation-gown");
    }

    public function updateStatus(Request $request, $id)
    {
        $appointment = Appointments::with('customer')->find($id);

        if (!$appointment) {
            return response()->json(['error' => 'Appointment not found'], 404);
        }

        $validated = $request->validate([
            'status' => 'required|in:pending,accepted,rejected,rescheduled'
        ]);

        $appointment->status = $validated['status'];
        $appointment->save();

        if (in_array($validated['status'], ['accepted', 'rejected', 'rescheduled']) && $appointment->customer) {
            Mail::to($appointment->customer->email)->send(new Notification($appointment));
        }

        return response()->json(['success' => true]);
    }

    public function getAppointmentsChartData()
    {
        $userBranch = Auth::user()->branch;

        $data = Appointments::select(
            DB::raw('MONTH(datetime) as month'),
            'types_of_service',
            DB::raw('count(*) as total')
        )
            ->where('branch', $userBranch)
            ->groupBy('month', 'types_of_service')
            ->get();

        $grouped = [];
        foreach ($data as $item) {
            $service = $item->types_of_service;
            $month = (int) $item->month;
            $grouped[$service][$month] = $item->total;
        }

        $datasets = [];
        $colors = [
            'Custom Suit Creation' => '#0ea5e9',
            'Custom Gown Creation' => '#ec4899',
            'Design Consultation' => '#f59e0b',
            'Fitting Appointment' => '#8b5cf6',
        ];

        foreach ($grouped as $service => $months) {
            $monthlyData = [];
            for ($i = 1; $i <= 12; $i++) {
                $monthlyData[] = $months[$i] ?? 0;
            }

            $datasets[] = [
                'label' => $service,
                'data' => $monthlyData,
                'backgroundColor' => $colors[$service] ?? '#34d399',
                'borderRadius' => 6,
                'barThickness' => 24,
            ];
        }

        return response()->json([
            'labels' => ["Jan", "Feb", "Mar", "Apr", "May", "Jun", "Jul", "Aug", "Sep", "Oct", "Nov", "Dec"],
            'datasets' => $datasets,
        ]);
    }
    public function Appointments_History()
    {
        $appointments = Appointments::all();
        return view('pages.admin-side.appointment_history', compact("appointments"));
    }




    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        //
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        // dd($request->all());
        $request->validate([
            'product_id' => 'required|exists:products,id',
            'customer_id' => 'required|exists:users,id',
            'types_of_service' => 'required|string|max:255',
            'branch' => 'required|string|max:255',
            'datetime' => 'required|date|after:now',
            'notes' => 'nullable|string',
        ]);

        Appointments::create([
            'product_id' => $request->product_id,
            'customer_id' => $request->customer_id,
            'types_of_service' => $request->types_of_service,
            'branch' => $request->branch,
            'datetime' => $request->datetime,
            'notes' => $request->notes,
            'status' => 'pending',
        ]);

        return redirect()->back()->with('success', 'Appointment created successfully!');
    }


    /**
     * Display the specified resource.
     */
    public function show(Appointments $appointments)
    {
        //
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(Appointments $appointments)
    {
        //
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, Appointments $appointments)
    {
        //
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Appointments $appointments)
    {
        //
    }
}
