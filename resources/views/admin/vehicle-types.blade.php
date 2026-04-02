<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Manajemen Tipe Kendaraan</title>
    <script src="https://cdn.tailwindcss.com"></script>
</head>
<body class="bg-gray-100">
    <div class="min-h-screen">
        <!-- Header -->
        <header class="bg-pink-600 text-white p-6">
            <div class="container mx-auto">
                <a href="{{ route('dashboard.admin') }}" class="text-pink-100 hover:text-white">← Kembali</a>
                <h1 class="text-3xl font-bold mt-2">Manajemen Tipe Kendaraan</h1>
            </div>
        </header>

        <!-- Main Content -->
        <main class="container mx-auto p-6">
            <div class="bg-white rounded-lg shadow p-8">
                <div class="mb-6">
                    <h2 class="text-2xl font-bold mb-4">Tipe Kendaraan Tersedia</h2>
                </div>

                @if($vehicleTypes->count() > 0)
                    <div class="overflow-x-auto">
                        <table class="w-full">
                            <thead class="bg-gray-100 border-b">
                                <tr>
                                    <th class="px-6 py-3 text-left font-semibold">Nama Tipe</th>
                                    <th class="px-6 py-3 text-left font-semibold">Tarif/Jam</th>
                                    <th class="px-6 py-3 text-left font-semibold">Tarif Harian</th>
                                </tr>
                            </thead>
                            <tbody>
                                @foreach($vehicleTypes as $type)
                                    <tr class="border-b hover:bg-gray-50">
                                        <td class="px-6 py-3">{{ $type->name }}</td>
                                        <td class="px-6 py-3">Rp {{ number_format($type->hourly_rate, 0, ',', '.') }}</td>
                                        <td class="px-6 py-3">Rp {{ number_format($type->daily_rate, 0, ',', '.') }}</td>
                                    </tr>
                                @endforeach
                            </tbody>
                        </table>
                    </div>
                @else
                    <p class="text-gray-600 text-center py-8">Belum ada tipe kendaraan</p>
                @endif
            </div>
        </main>
    </div>
</body>
</html>
