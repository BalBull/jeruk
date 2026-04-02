<?php

namespace App\Http\Controllers;

use App\Models\ParkingRecord;
use App\Models\ParkingSpace;
use App\Models\User;
use Illuminate\Http\Request;

class OwnerController extends Controller
{
    public function revenueReport()
    {
        $todayRevenue = ParkingRecord::whereDate('check_out', today())->sum('total_cost');
        $weekRevenue = ParkingRecord::whereBetween('check_out', [now()->startOfWeek(), now()->endOfWeek()])->sum('total_cost');
        $monthRevenue = ParkingRecord::whereBetween('check_out', [now()->startOfMonth(), now()->endOfMonth()])->sum('total_cost');
        
        $records = ParkingRecord::with(['vehicle', 'parkingSpace'])
            ->orderBy('check_out', 'desc')
            ->paginate(10);
        
        return view('owner.revenue-report', compact('todayRevenue', 'weekRevenue', 'monthRevenue', 'records'));
    }

    public function performance()
    {
        $totalSpaces = ParkingSpace::count();
        $occupiedSpaces = ParkingSpace::where('is_occupied', true)->count();
        $availableSpaces = $totalSpaces - $occupiedSpaces;
        $occupancyRate = ($occupiedSpaces / $totalSpaces) * 100;
        
        $totalVehicles = ParkingRecord::count();
        $todayVehicles = ParkingRecord::whereDate('check_in', today())->count();
        
        return view('owner.performance', compact('totalSpaces', 'occupiedSpaces', 'availableSpaces', 'occupancyRate', 'totalVehicles', 'todayVehicles'));
    }

    public function staffManagement()
    {
        $staff = User::where('role', 'petugas')->paginate(10);
        return view('owner.staff-management', compact('staff'));
    }

    public function financialReport()
    {
        $todayRevenue = ParkingRecord::whereDate('check_out', today())->sum('total_cost');
        $monthRevenue = ParkingRecord::whereBetween('check_out', [now()->startOfMonth(), now()->endOfMonth()])->sum('total_cost');
        $yearRevenue = ParkingRecord::whereBetween('check_out', [now()->startOfYear(), now()->endOfYear()])->sum('total_cost');
        
        $records = ParkingRecord::with(['vehicle', 'parkingSpace'])
            ->whereNotNull('check_out')
            ->orderBy('check_out', 'desc')
            ->paginate(15);
        
        return view('owner.financial-report', compact('todayRevenue', 'monthRevenue', 'yearRevenue', 'records'));
    }

    public function settings()
    {
        return view('owner.settings');
    }
}
