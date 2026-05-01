<?php

namespace App\Http\Controllers;

use App\Models\Appointment;
use App\Models\Patient;
use Illuminate\Support\Carbon;

class DashboardController extends Controller
{
    public function index()
    {
        $today = Carbon::today();
        $monthStart = Carbon::now()->startOfMonth();
        $monthEnd = Carbon::now()->endOfMonth();

        $todaysAppointments = Appointment::with(['patient', 'doctor', 'service'])
            ->whereDate('appointment_date', $today)
            ->orderBy('appointment_start_time')
            ->get();

        $appointmentsTodayCount = $todaysAppointments->count();
        $totalPatients = Patient::count();
        $predictedRevenue = Appointment::query()
            ->join('services', 'appointments.service_id', '=', 'services.id')
            ->whereBetween('appointments.appointment_date', [$monthStart, $monthEnd])
            ->where('appointments.status', '=', 'scheduled')
            ->sum('services.price');
        $predictedServicesThisMonth = Appointment::whereBetween('appointment_date', [$monthStart, $monthEnd])->count();

        return view('dashboard.index', compact(
            'todaysAppointments',
            'appointmentsTodayCount',
            'totalPatients',
            'predictedRevenue',
            'predictedServicesThisMonth',
            'monthStart'
        ));
    }
}
