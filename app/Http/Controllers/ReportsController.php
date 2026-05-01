<?php

namespace App\Http\Controllers;

use App\Models\Appointment;
use App\Models\Service;
use Illuminate\Support\Carbon;
use Illuminate\Http\Request;

class ReportsController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $monthStart = Carbon::now()->startOfMonth();
        $monthEnd = Carbon::now()->endOfMonth();
        $chartStatuses = ['completed', 'scheduled'];

        $totalServices = Service::count();

        $potentialRevenue = Appointment::query()
            ->join('services', 'appointments.service_id', '=', 'services.id')
            ->whereBetween('appointments.appointment_date', [$monthStart, $monthEnd])
            ->where('appointments.status', '=', 'scheduled')
            ->sum('services.price');

        $lineRangeStart = Carbon::now()->startOfMonth()->subMonths(11);
        $lineRangeEnd = Carbon::now()->endOfMonth();

        $monthlyRevenueMap = Appointment::query()
            ->join('services', 'appointments.service_id', '=', 'services.id')
            ->whereBetween('appointments.appointment_date', [$lineRangeStart, $lineRangeEnd])
            ->where('appointments.status', '=', 'scheduled')
            ->selectRaw("DATE_FORMAT(appointments.appointment_date, '%Y-%m') as month_key, SUM(services.price) as total_revenue")
            ->groupBy('month_key')
            ->orderBy('month_key')
            ->get()
            ->keyBy('month_key');

        $monthlyRevenueLabels = [];
        $monthlyRevenueValues = [];

        for ($offset = 0; $offset < 12; $offset++) {
            $month = $lineRangeStart->copy()->addMonths($offset);
            $monthKey = $month->format('Y-m');

            $monthlyRevenueLabels[] = $month->format('M Y');
            $monthlyRevenueValues[] = (float) ($monthlyRevenueMap[$monthKey]->total_revenue ?? 0);
        }

        $popularServices = Appointment::query()
            ->join('services', 'appointments.service_id', '=', 'services.id')
            ->whereBetween('appointments.appointment_date', [$monthStart, $monthEnd])
            ->whereIn('appointments.status', $chartStatuses)
            ->selectRaw('services.service_name as service_name, COUNT(*) as total_count')
            ->groupBy('services.id', 'services.service_name')
            ->orderByDesc('total_count')
            ->limit(6)
            ->get();

        $popularServiceLabels = $popularServices->pluck('service_name')->values();
        $popularServiceCounts = $popularServices->pluck('total_count')->map(fn($count) => (int) $count)->values();

        return view('reports.index', [
            'totalServices' => $totalServices,
            'potentialRevenue' => $potentialRevenue,
            'monthStart' => $monthStart,
            'monthlyRevenueLabels' => $monthlyRevenueLabels,
            'monthlyRevenueValues' => $monthlyRevenueValues,
            'popularServiceLabels' => $popularServiceLabels,
            'popularServiceCounts' => $popularServiceCounts,
        ]);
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
    public function show(string $id)
    {
        //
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
}
