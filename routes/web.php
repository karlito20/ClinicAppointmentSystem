<?php

use App\Http\Controllers\AccessController;
use App\Http\Controllers\AppointmentController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\HomeController;
use App\Http\Controllers\PatientController;
use App\Http\Controllers\ProfileController;
use App\Http\Controllers\ReportsController;
use App\Http\Controllers\ServicesController;
use Illuminate\Support\Facades\Route;

Route::get('/', [HomeController::class, 'index'])->name('home');
Route::get('/dashboard', [DashboardController::class, 'index'])->middleware(['auth', 'verified'])->name('dashboard');

Route::middleware('auth')->group(function () {
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');
    Route::get('/appointments', [AppointmentController::class, 'index'])->name('appointments');

    Route::get('/services', [ServicesController::class, 'index'])->name('services')->middleware('role:admin');
    Route::post('/services', [ServicesController::class, 'store'])->name('services.store')->middleware('role:admin');
    Route::get('/reports', [ReportsController::class, 'index'])->name('reports')->middleware('role:admin');
    Route::get('/access', [AccessController::class, 'index'])->name('access')->middleware('role:admin');
    Route::post('/access', [AccessController::class, 'store'])->name('access.store')->middleware('role:admin');
});
// Patient routes
Route::middleware('auth')->group(function () {
    Route::get('/patients', [PatientController::class, 'index'])->name('patients.index');
    Route::get('/patients/create', [PatientController::class, 'create'])->name('patients.create');
    Route::get('/patients/{patient}', [PatientController::class, 'show'])->name('patients.show');
});

Route::middleware(['auth', 'role:admin'])->group(function () {
    Route::post('/patients', [PatientController::class, 'store'])->name('patients.store');
    Route::get('/patients/{patient}/edit', [PatientController::class, 'edit'])->name('patients.edit');
    Route::patch('/patients/{patient}', [PatientController::class, 'update'])->name('patients.update');
    Route::delete('/patients/{patient}', [PatientController::class, 'destroy'])->name('patients.destroy');
});

// Appointment routes
Route::middleware('auth')->group(function () {
    Route::get('/appointments', [AppointmentController::class, 'index'])->name('appointments.index');
    Route::get('/appointments/create', [AppointmentController::class, 'create'])->name('appointments.create');
    Route::post('/appointments', [AppointmentController::class, 'store'])->name('appointments.store');
    Route::get('/appointments/{appointment}/edit', [AppointmentController::class, 'edit'])->name('appointments.edit');
    Route::patch('/appointments/{appointment}', [AppointmentController::class, 'update'])->name('appointments.update');
    // Route::delete('/appointments/{appointment}', [AppointmentController::class, 'destroy'])->name('appointments.destroy');

    Route::patch('/appointments/{appointment}/set-doctor', [AppointmentController::class, 'setDoctor'])->name('appointments.setDoctor');
    Route::patch('/appointments/{appointment}/set-status', [AppointmentController::class, 'setStatus'])
        ->name('appointments.setStatus')
        ->middleware('role:admin');
    Route::post('/appointments/{appointment}/doctor-set-status', [AppointmentController::class, 'setStatus'])
        ->name('appointments.setStatus.doctor');
});

Route::get('/create-appointment', [HomeController::class, 'create'])->name('home.create');
Route::post('/create-appointment', [HomeController::class, 'store'])->name('home.store');
Route::get('/show-appointment', [HomeController::class, 'show'])->name('home.show');
Route::patch('/cancel-appointment/{appointment}', [HomeController::class, 'cancel'])->name('home.cancel');
Route::get('/reschedule-appointment/{appointment}', [HomeController::class, 'reschedule'])->name('home.reschedule');
Route::patch('/reschedule-appointment/{appointment}', [HomeController::class, 'updateReschedule'])->name('home.reschedule.update');

// todo: patient resched

require __DIR__ . '/auth.php';
