<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Auth\LoginController;
use App\Http\Controllers\Admin\CustomerController;
use App\Http\Controllers\Admin\PetController;
use App\Http\Controllers\Admin\DoctorController;
use App\Http\Controllers\Admin\ServiceController;
use App\Http\Controllers\Admin\ReservationController;
use App\Http\Controllers\Admin\ScheduleController;
use App\Http\Controllers\Admin\MedicalRecordController;
use App\Http\Controllers\Admin\ReportController;

/*
|--------------------------------------------------------------------------
| Web Routes
|--------------------------------------------------------------------------
|
| Here is where you can register web routes for your application. These
| routes are loaded by the RouteServiceProvider and all of them will
| be assigned to the "web" middleware group. Make something great!
|
*/

// Public routes
Route::get('/', function () {
    return view('public.home');
})->name('home');

// Authentication routes (guest only)
Route::middleware('guest')->group(function () {
    Route::get('/login', [LoginController::class, 'showLoginForm'])->name('login');
    Route::post('/login', [LoginController::class, 'login'])->name('login.post');
});

// Authentication routes (authenticated only)
Route::post('/logout', [LoginController::class, 'logout'])->name('logout')->middleware('auth');

// Admin routes
Route::middleware(['auth', 'role:admin'])->prefix('admin')->name('admin.')->group(function () {
    Route::get('/', function () {
        return view('admin.dashboard');
    })->name('dashboard');

    // Customers
    Route::resource('customers', CustomerController::class);
    Route::delete('customers/{customer}', [CustomerController::class, 'destroy'])->name('customers.destroy');

    // Pets
    Route::resource('pets', PetController::class);
    Route::delete('pets/{pet}', [PetController::class, 'destroy'])->name('pets.destroy');

    // Doctors
    Route::resource('doctors', DoctorController::class);
    Route::delete('doctors/{doctor}', [DoctorController::class, 'destroy'])->name('doctors.destroy');

    // Services
    Route::resource('services', ServiceController::class);
    Route::delete('services/{service}', [ServiceController::class, 'destroy'])->name('services.destroy');

    // Reservations
    Route::resource('reservations', ReservationController::class);
    Route::delete('reservations/{reservation}', [ReservationController::class, 'destroy'])->name('reservations.destroy');
    Route::put('reservations/{reservation}/status', [ReservationController::class, 'updateStatus'])->name('reservations.update-status');

    // Schedules
    Route::resource('schedules', ScheduleController::class);
    Route::delete('schedules/{schedule}', [ScheduleController::class, 'destroy'])->name('schedules.destroy');

    // Medical Records (view only)
    Route::resource('medical-records', MedicalRecordController::class)->only(['index', 'show']);

    // Reports
    Route::get('reports/customers', [ReportController::class, 'customers'])->name('reports.customers');
    Route::get('reports/reservations', [ReportController::class, 'reservations'])->name('reports.reservations');
    Route::get('reports/medical', [ReportController::class, 'medical'])->name('reports.medical');

    // Settings
    Route::get('settings', [ReportController::class, 'settings'])->name('settings');
});

// Doctor routes
Route::middleware(['auth', 'role:dokter'])->prefix('doctor')->name('doctor.')->group(function () {
    Route::get('/', function () {
        return view('doctor.dashboard');
    })->name('dashboard');

    Route::get('schedules', [\App\Http\Controllers\Doctor\ScheduleController::class, 'index'])->name('schedules.index');
    Route::get('patients', [\App\Http\Controllers\Doctor\PatientController::class, 'index'])->name('patients.index');
    Route::get('patients/{pet}', [\App\Http\Controllers\Doctor\PatientController::class, 'show'])->name('patients.show');
    Route::get('medical-records', [\App\Http\Controllers\Doctor\MedicalRecordController::class, 'index'])->name('medical-records.index');
    Route::get('medical-records/create/{reservation}', [\App\Http\Controllers\Doctor\MedicalRecordController::class, 'create'])->name('medical-records.create');
    Route::post('medical-records/{reservation}', [\App\Http\Controllers\Doctor\MedicalRecordController::class, 'store'])->name('medical-records.store');
    Route::get('medical-records/{medical_record}', [\App\Http\Controllers\Doctor\MedicalRecordController::class, 'show'])->name('medical-records.show');
    Route::put('medical-records/{medical_record}', [\App\Http\Controllers\Doctor\MedicalRecordController::class, 'update'])->name('medical-records.update');
    Route::get('profile', [\App\Http\Controllers\Doctor\ProfileController::class, 'show'])->name('profile');
    Route::put('profile', [\App\Http\Controllers\Doctor\ProfileController::class, 'update'])->name('profile.update');
});

// Public pages
Route::get('/informasi', function () {
    return view('public.informasi');
})->name('informasi');

Route::get('/layanan', function () {
    return view('public.layanan');
})->name('layanan');

Route::get('/dokter', function () {
    return view('public.dokter');
})->name('dokter');

Route::get('/kontak', function () {
    return view('public.kontak');
})->name('kontak');

Route::get('/reservasi', function () {
    return view('public.reservasi');
})->name('reservasi');

Route::post('/reservasi', [\App\Http\Controllers\Public\ReservationController::class, 'store'])->name('public.reservasi.store');
Route::get('/reservasi/confirm/{number}', [\App\Http\Controllers\Public\ReservationController::class, 'confirm'])->name('public.reservasi.confirm');
