<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Manajemen Tempat Parkir</title>
    <script src="https://cdn.tailwindcss.com"></script>
</head>
<body class="bg-gray-100">
    <div class="min-h-screen">
        <!-- Header -->
        <header class="bg-pink-600 text-white p-6">
            <div class="container mx-auto">
                <a href="{{ route('dashboard.admin') }}" class="text-pink-100 hover:text-white">← Kembali</a>
                <h1 class="text-3xl font-bold mt-2">Manajemen Tempat Parkir</h1>
            </div>
        </header>

        <!-- Main Content -->
        <main class="container mx-auto p-6">
            <div class="bg-white rounded-lg shadow p-8">
                <div class="mb-6">
                    <h2 class="text-2xl font-bold mb-4">Status Tempat Parkir</h2>
                    <div class="grid grid-cols-3 gap-4 mb-8">
                        <div class="bg-pink-50 rounded-lg p-6 text-center">
                            <div class="text-4xl font-bold text-pink-600">{{ $parkingSpaces->count() }}</div>
                            <p class="text-gray-600 mt-2">Total Tempat</p>
                        </div>
                        <div class="bg-green-50 rounded-lg p-6 text-center">
                            <div class="text-4xl font-bold text-green-600">{{ $parkingSpaces->where('is_occupied', false)->count() }}</div>
                            <p class="text-gray-600 mt-2">Kosong</p>
                        </div>
                        <div class="bg-red-50 rounded-lg p-6 text-center">
                            <div class="text-4xl font-bold text-red-600">{{ $parkingSpaces->where('is_occupied', true)->count() }}</div>
                            <p class="text-gray-600 mt-2">Terisi</p>
                        </div>
                    </div>
                </div>

                <div class="grid grid-cols-5 sm:grid-cols-6 md:grid-cols-8 lg:grid-cols-10 gap-2">
                    @foreach($parkingSpaces as $space)
                        <div class="aspect-square flex items-center justify-center rounded text-center font-semibold text-sm cursor-pointer transition transform hover:scale-105 @if($space->is_occupied) bg-red-100 border-2 border-red-500 text-red-700 @else bg-green-100 border-2 border-green-500 text-green-700 @endif">
                            {{ $space->space_number }}
                        </div>
                    @endforeach
                </div>
            </div>
        </main>
    </div>
</body>
</html>
