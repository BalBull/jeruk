<?php

namespace App\Http\Controllers;

use App\Models\ParkingRecord;
use App\Models\ParkingSpace;
use App\Models\Vehicle;
use App\Models\VehicleType;
use Illuminate\Http\Request;

class ParkingController extends Controller
{
    public function dashboard(Request $request)
    {
        $totalSpaces = ParkingSpace::count();
        $occupiedSpaces = ParkingSpace::where('is_occupied', true)->count();
        $availableSpaces = $totalSpaces - $occupiedSpaces;
        
        $vehicleTypeStats = VehicleType::with(['parkingSpaces' => function ($query) {
            $query->where('is_occupied', true);
        }])->get();

        $currentRecords = ParkingRecord::whereNull('check_out')
            ->with(['vehicle', 'parkingSpace', 'vehicle.vehicleType'])
            ->paginate(10);

        $todayRevenue = ParkingRecord::whereDate('check_out', today())
            ->sum('total_cost');

        // Check if vehicle_id is provided in query parameter
        $vehicle = null;
        $vehicleRecord = null;
        $vehicleHistory = null;

        if ($request->has('vehicle_id')) {
            $vehicle = Vehicle::find($request->vehicle_id);
            
            if ($vehicle) {
                $vehicleRecord = ParkingRecord::where('vehicle_id', $vehicle->id)
                    ->whereNull('check_out')
                    ->first();
                
                $vehicleHistory = ParkingRecord::where('vehicle_id', $vehicle->id)
                    ->with('parkingSpace')
                    ->orderBy('check_in', 'desc')
                    ->limit(10)
                    ->get();
            }
        }

        return view('parking.dashboard', compact(
            'totalSpaces',
            'occupiedSpaces',
            'availableSpaces',
            'vehicleTypeStats',
            'currentRecords',
            'todayRevenue',
            'vehicle',
            'vehicleRecord',
            'vehicleHistory'
        ));
    }

    public function searchByLicensePlate(Request $request)
    {
        $licensePlate = $request->input('license_plate');
        
        $vehicle = Vehicle::where('license_plate', strtoupper($licensePlate))->first();
        
        if (!$vehicle) {
            return redirect()->route('parking.dashboard')->with('error', 'Kendaraan dengan plat nomor ' . $licensePlate . ' tidak ditemukan');
        }

        $totalSpaces = ParkingSpace::count();
        $occupiedSpaces = ParkingSpace::where('is_occupied', true)->count();
        $availableSpaces = $totalSpaces - $occupiedSpaces;
        
        $vehicleTypeStats = VehicleType::with(['parkingSpaces' => function ($query) {
            $query->where('is_occupied', true);
        }])->get();

        $currentRecords = ParkingRecord::whereNull('check_out')
            ->with(['vehicle', 'parkingSpace', 'vehicle.vehicleType'])
            ->paginate(10);

        $todayRevenue = ParkingRecord::whereDate('check_out', today())
            ->sum('total_cost');

        // Get vehicle's current parking record
        $vehicleRecord = ParkingRecord::where('vehicle_id', $vehicle->id)
            ->whereNull('check_out')
            ->first();

        // Get vehicle's parking history
        $vehicleHistory = ParkingRecord::where('vehicle_id', $vehicle->id)
            ->with('parkingSpace')
            ->orderBy('check_in', 'desc')
            ->limit(10)
            ->get();

        return view('parking.dashboard', compact(
            'totalSpaces',
            'occupiedSpaces',
            'availableSpaces',
            'vehicleTypeStats',
            'currentRecords',
            'todayRevenue',
            'vehicle',
            'vehicleRecord',
            'vehicleHistory'
        ));
    }

    public function index()
    {
        return redirect()->route('parking.dashboard');
    }
}
