<?php

namespace App\Http\Controllers;

use App\Models\VehicleType;
use App\Models\ParkingSpace;
use App\Models\User;
use App\Models\ParkingRecord;
use Illuminate\Http\Request;

class AdminController extends Controller
{
    public function vehicleTypes()
    {
        $vehicleTypes = VehicleType::all();
        return view('admin.vehicle-types', compact('vehicleTypes'));
    }

    public function parkingSpaces()
    {
        $parkingSpaces = ParkingSpace::all();
        return view('admin.parking-spaces', compact('parkingSpaces'));
    }

    public function users()
    {
        $users = User::all();
        return view('admin.users', compact('users'));
    }

    public function reports()
    {
        $totalVehicles = ParkingRecord::count();
        $todayRevenue = ParkingRecord::whereDate('check_out', today())->sum('total_cost');
        $monthRevenue = ParkingRecord::whereBetween('check_out', [now()->startOfMonth(), now()->endOfMonth()])->sum('total_cost');
        $occupiedSpaces = ParkingSpace::where('is_occupied', true)->count();
        $totalSpaces = ParkingSpace::count();
        
        return view('admin.reports', compact('totalVehicles', 'todayRevenue', 'monthRevenue', 'occupiedSpaces', 'totalSpaces'));
    }

    public function settings()
    {
        return view('admin.settings');
    }

    public function activityLog()
    {
        $logs = ParkingRecord::with(['vehicle', 'parkingSpace'])
            ->orderBy('created_at', 'desc')
            ->paginate(20);
        
        return view('admin.activity-log', compact('logs'));
    }
}
