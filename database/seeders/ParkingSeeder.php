<?php

namespace Database\Seeders;

use App\Models\ParkingSpace;
use App\Models\Vehicle;
use App\Models\VehicleType;
use Illuminate\Database\Seeder;

class ParkingSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        // Buat jenis kendaraan
        $vehicleTypes = [
            ['name' => 'Motor', 'hourly_rate' => 2000, 'daily_rate' => 15000],
            ['name' => 'Mobil', 'hourly_rate' => 5000, 'daily_rate' => 40000],
            ['name' => 'Truk Kecil', 'hourly_rate' => 8000, 'daily_rate' => 60000],
            ['name' => 'Truk Besar', 'hourly_rate' => 12000, 'daily_rate' => 100000],
        ];

        foreach ($vehicleTypes as $type) {
            VehicleType::create($type);
        }

        // Buat tempat parkir
        $parkingAreas = ['A', 'B', 'C', 'D', 'E'];
        $spaceNumbers = [1, 2, 3, 4, 5, 6, 7, 8, 9, 10];

        foreach ($parkingAreas as $area) {
            foreach ($spaceNumbers as $number) {
                ParkingSpace::create([
                    'space_number' => $area . $number,
                    'vehicle_type_id' => null,
                    'is_occupied' => false,
                ]);
            }
        }

        // Buat kendaraan sample untuk testing
        $sampleVehicles = [
            ['license_plate' => 'B 1234 ABC', 'vehicle_type_id' => 2, 'owner_name' => 'Budi Santoso', 'owner_phone' => '08123456789', 'notes' => 'Mobil pribadi'],
            ['license_plate' => 'B 5678 DEF', 'vehicle_type_id' => 1, 'owner_name' => 'Siti Nurhaliza', 'owner_phone' => '08234567890', 'notes' => 'Motor pengantar barang'],
            ['license_plate' => 'B 9012 GHI', 'vehicle_type_id' => 2, 'owner_name' => 'Ahmad Syaiful', 'owner_phone' => '08345678901', 'notes' => 'Mobil operasional'],
            ['license_plate' => 'B 3456 JKL', 'vehicle_type_id' => 3, 'owner_name' => 'PT Maju Jaya', 'owner_phone' => '08456789012', 'notes' => 'Truk pengiriman'],
            ['license_plate' => 'B 7890 MNO', 'vehicle_type_id' => 2, 'owner_name' => 'Rini Wijaya', 'owner_phone' => '08567890123', 'notes' => 'Mobil kantor'],
        ];

        foreach ($sampleVehicles as $vehicle) {
            Vehicle::create($vehicle);
        }
    }
}
