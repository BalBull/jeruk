<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Laporan Pendapatan</title>
    <script src="https://cdn.tailwindcss.com"></script>
</head>
<body class="bg-gray-100">
    <div class="min-h-screen">
        <!-- Header -->
        <header class="bg-pink-600 text-white p-6">
            <div class="container mx-auto">
                <a href="{{ route('dashboard.owner') }}" class="text-pink-100 hover:text-white">← Kembali</a>
                <h1 class="text-3xl font-bold mt-2">Laporan Pendapatan</h1>
            </div>
        </header>

        <!-- Main Content -->
        <main class="container mx-auto p-6">
            <div class="grid grid-cols-1 md:grid-cols-3 gap-6 mb-8">
                <div class="bg-white rounded-lg shadow p-6">
                    <div class="text-gray-500 text-sm font-medium">Pendapatan Hari Ini</div>
                    <div class="text-4xl font-bold text-green-600">Rp {{ number_format($todayRevenue, 0, ',', '.') }}</div>
                </div>
                <div class="bg-white rounded-lg shadow p-6">
                    <div class="text-gray-500 text-sm font-medium">Pendapatan Minggu Ini</div>
                    <div class="text-4xl font-bold text-blue-600">Rp {{ number_format($weekRevenue, 0, ',', '.') }}</div>
                </div>
                <div class="bg-white rounded-lg shadow p-6">
                    <div class="text-gray-500 text-sm font-medium">Pendapatan Bulan Ini</div>
                    <div class="text-4xl font-bold text-purple-600">Rp {{ number_format($monthRevenue, 0, ',', '.') }}</div>
                </div>
            </div>

            <div class="bg-white rounded-lg shadow p-8">
                <h2 class="text-2xl font-bold mb-6">Transaksi Terbaru</h2>

                @if($records->count() > 0)
                    <div class="overflow-x-auto">
                        <table class="w-full">
                            <thead class="bg-gray-100 border-b">
                                <tr>
                                    <th class="px-6 py-3 text-left font-semibold">Plat Nomor</th>
                                    <th class="px-6 py-3 text-left font-semibold">Tempat Parkir</th>
                                    <th class="px-6 py-3 text-left font-semibold">Jam Masuk</th>
                                    <th class="px-6 py-3 text-left font-semibold">Jam Keluar</th>
                                    <th class="px-6 py-3 text-left font-semibold">Biaya</th>
                                </tr>
                            </thead>
                            <tbody>
                                @foreach($records as $record)
                                    <tr class="border-b hover:bg-gray-50">
                                        <td class="px-6 py-3 font-semibold">{{ $record->vehicle->license_plate ?? '-' }}</td>
                                        <td class="px-6 py-3">{{ $record->parkingSpace->space_number ?? '-' }}</td>
                                        <td class="px-6 py-3">{{ $record->check_in->format('d-m-Y H:i') }}</td>
                                        <td class="px-6 py-3">
                                            @if($record->check_out)
                                                {{ $record->check_out->format('d-m-Y H:i') }}
                                            @else
                                                <span class="text-orange-600 font-semibold">Masih Parkir</span>
                                            @endif
                                        </td>
                                        <td class="px-6 py-3 font-semibold text-green-600">
                                            @if($record->total_cost)
                                                Rp {{ number_format($record->total_cost, 0, ',', '.') }}
                                            @else
                                                -
                                            @endif
                                        </td>
                                    </tr>
                                @endforeach
                            </tbody>
                        </table>
                    </div>

                    <div class="mt-8">
                        {{ $records->links() }}
                    </div>
                @else
                    <p class="text-gray-600 text-center py-8">Belum ada transaksi</p>
                @endif
            </div>
        </main>
    </div>
</body>
</html>
