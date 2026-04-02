<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Pengaturan Area</title>
    <script src="https://cdn.tailwindcss.com"></script>
</head>
<body class="bg-gray-100">
    <div class="min-h-screen">
        <!-- Header -->
        <header class="bg-pink-600 text-white p-6">
            <div class="container mx-auto">
                <a href="{{ route('dashboard.owner') }}" class="text-pink-100 hover:text-white">← Kembali</a>
                <h1 class="text-3xl font-bold mt-2">Pengaturan Area Parkir</h1>
            </div>
        </header>

        <!-- Main Content -->
        <main class="container mx-auto p-6">
            <div class="bg-white rounded-lg shadow p-8">
                <div class="space-y-8">
                    <div>
                        <h2 class="text-2xl font-bold mb-4">Informasi Area</h2>
                        <form class="space-y-4">
                            <div>
                                <label class="block text-sm font-semibold text-gray-700 mb-2">Nama Area Parkir</label>
                                <input type="text" class="w-full px-4 py-2 border border-gray-300 rounded-lg" placeholder="Nama area parkir" />
                            </div>
                            <div>
                                <label class="block text-sm font-semibold text-gray-700 mb-2">Lokasi</label>
                                <input type="text" class="w-full px-4 py-2 border border-gray-300 rounded-lg" placeholder="Lokasi area parkir" />
                            </div>
                            <button type="button" class="bg-pink-600 text-white px-6 py-2 rounded-lg hover:bg-pink-700 transition">
                                💾 Simpan Perubahan
                            </button>
                        </form>
                    </div>

                    <div>
                        <h2 class="text-2xl font-bold mb-4">Pengaturan Tarif</h2>
                        <div class="space-y-4">
                            <p class="text-gray-600">Kelola tarif parkir untuk berbagai tipe kendaraan.</p>
                            <button class="bg-blue-600 text-white px-6 py-3 rounded-lg hover:bg-blue-700 transition">
                                📊 Kelola Tarif
                            </button>
                        </div>
                    </div>

                    <div>
                        <h2 class="text-2xl font-bold mb-4">Notifikasi</h2>
                        <div class="space-y-3">
                            <label class="flex items-center">
                                <input type="checkbox" class="rounded" checked>
                                <span class="ml-2">Notifikasi email untuk transaksi</span>
                            </label>
                            <label class="flex items-center">
                                <input type="checkbox" class="rounded" checked>
                                <span class="ml-2">Alert ketika kapasitas penuh</span>
                            </label>
                            <label class="flex items-center">
                                <input type="checkbox" class="rounded">
                                <span class="ml-2">Laporan harian otomatis</span>
                            </label>
                        </div>
                    </div>
                </div>
            </div>
        </main>
    </div>
</body>
</html>
