<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Sistem Manajemen Parkir</title>
    <script src="https://cdn.tailwindcss.com"></script>
</head>
<body class="bg-gray-100">
    <div class="min-h-screen">
        <!-- Header -->
        <header class="bg-pink-600 text-white p-6">
            <div class="container mx-auto">
                <h1 class="text-3xl font-bold">Sistem Manajemen Parkir</h1>
                <p class="text-pink-100">Kelola kendaraan masuk dan keluar dengan mudah</p>
            </div>
        </header>

        <!-- Main Content -->
        <main class="container mx-auto p-6">
            <!-- Statistics -->
            <div class="grid grid-cols-1 md:grid-cols-4 gap-6 mb-8">
                <div class="bg-white rounded-lg shadow p-6">
                    <div class="text-gray-500 text-sm font-medium">Total Tempat Parkir</div>
                    <div class="text-4xl font-bold text-pink-600">{{ $totalSpaces }}</div>
                </div>
                <div class="bg-white rounded-lg shadow p-6">
                    <div class="text-gray-500 text-sm font-medium">Terisi</div>
                    <div class="text-4xl font-bold text-red-600">{{ $occupiedSpaces }}</div>
                </div>
                <div class="bg-white rounded-lg shadow p-6">
                    <div class="text-gray-500 text-sm font-medium">Tersedia</div>
                    <div class="text-4xl font-bold text-green-600">{{ $availableSpaces }}</div>
                </div>
                <div class="bg-white rounded-lg shadow p-6">
                    <div class="text-gray-500 text-sm font-medium">Pendapatan Hari Ini</div>
                    <div class="text-2xl font-bold text-green-600">Rp {{ number_format($todayRevenue, 0, ',', '.') }}</div>
                </div>
            </div>

            <!-- Action Buttons -->
            <div class="flex gap-4 mb-8 flex-wrap">
                <a href="{{ route('parking.park-now') }}" class="bg-gradient-to-r from-pink-500 to-pink-600 text-white px-6 py-3 rounded-lg hover:from-pink-600 hover:to-pink-700 transition font-semibold shadow-md">
                    🚗 Parkir Sekarang
                </a>
                <a href="{{ route('parking.check-in') }}" class="bg-green-600 text-white px-6 py-3 rounded-lg hover:bg-green-700 transition">
                    ✓ Check-In Kendaraan
                </a>
                <a href="{{ route('parking.history') }}" class="bg-pink-600 text-white px-6 py-3 rounded-lg hover:bg-pink-700 transition">
                    📋 Riwayat Parkir
                </a>
                <a href="{{ route('vehicles.index') }}" class="bg-purple-600 text-white px-6 py-3 rounded-lg hover:bg-purple-700 transition">
                    🚗 Manajemen Kendaraan
                </a>
            </div>

            <!-- Vehicle Search Results (if vehicle was searched) -->
            @if(isset($vehicle))
                <div class="mb-8 bg-white rounded-lg shadow p-6 border-2 border-pink-500">
                    <h2 class="text-2xl font-bold text-pink-600 mb-4">Detail Kendaraan: {{ $vehicle->license_plate }}</h2>
                    
                    <div class="grid grid-cols-1 md:grid-cols-2 gap-6 mb-6">
                        <div>
                            <h3 class="text-lg font-semibold text-gray-700 mb-3">Informasi Kendaraan</h3>
                            <div class="space-y-2">
                                <div><span class="font-medium text-gray-600">Plat Nomor:</span> <span class="text-gray-900">{{ $vehicle->license_plate }}</span></div>
                                <div><span class="font-medium text-gray-600">Jenis:</span> <span class="text-gray-900">{{ $vehicle->vehicleType->name }}</span></div>
                                <div><span class="font-medium text-gray-600">Pemilik:</span> <span class="text-gray-900">{{ $vehicle->owner_name }}</span></div>
                                <div><span class="font-medium text-gray-600">Nomor Kontak:</span> <span class="text-gray-900">{{ $vehicle->owner_phone }}</span></div>
                                <div><span class="font-medium text-gray-600">Catatan:</span> <span class="text-gray-900">{{ $vehicle->notes ?? '-' }}</span></div>
                            </div>
                        </div>

                        @if(isset($vehicleRecord) && $vehicleRecord)
                            <div>
                                <h3 class="text-lg font-semibold text-gray-700 mb-3">Status Parkir Saat Ini</h3>
                                <div class="bg-pink-50 p-4 rounded-lg space-y-2">
                                    <div><span class="font-medium text-gray-600">Tempat Parkir:</span> <span class="text-lg font-bold text-pink-600">{{ $vehicleRecord->parkingSpace->space_number }}</span></div>
                                    <div><span class="font-medium text-gray-600">Waktu Masuk:</span> <span class="text-gray-900">{{ $vehicleRecord->check_in->format('d/m/Y H:i') }}</span></div>
                                    <div><span class="font-medium text-gray-600">Durasi:</span> <span class="text-gray-900">{{ \Carbon\Carbon::now()->diff($vehicleRecord->check_in)->format('%H jam %I menit') }}</span></div>
                                    <div class="pt-3 border-t border-pink-200">
                                        <form action="{{ route('parking.check-out', $vehicleRecord->id) }}" method="POST">
                                            @csrf
                                            <button type="submit" class="w-full bg-red-600 text-white px-4 py-2 rounded-lg hover:bg-red-700 transition font-semibold">
                                                Check-Out Sekarang
                                            </button>
                                        </form>
                                    </div>
                                </div>
                            </div>
                        @else
                            <div>
                                <h3 class="text-lg font-semibold text-gray-700 mb-3">Status Parkir</h3>
                                <div class="bg-green-50 p-4 rounded-lg">
                                    <p class="text-green-800 font-semibold">✓ Kendaraan tidak sedang parkir</p>
                                </div>
                            </div>
                        @endif
                    </div>

                    @if(isset($vehicleHistory) && $vehicleHistory->count() > 0)
                        <div class="border-t pt-6">
                            <h3 class="text-lg font-semibold text-gray-700 mb-4">Riwayat Parkir (10 Terakhir)</h3>
                            <div class="overflow-x-auto">
                                <table class="w-full text-sm">
                                    <thead class="bg-gray-50">
                                        <tr>
                                            <th class="px-4 py-2 text-left text-gray-700 font-semibold">Tanggal Masuk</th>
                                            <th class="px-4 py-2 text-left text-gray-700 font-semibold">Tanggal Keluar</th>
                                            <th class="px-4 py-2 text-left text-gray-700 font-semibold">Tempat Parkir</th>
                                            <th class="px-4 py-2 text-right text-gray-700 font-semibold">Biaya</th>
                                        </tr>
                                    </thead>
                                    <tbody class="divide-y">
                                        @foreach($vehicleHistory as $history)
                                            <tr class="hover:bg-gray-50">
                                                <td class="px-4 py-2 text-gray-900">{{ $history->check_in->format('d/m/Y H:i') }}</td>
                                                <td class="px-4 py-2 text-gray-900">{{ $history->check_out ? $history->check_out->format('d/m/Y H:i') : '-' }}</td>
                                                <td class="px-4 py-2 text-gray-900">{{ $history->parkingSpace->space_number }}</td>
                                                <td class="px-4 py-2 text-right text-gray-900 font-semibold">
                                                    @if($history->total_cost)
                                                        Rp {{ number_format($history->total_cost, 0, ',', '.') }}
                                                    @else
                                                        -
                                                    @endif
                                                </td>
                                            </tr>
                                        @endforeach
                                    </tbody>
                                </table>
                            </div>
                        </div>
                    @endif
                </div>
            @endif

            <!-- Vehicle Type Statistics -->
            <div class="mb-8">
                <h2 class="text-2xl font-bold mb-4">Statistik Per Jenis Kendaraan</h2>
                <div class="grid grid-cols-1 md:grid-cols-4 gap-4">
                    @foreach($vehicleTypeStats as $type)
                        <div class="bg-white rounded-lg shadow p-4">
                            <div class="font-semibold text-gray-800">{{ $type->name }}</div>
                            <div class="text-2xl font-bold text-blue-600">{{ $type->parkingSpaces->where('is_occupied', true)->count() }}</div>
                            <div class="text-sm text-gray-500">/ {{ $type->parkingSpaces->count() }} tempat</div>
                            <div class="text-sm text-gray-600 mt-2">Tarif: Rp {{ number_format($type->hourly_rate, 0, ',', '.') }}/jam</div>
                        </div>
                    @endforeach
                </div>
            </div>

            <!-- Current Parking Records -->
            <div class="bg-white rounded-lg shadow">
                <div class="p-6 border-b">
                    <h2 class="text-2xl font-bold">Kendaraan yang Sedang Parkir</h2>
                </div>
                <div class="overflow-x-auto">
                    <table class="w-full">
                        <thead class="bg-gray-50">
                            <tr>
                                <th class="px-6 py-3 text-left text-sm font-semibold text-gray-700">Plat Nomor</th>
                                <th class="px-6 py-3 text-left text-sm font-semibold text-gray-700">Jenis Kendaraan</th>
                                <th class="px-6 py-3 text-left text-sm font-semibold text-gray-700">Pemilik</th>
                                <th class="px-6 py-3 text-left text-sm font-semibold text-gray-700">Tempat Parkir</th>
                                <th class="px-6 py-3 text-left text-sm font-semibold text-gray-700">Masuk</th>
                                <th class="px-6 py-3 text-left text-sm font-semibold text-gray-700">Durasi</th>
                                <th class="px-6 py-3 text-left text-sm font-semibold text-gray-700">Aksi</th>
                            </tr>
                        </thead>
                        <tbody class="divide-y">
                            @forelse($currentRecords as $record)
                                <tr class="hover:bg-gray-50">
                                    <td class="px-6 py-4 font-semibold text-gray-900">{{ $record->vehicle->license_plate }}</td>
                                    <td class="px-6 py-4 text-gray-700">{{ $record->vehicle->vehicleType->name }}</td>
                                    <td class="px-6 py-4 text-gray-700">{{ $record->vehicle->owner_name }}</td>
                                    <td class="px-6 py-4 font-semibold">{{ $record->parkingSpace->space_number }}</td>
                                    <td class="px-6 py-4 text-gray-600">{{ $record->check_in->format('H:i') }}</td>
                                    <td class="px-6 py-4 text-gray-600">{{ $record->check_in->diffInHours(now()) }} jam</td>
                                    <td class="px-6 py-4">
                                        <form action="{{ route('parking.check-out', $record->id) }}" method="POST" style="display:inline;">
                                            @csrf
                                            <button type="submit" class="bg-red-600 text-white px-3 py-1 rounded hover:bg-red-700 text-sm transition">
                                                Check-Out
                                            </button>
                                        </form>
                                    </td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="7" class="px-6 py-8 text-center text-gray-500">
                                        Tidak ada kendaraan yang sedang parkir
                                    </td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
                <div class="px-6 py-4 border-t">
                    {{ $currentRecords->links() }}
                </div>
            </div>
        </main>
    </div>

    @if(session('success'))
        <script>
            alert('{{ session('success') }}');
        </script>
    @endif
    @if(session('error'))
        <script>
            alert('{{ session('error') }}');
        </script>
    @endif
</body>
</html>
