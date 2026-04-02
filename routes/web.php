<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\ParkingController;
use App\Http\Controllers\VehicleController;
use App\Http\Controllers\ParkingRecordController;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\AdminController;
use App\Http\Controllers\OwnerController;

// Login Routes (tanpa middleware)
Route::get('/login', [AuthController::class, 'showLogin'])->name('login');
Route::post('/login', [AuthController::class, 'login']);
Route::post('/logout', [AuthController::class, 'logout'])->name('logout');

// Default route redirect to login
Route::get('/', function () {
    if (session('authenticated')) {
        return redirect()->route('dashboard.' . session('user_role'));
    }
    return redirect()->route('login');
})->name('welcome');

// Admin Dashboard
Route::get('/dashboard/admin', function () {
    if (!session('authenticated') || session('user_role') !== 'admin') {
        return redirect()->route('login')->with('error', 'Unauthorized access');
    }
    return view('dashboard.admin');
})->name('dashboard.admin');

// Petugas Dashboard
Route::get('/dashboard/petugas', function () {
    if (!session('authenticated') || session('user_role') !== 'petugas') {
        return redirect()->route('login')->with('error', 'Unauthorized access');
    }
    return view('dashboard.petugas');
})->name('dashboard.petugas');

// Owner Dashboard
Route::get('/dashboard/owner', function () {
    if (!session('authenticated') || session('user_role') !== 'owner') {
        return redirect()->route('login')->with('error', 'Unauthorized access');
    }
    return view('dashboard.owner');
})->name('dashboard.owner');

// Protected Routes (dengan middleware check.authenticated)
Route::middleware('check.authenticated')->group(function () {
    // Parking Management Routes
    Route::prefix('parking')->name('parking.')->group(function () {
        Route::get('/dashboard', [ParkingController::class, 'dashboard'])->name('dashboard');
        Route::get('/park-now', [ParkingRecordController::class, 'parkNow'])->name('park-now');
        Route::post('/park-now', [ParkingRecordController::class, 'storeParkNow'])->name('store-park-now');
        Route::post('/search', [ParkingController::class, 'searchByLicensePlate'])->name('search');
        Route::get('/check-in', [ParkingRecordController::class, 'checkIn'])->name('check-in');
        Route::post('/check-in', [ParkingRecordController::class, 'storeCheckIn'])->name('store-check-in');
        Route::post('/check-out/{record}', [ParkingRecordController::class, 'checkOut'])->name('check-out');
        Route::get('/history', [ParkingRecordController::class, 'history'])->name('history');
    });

    // Vehicle Management Routes
    Route::resource('vehicles', VehicleController::class);

    // Admin Routes
    Route::middleware('check.role:admin')->prefix('admin')->name('admin.')->group(function () {
        Route::get('/vehicle-types', [AdminController::class, 'vehicleTypes'])->name('vehicle-types');
        Route::get('/parking-spaces', [AdminController::class, 'parkingSpaces'])->name('parking-spaces');
        Route::get('/users', [AdminController::class, 'users'])->name('users');
        Route::get('/reports', [AdminController::class, 'reports'])->name('reports');
        Route::get('/settings', [AdminController::class, 'settings'])->name('settings');
        Route::get('/activity-log', [AdminController::class, 'activityLog'])->name('activity-log');
    });

    // Owner Routes
    Route::middleware('check.role:owner')->prefix('owner')->name('owner.')->group(function () {
        Route::get('/revenue-report', [OwnerController::class, 'revenueReport'])->name('revenue-report');
        Route::get('/performance', [OwnerController::class, 'performance'])->name('performance');
        Route::get('/staff-management', [OwnerController::class, 'staffManagement'])->name('staff-management');
        Route::get('/financial-report', [OwnerController::class, 'financialReport'])->name('financial-report');
        Route::get('/settings', [OwnerController::class, 'settings'])->name('settings');
    });
});


