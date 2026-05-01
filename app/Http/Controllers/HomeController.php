<?php

namespace App\Http\Controllers;

use App\Models\Appointment;
use App\Models\Patient;
use App\Models\Service;
use Illuminate\Http\Request;

class HomeController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        return view('home');
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        $services = Service::all();
        return view('create-appointment', compact('services'));
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        Patient::create([
            'first_name' => $request->input('first_name'),
            'middle_name' => $request->input('middle_name'),
            'last_name' => $request->input('last_name'),
            'gender' => $request->input('gender'),
            'birthdate' => $request->input('birthdate'),
            'phone_number' => $request->input('phone_number'),
        ]);
        Appointment::create([
            'patient_id' => Patient::latest()->first()->id,
            'service_id' => $request->input('service_id'),
            'appointment_start_time' => $request->input('appointment_start_time'),
            'appointment_date' => $request->input('appointment_date'),
        ]);

        $appointment_id = Appointment::latest()->first()->id;
        return view('create-success', compact('appointment_id'));
    }

    /**
     * Display the specified resource.
     */
    public function show(Request $request)
    {
        $appointment = Appointment::find($request->id);
        if (!$appointment) {
            return redirect()->route('home')->with('error', 'Appointment not found.');
        }
        $appointment->load('patient', 'doctor', 'service');
        return view('show-appointment', compact('appointment'));
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(string $id)
    {
        //
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, string $id)
    {
        //
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(string $id)
    {
        //
    }

    public function cancel(Request $request, Appointment $appointment)
    {
        $appointment->update(['status' => 'cancelled']);
        return back()->with('success', 'Appointment cancelled successfully.');
    }

    public function reschedule(Appointment $appointment)
    {
        if (in_array($appointment->status, ['completed', 'cancelled'], true)) {
            return redirect()->route('home.show', ['id' => $appointment->id])
                ->with('error', 'This appointment can no longer be rescheduled.');
        }

        return view('reschedule-appointment', compact('appointment'));
    }

    public function updateReschedule(Request $request, Appointment $appointment)
    {
        if (in_array($appointment->status, ['completed', 'cancelled'], true)) {
            return redirect()->route('home.show', ['id' => $appointment->id])
                ->with('error', 'This appointment can no longer be rescheduled.');
        }

        $data = $request->validate([
            'appointment_date' => ['required', 'date', 'after_or_equal:today'],
            'appointment_start_time' => ['required', 'date_format:H:i'],
        ]);

        $appointment->update([
            'appointment_date' => $data['appointment_date'],
            'appointment_start_time' => $data['appointment_start_time'],
            'status' => $appointment->status === 'scheduled' ? 'pending' : $appointment->status,
        ]);

        return redirect()->route('home.show', ['id' => $appointment->id])
            ->with('success', 'Appointment rescheduled successfully.');
    }
}
