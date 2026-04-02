<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Check-In Kendaraan</title>
    <script src="https://cdn.tailwindcss.com"></script>
</head>
<body class="bg-gray-100">
    <div class="min-h-screen">
        <!-- Header -->
        <header class="bg-pink-600 text-white p-6">
            <div class="container mx-auto">
                <a href="{{ route('parking.dashboard') }}" class="text-pink-100 hover:text-white">← Kembali</a>
                <h1 class="text-3xl font-bold mt-2">Check-In Kendaraan</h1>
            </div>
        </header>

        <!-- Main Content -->
        <main class="container mx-auto p-6">
            <div class="max-w-2xl mx-auto bg-white rounded-lg shadow p-8">
                <form action="{{ route('parking.store-check-in') }}" method="POST">
                    @csrf

                    <!-- Vehicle Selection -->
                    <div class="mb-6">
                        <label for="vehicle_id" class="block text-sm font-semibold text-gray-700 mb-2">Pilih Kendaraan</label>
                        <select id="vehicle_id" name="vehicle_id" required class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-pink-500 focus:border-transparent">
                            <option value="">-- Pilih Kendaraan --</option>
                            @foreach($vehicles as $vehicle)
                                <option value="{{ $vehicle->id }}">
                                    {{ $vehicle->license_plate }} - {{ $vehicle->vehicleType->name }} ({{ $vehicle->owner_name }})
                                </option>
                            @endforeach
                        </select>
                        @error('vehicle_id')
                            <span class="text-red-500 text-sm mt-1">{{ $message }}</span>
                        @enderror
                    </div>

                    <!-- Parking Space Selection -->
                    <div class="mb-6">
                        <label for="parking_space_id" class="block text-sm font-semibold text-gray-700 mb-2">Pilih Tempat Parkir (Tersedia)</label>
                        <select id="parking_space_id" name="parking_space_id" required class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-pink-500 focus:border-transparent">
                            <option value="">-- Pilih Tempat Parkir --</option>
                            @foreach($parkingSpaces as $space)
                                <option value="{{ $space->id }}">{{ $space->space_number }}</option>
                            @endforeach
                        </select>
                        @error('parking_space_id')
                            <span class="text-red-500 text-sm mt-1">{{ $message }}</span>
                        @enderror
                    </div>

                    <div class="flex gap-4">
                        <button type="submit" class="flex-1 bg-green-600 text-white px-6 py-3 rounded-lg hover:bg-green-700 transition font-semibold">
                            ✓ Check-In
                        </button>
                        <a href="{{ route('parking.dashboard') }}" class="flex-1 bg-gray-400 text-white px-6 py-3 rounded-lg hover:bg-gray-500 transition font-semibold text-center">
                            Batal
                        </a>
                    </div>
                </form>
            </div>

            <!-- Available Spaces Info -->
            <div class="mt-8 bg-white rounded-lg shadow p-6">
                <h2 class="text-xl font-bold mb-4">Tempat Parkir Tersedia: {{ $parkingSpaces->count() }}</h2>
                <div class="grid grid-cols-4 md:grid-cols-8 gap-2">
                    @foreach($parkingSpaces as $space)
                        <div class="aspect-square flex items-center justify-center bg-green-100 border-2 border-green-500 rounded text-center font-semibold text-green-700">
                            {{ $space->space_number }}
                        </div>
                    @endforeach
                </div>
            </div>
        </main>
    </div>

    @if(session('error'))
        <script>
            alert('{{ session('error') }}');
        </script>
    @endif
</body>
</html>
