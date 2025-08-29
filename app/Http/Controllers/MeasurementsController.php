<?php

namespace App\Http\Controllers;

use Illuminate\Support\Facades\Auth;
use App\Models\Appointments;
use App\Models\Measurements;
use App\Models\Orders;
use Illuminate\Http\Request;

class MeasurementsController extends Controller
{
    public function Measurements()
    {
        $currentUser = Auth::user();
        $userBranch = $currentUser->branch;
        $appointments = Appointments::where('branch', $userBranch)->get();

        $countFitting = Appointments::where('branch', $userBranch)
            ->where('status', 'accepted')
            ->where('types_of_service', 'Fitting Appointment')
            ->where('measurement_status', 'accepted')
            ->count();

        $countGown = Appointments::where('branch', $userBranch)
            ->where('status', 'accepted')
            ->where('types_of_service', 'Custom Gown Creation')
            ->where('measurement_status', 'accepted')
            ->count();

        $countSuit = Appointments::where('branch', $userBranch)
            ->where('status', 'accepted')
            ->where('types_of_service', 'Custom Suit Creation')
            ->where('measurement_status', 'accepted')
            ->count();

        $countDesign = Appointments::where('branch', $userBranch)
            ->where('status', 'accepted')
            ->where('types_of_service', 'Design Consultation')
            ->where('measurement_status', 'accepted')
            ->count();
        $appointments = Appointments::where('branch', $userBranch)
            ->where('status', 'accepted')
            ->where('measurement_status', 'pending')
            ->get();

        $measurements = Measurements::whereHas('appointment', function ($query) use ($userBranch) {
            $query->where('branch', $userBranch)
                ->where('status', 'accepted')
                ->where('measurement_status', 'accepted');
        })->get();


        return view("pages.admin-side.measurements", compact("appointments", "measurements", "appointments", "countFitting", "countGown", "countSuit", "countDesign"));
    }
    public function show($id)
    {
        $measurement = \App\Models\Measurements::with('appointment')->findOrFail($id);
        return response()->json($measurement);
    }
    public function destroy($id)
    {
        $measurement = Measurements::findOrFail($id);

        $appointmentId = $measurement->appointment_id;

        $measurement->delete();

        $appointment = Appointments::find($appointmentId);
        if ($appointment) {
            $appointment->measurement_status = 'pending';
            $appointment->order_status = 'pending';
            $appointment->save();
        }
        Orders::where('appointment_id', $appointmentId)->delete();

        return redirect()->back()->with('success', 'Measurement deleted successfully.');
    }



    public function store(Request $request)
    {
        $validated = $request->validate([
            'customer_name' => 'nullable|string|max:255',
            'appointment_id' => 'required|exists:appointments,id',
            'bust' => 'nullable|numeric',
            'waist' => 'nullable|numeric',
            'hips' => 'nullable|numeric',
            'shoulder_width' => 'nullable|numeric',
            'neck' => 'nullable|numeric',
            'sleeve_length' => 'nullable|numeric',
            'armhole' => 'nullable|numeric',
            'bicep' => 'nullable|numeric',
            'wrist' => 'nullable|numeric',
            'full_length' => 'nullable|numeric',
            'inseam' => 'nullable|numeric',
            'thigh' => 'nullable|numeric',
            'knee' => 'nullable|numeric',
            'calf' => 'nullable|numeric',
            'ankle' => 'nullable|numeric',
            'due_date' => 'nullable|date',
            'preferred_fabric' => 'nullable|string|max:255',
            'style_notes' => 'nullable|string|max:1000',
            'downpayment' => 'nullable|string|max:1000',
            'reference_photo' => 'nullable|image|mimes:jpeg,png,jpg|max:2048',
        ]);
        $user = Auth::user();
        $validated['user_id'] = $user->id;
        $validated['branch'] = $user->branch;
        if ($request->hasFile('reference_photo')) {
            $validated['reference_photo'] = $request->file('reference_photo')->store('references', 'public');
        }
        Measurements::create($validated);
        $appointment = Appointments::findOrFail($validated['appointment_id']);
        $appointment->measurement_status = 'accepted';
        $appointment->save();
        return back()->with('success', 'Measurement saved successfully and status updated!');
    }
}
