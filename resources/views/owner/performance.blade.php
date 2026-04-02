<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Analisis Performa</title>
    <script src="https://cdn.tailwindcss.com"></script>
</head>
<body class="bg-gray-100">
    <div class="min-h-screen">
        <!-- Header -->
        <header class="bg-pink-600 text-white p-6">
            <div class="container mx-auto">
                <a href="{{ route('dashboard.owner') }}" class="text-pink-100 hover:text-white">← Kembali</a>
                <h1 class="text-3xl font-bold mt-2">Analisis Performa</h1>
            </div>
        </header>

        <!-- Main Content -->
        <main class="container mx-auto p-6">
            <div class="grid grid-cols-1 md:grid-cols-4 gap-6 mb-8">
                <div class="bg-white rounded-lg shadow p-6">
                    <div class="text-gray-500 text-sm font-medium">Total Tempat Parkir</div>
                    <div class="text-4xl font-bold text-pink-600">{{ $totalSpaces }}</div>
                </div>
                <div class="bg-white rounded-lg shadow p-6">
                    <div class="text-gray-500 text-sm font-medium">Tempat Terisi</div>
                    <div class="text-4xl font-bold text-red-600">{{ $occupiedSpaces }}</div>
                </div>
                <div class="bg-white rounded-lg shadow p-6">
                    <div class="text-gray-500 text-sm font-medium">Tempat Kosong</div>
                    <div class="text-4xl font-bold text-green-600">{{ $availableSpaces }}</div>
                </div>
                <div class="bg-white rounded-lg shadow p-6">
                    <div class="text-gray-500 text-sm font-medium">Tingkat Okupansi</div>
                    <div class="text-4xl font-bold text-purple-600">{{ round($occupancyRate) }}%</div>
                </div>
            </div>

            <div class="grid grid-cols-1 md:grid-cols-2 gap-6 mb-8">
                <div class="bg-white rounded-lg shadow p-8">
                    <h2 class="text-2xl font-bold mb-6">Statistik Kendaraan</h2>
                    <div class="space-y-4">
                        <div class="flex justify-between items-center p-4 bg-blue-50 rounded-lg">
                            <span class="font-semibold">Total Kendaraan Parkir</span>
                            <span class="text-2xl font-bold text-blue-600">{{ $totalVehicles }}</span>
                        </div>
                        <div class="flex justify-between items-center p-4 bg-green-50 rounded-lg">
                            <span class="font-semibold">Kendaraan Hari Ini</span>
                            <span class="text-2xl font-bold text-green-600">{{ $todayVehicles }}</span>
                        </div>
                    </div>
                </div>

                <div class="bg-white rounded-lg shadow p-8">
                    <h2 class="text-2xl font-bold mb-6">Status Area Parkir</h2>
                    <div class="space-y-4">
                        <div class="flex justify-between items-center p-4 bg-pink-50 rounded-lg">
                            <span class="font-semibold">Kapasitas Terpakai</span>
                            <div class="w-32 bg-gray-200 rounded-full h-4">
                                <div class="bg-pink-600 h-4 rounded-full" style="width: {{ $occupancyRate }}%"></div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </main>
    </div>
</body>
</html>
