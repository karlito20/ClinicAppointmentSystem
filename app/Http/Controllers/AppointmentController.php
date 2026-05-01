<?php

namespace App\Http\Controllers;

use App\Models\Appointment;
use App\Models\Doctor;
use Illuminate\Http\Request;

class AppointmentController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index(Request $request)
    {
        $search = $request->string('search')->trim()->toString();
        $status = $request->string('status')->trim()->toString();
        $date = $request->string('date')->trim()->toString();
        $time = $request->string('time')->trim()->toString();
        $user = $request->user();

        $appointments = Appointment::query()
            ->with(['doctor', 'patient', 'service'])
            ->when($user && !$user->isAdmin(), function ($query) use ($user) {
                $query->whereHas('doctor', function ($doctorQuery) use ($user) {
                    $doctorQuery->where('user_id', $user->id);
                });
            })
            ->when($search !== '', function ($query) use ($search) {
                $query->where(function ($searchQuery) use ($search) {
                    $searchQuery->where(function ($idQuery) use ($search) {
                        $idQuery->where('appointments.id', $search)
                            ->orWhere('appointments.id', 'like', "%{$search}%");
                    })->orWhereHas('patient', function ($patientQuery) use ($search) {
                        $patientQuery->where('first_name', 'like', "%{$search}%")
                            ->orWhere('middle_name', 'like', "%{$search}%")
                            ->orWhere('last_name', 'like', "%{$search}%")
                            ->orWhere('phone_number', 'like', "%{$search}%");
                    })->orWhereHas('doctor', function ($doctorQuery) use ($search) {
                        $doctorQuery->where('first_name', 'like', "%{$search}%")
                            ->orWhere('last_name', 'like', "%{$search}%");
                    })->orWhereHas('service', function ($serviceQuery) use ($search) {
                        $serviceQuery->where('service_name', 'like', "%{$search}%");
                    });
                });
            })
            ->when($status !== '' && $status !== 'all', function ($query) use ($status) {
                $query->where('status', $status);
            })
            ->when($date !== '', function ($query) use ($date) {
                $query->whereDate('appointment_date', $date);
            })
            ->when($time !== '', function ($query) use ($time) {
                $query->whereTime('appointment_start_time', $time);
            })
            ->latest('appointment_date')
            ->latest('appointment_start_time')
            ->paginate(10)
            ->withQueryString();
        $doctors = Doctor::all();

        return view('appointments.index', compact('appointments', 'doctors', 'search', 'status', 'date', 'time'));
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
        //
    }

    /**
     * Display the specified resource.
     */
    public function show(Request $request)
    {
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(Appointment $appointment)
    {
        $doctors = Doctor::all();
        $appointment->load('patient', 'doctor', 'service');

        return view('appointments.edit', [
            'appointment' => $appointment,
            'doctors' => $doctors,
            'action' => route('appointments.update', $appointment),
            'method' => 'PATCH',
        ]);

    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, Appointment $appointment)
    {
        $data = $request->validate([
            'doctor_id' => 'nullable|exists:doctors,id',
            'appointment_date' => 'nullable|date',
            'appointment_start_time' => 'nullable|date_format:H:i',
            'status' => 'required|in:pending,scheduled,completed,cancelled',
        ]);

        $appointment->update($data);

        return redirect()->route('appointments.index')->with('success', 'Appointment updated successfully.');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Appointment $appointment)
    {
        $appointment->delete();

        return redirect()->route('appointments.index')->with('success', 'Appointment deleted successfully.');
    }

    public function setDoctor(Request $request, Appointment $appointment)
    {
        $request->validate([
            'doctor_id' => 'required|exists:doctors,id',
        ]);

        $appointment->doctor_id = $request->doctor_id;
        $appointment->save();

        return redirect()->route('appointments.index')->with('success', 'Doctor assigned successfully.');
    }

    /**
     * Update only the appointment status.
     */
    public function setStatus(Request $request, Appointment $appointment)
    {
        $data = $request->validate([
            'status' => 'required|in:pending,scheduled,completed,cancelled',
        ]);

        $appointment->status = $data['status'];
        $appointment->save();

        return redirect()->route('appointments.index')->with('success', 'Appointment status updated successfully.');
    }
}
