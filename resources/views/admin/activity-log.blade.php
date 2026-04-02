<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Log Aktivitas</title>
    <script src="https://cdn.tailwindcss.com"></script>
</head>
<body class="bg-gray-100">
    <div class="min-h-screen">
        <!-- Header -->
        <header class="bg-pink-600 text-white p-6">
            <div class="container mx-auto">
                <a href="{{ route('dashboard.admin') }}" class="text-pink-100 hover:text-white">← Kembali</a>
                <h1 class="text-3xl font-bold mt-2">Log Aktivitas Sistem</h1>
            </div>
        </header>

        <!-- Main Content -->
        <main class="container mx-auto p-6">
            <div class="bg-white rounded-lg shadow p-8">
                <div class="mb-6">
                    <h2 class="text-2xl font-bold mb-4">Aktivitas Parkir Terbaru</h2>
                </div>

                @if($logs->count() > 0)
                    <div class="space-y-4">
                        @foreach($logs as $log)
                            <div class="p-4 border-l-4 border-pink-500 bg-pink-50 rounded">
                                <div class="flex justify-between items-start">
                                    <div>
                                        <p class="font-semibold text-gray-900">
                                            {{ $log->vehicle->license_plate ?? 'Unknown' }} - 
                                            @if($log->check_out)
                                                Check-out (Rp {{ number_format($log->total_cost, 0, ',', '.') }})
                                            @else
                                                Check-in - {{ $log->parkingSpace->space_number ?? 'Unknown' }}
                                            @endif
                                        </p>
                                        <p class="text-sm text-gray-600 mt-1">
                                            Check-in: {{ $log->check_in->format('d-m-Y H:i') }}
                                            @if($log->check_out)
                                                | Check-out: {{ $log->check_out->format('d-m-Y H:i') }}
                                            @endif
                                        </p>
                                    </div>
                                    <span class="text-xs text-gray-500">{{ $log->created_at->diffForHumans() }}</span>
                                </div>
                            </div>
                        @endforeach
                    </div>

                    <div class="mt-8">
                        {{ $logs->links() }}
                    </div>
                @else
                    <p class="text-gray-600 text-center py-8">Belum ada aktivitas</p>
                @endif
            </div>
        </main>
    </div>
</body>
</html>
