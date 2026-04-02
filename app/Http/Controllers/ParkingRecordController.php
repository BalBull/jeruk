<?php

namespace App\Http\Controllers;

use App\Models\ParkingRecord;
use App\Models\ParkingSpace;
use App\Models\Vehicle;
use Illuminate\Http\Request;

class ParkingRecordController extends Controller
{
    public function checkIn()
    {
        $vehicles = Vehicle::all();
        $parkingSpaces = ParkingSpace::where('is_occupied', false)->get();
        return view('parking.check-in', compact('vehicles', 'parkingSpaces'));
    }

    public function storeCheckIn(Request $request)
    {
        $validated = $request->validate([
            'vehicle_id' => 'required|exists:vehicles,id',
            'parking_space_id' => 'required|exists:parking_spaces,id',
        ]);

        $parkingSpace = ParkingSpace::find($validated['parking_space_id']);
        if ($parkingSpace->is_occupied) {
            return back()->with('error', 'Tempat parkir sudah terisi');
        }

        ParkingRecord::create([
            'vehicle_id' => $validated['vehicle_id'],
            'parking_space_id' => $validated['parking_space_id'],
            'check_in' => now(),
        ]);

        $parkingSpace->update(['is_occupied' => true]);

        return redirect()->route('parking.dashboard')->with('success', 'Kendaraan berhasil check-in');
    }

    public function checkOut(ParkingRecord $record)
    {
        if ($record->check_out) {
            return back()->with('error', 'Kendaraan ini sudah check-out');
        }

        $checkOutTime = now();
        
        // Hitung biaya dengan waktu check-out yang baru
        $checkInTime = $record->check_in;
        $hours = $checkInTime->diffInHours($checkOutTime);
        $hours = max($hours, 1); // Minimal 1 jam

        $hourlyRate = $record->vehicle->vehicleType->hourly_rate;
        $dailyRate = $record->vehicle->vehicleType->daily_rate;

        // Jika lebih dari 8 jam, gunakan daily rate
        $totalCost = ($hours >= 8 && $dailyRate) ? $dailyRate : ($hours * $hourlyRate);

        $record->update([
            'check_out' => $checkOutTime,
            'total_cost' => $totalCost
        ]);

        ParkingSpace::find($record->parking_space_id)
            ->update(['is_occupied' => false]);

        return redirect()->route('parking.dashboard')->with('success', 'Kendaraan berhasil check-out. Biaya: Rp ' . number_format($totalCost, 0, ',', '.'));
    }

    public function parkNow()
    {
        $vehicleTypes = \App\Models\VehicleType::all();
        $availableParkingSpaces = ParkingSpace::where('is_occupied', false)->get();
        $allParkingSpaces = ParkingSpace::all();
        return view('parking.park-now', compact('vehicleTypes', 'availableParkingSpaces', 'allParkingSpaces'));
    }

    public function storeParkNow(Request $request)
    {
        $validated = $request->validate([
            'license_plate' => 'required|string',
            'vehicle_type_id' => 'required|exists:vehicle_types,id',
            'parking_space_id' => 'required|exists:parking_spaces,id',
        ]);

        // Cek apakah kendaraan sudah terdaftar
        $vehicle = Vehicle::where('license_plate', strtoupper($validated['license_plate']))->first();

        if (!$vehicle) {
            // Buat kendaraan baru
            $vehicle = Vehicle::create([
                'license_plate' => strtoupper($validated['license_plate']),
                'vehicle_type_id' => $validated['vehicle_type_id'],
                'owner_name' => 'Umum',
                'owner_phone' => '-',
            ]);
        }

        $parkingSpace = ParkingSpace::find($validated['parking_space_id']);
        if ($parkingSpace->is_occupied) {
            return back()->with('error', 'Tempat parkir sudah terisi');
        }

        ParkingRecord::create([
            'vehicle_id' => $vehicle->id,
            'parking_space_id' => $validated['parking_space_id'],
            'check_in' => now(),
        ]);

        $parkingSpace->update(['is_occupied' => true]);

        return redirect()->route('parking.dashboard', ['vehicle_id' => $vehicle->id])->with('success', 'Kendaraan ' . $vehicle->license_plate . ' berhasil parkir');
    }

    public function history()
    {
        $records = ParkingRecord::with(['vehicle', 'parkingSpace', 'vehicle.vehicleType'])
            ->orderBy('check_out', 'desc')
            ->paginate(20);

        return view('parking.history', compact('records'));
    }
}
