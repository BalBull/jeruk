<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Laporan & Analitik</title>
    <script src="https://cdn.tailwindcss.com"></script>
</head>
<body class="bg-gray-100">
    <div class="min-h-screen">
        <!-- Header -->
        <header class="bg-pink-600 text-white p-6">
            <div class="container mx-auto">
                <a href="{{ route('dashboard.admin') }}" class="text-pink-100 hover:text-white">← Kembali</a>
                <h1 class="text-3xl font-bold mt-2">Laporan & Analitik</h1>
            </div>
        </header>

        <!-- Main Content -->
        <main class="container mx-auto p-6">
            <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-6 mb-8">
                <div class="bg-white rounded-lg shadow p-6">
                    <div class="text-gray-500 text-sm font-medium">Total Transaksi</div>
                    <div class="text-4xl font-bold text-pink-600">{{ $totalVehicles }}</div>
                </div>
                <div class="bg-white rounded-lg shadow p-6">
                    <div class="text-gray-500 text-sm font-medium">Pendapatan Hari Ini</div>
                    <div class="text-4xl font-bold text-green-600">Rp {{ number_format($todayRevenue, 0, ',', '.') }}</div>
                </div>
                <div class="bg-white rounded-lg shadow p-6">
                    <div class="text-gray-500 text-sm font-medium">Pendapatan Bulan Ini</div>
                    <div class="text-4xl font-bold text-blue-600">Rp {{ number_format($monthRevenue, 0, ',', '.') }}</div>
                </div>
                <div class="bg-white rounded-lg shadow p-6">
                    <div class="text-gray-500 text-sm font-medium">Okupansi Tempat Parkir</div>
                    <div class="text-4xl font-bold text-purple-600">{{ round(($occupiedSpaces / $totalSpaces) * 100) }}%</div>
                </div>
            </div>

            <div class="bg-white rounded-lg shadow p-8">
                <h2 class="text-2xl font-bold mb-6">Rincian Statistik</h2>
                <div class="grid grid-cols-2 md:grid-cols-4 gap-6">
                    <div class="bg-pink-50 rounded-lg p-6 text-center">
                        <div class="text-3xl font-bold text-pink-600">{{ $totalSpaces }}</div>
                        <p class="text-gray-600 mt-2 text-sm">Total Tempat Parkir</p>
                    </div>
                    <div class="bg-red-50 rounded-lg p-6 text-center">
                        <div class="text-3xl font-bold text-red-600">{{ $occupiedSpaces }}</div>
                        <p class="text-gray-600 mt-2 text-sm">Tempat Terisi</p>
                    </div>
                    <div class="bg-green-50 rounded-lg p-6 text-center">
                        <div class="text-3xl font-bold text-green-600">{{ $totalSpaces - $occupiedSpaces }}</div>
                        <p class="text-gray-600 mt-2 text-sm">Tempat Kosong</p>
                    </div>
                    <div class="bg-blue-50 rounded-lg p-6 text-center">
                        <div class="text-3xl font-bold text-blue-600">{{ $totalVehicles }}</div>
                        <p class="text-gray-600 mt-2 text-sm">Total Kendaraan</p>
                    </div>
                </div>
            </div>
        </main>
    </div>
</body>
</html>
