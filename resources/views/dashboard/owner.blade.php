<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Dashboard Owner - Sistem Manajemen Parkir</title>
    <script src="https://cdn.tailwindcss.com"></script>
</head>
<body class="bg-gradient-to-br from-pink-50 to-pink-100">
    <div class="min-h-screen flex flex-col">
        <!-- Header -->
        <header class="bg-pink-600 text-white p-4 shadow-lg">
            <div class="container mx-auto flex justify-between items-center">
                <div>
                    <h2 class="text-xl font-bold">🅿️ Sistem Manajemen Parkir</h2>
                    <p class="text-pink-100 text-sm">Role: Pemilik Area | User: {{ session('user_name') }}</p>
                </div>
                <form action="{{ route('logout') }}" method="POST">
                    @csrf
                    <button type="submit" class="bg-pink-700 hover:bg-pink-800 text-white px-4 py-2 rounded-lg transition">
                        🚪 Logout
                    </button>
                </form>
            </div>
        </header>

        <!-- Main Content -->
        <div class="flex-1 p-8">
            <div class="container mx-auto">
                <!-- Page Title -->
                <div class="mb-8">
                    <h1 class="text-4xl font-bold text-gray-900 mb-2">Dashboard Pemilik Area Parkir</h1>
                    <p class="text-gray-600">Monitor pendapatan, laporan, dan performa area parkir Anda</p>
                </div>

                <!-- Owner Features Grid -->
                <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6 mb-12">
                    <!-- Revenue Reports -->
                    <div class="bg-white rounded-lg shadow-lg p-6 hover:shadow-xl transition">
                        <div class="text-4xl mb-4">💰</div>
                        <h3 class="text-xl font-semibold text-gray-900 mb-2">Laporan Pendapatan</h3>
                        <p class="text-gray-600 mb-4">Lihat pendapatan harian, mingguan, dan bulanan</p>
                        <a href="{{ route('owner.revenue-report') }}" class="inline-block bg-pink-600 text-white px-4 py-2 rounded-lg hover:bg-pink-700 transition">
                            Lihat Laporan →
                        </a>
                    </div>

                    <!-- Performance -->
                    <div class="bg-white rounded-lg shadow-lg p-6 hover:shadow-xl transition">
                        <div class="text-4xl mb-4">📈</div>
                        <h3 class="text-xl font-semibold text-gray-900 mb-2">Analisis Performa</h3>
                        <p class="text-gray-600 mb-4">Analisis penggunaan tempat parkir dan efisiensi</p>
                        <a href="{{ route('owner.performance') }}" class="inline-block bg-pink-600 text-white px-4 py-2 rounded-lg hover:bg-pink-700 transition">
                            Analisis →
                        </a>
                    </div>

                    <!-- Staff Management -->
                    <div class="bg-white rounded-lg shadow-lg p-6 hover:shadow-xl transition">
                        <div class="text-4xl mb-4">👜</div>
                        <h3 class="text-xl font-semibold text-gray-900 mb-2">Manajemen Petugas</h3>
                        <p class="text-gray-600 mb-4">Kelola petugas dan monitor aktivitas mereka</p>
                        <a href="{{ route('owner.staff-management') }}" class="inline-block bg-pink-600 text-white px-4 py-2 rounded-lg hover:bg-pink-700 transition">
                            Kelola →
                        </a>
                    </div>

                    <!-- Parking Status -->
                    <div class="bg-white rounded-lg shadow-lg p-6 hover:shadow-xl transition">
                        <div class="text-4xl mb-4">🅿️</div>
                        <h3 class="text-xl font-semibold text-gray-900 mb-2">Status Area Parkir</h3>
                        <p class="text-gray-600 mb-4">Monitor status real-time tempat parkir yang tersedia</p>
                        <a href="{{ route('parking.dashboard') }}" class="inline-block bg-pink-600 text-white px-4 py-2 rounded-lg hover:bg-pink-700 transition">
                            Monitor →
                        </a>
                    </div>

                    <!-- Financial Reports -->
                    <div class="bg-white rounded-lg shadow-lg p-6 hover:shadow-xl transition">
                        <div class="text-4xl mb-4">📊</div>
                        <h3 class="text-xl font-semibold text-gray-900 mb-2">Laporan Keuangan</h3>
                        <p class="text-gray-600 mb-4">Laporan keuangan detail dan rekapitulasi bulanan</p>
                        <a href="{{ route('owner.financial-report') }}" class="inline-block bg-pink-600 text-white px-4 py-2 rounded-lg hover:bg-pink-700 transition">
                            Laporan →
                        </a>
                    </div>

                    <!-- Settings -->
                    <div class="bg-white rounded-lg shadow-lg p-6 hover:shadow-xl transition">
                        <div class="text-4xl mb-4">⚙️</div>
                        <h3 class="text-xl font-semibold text-gray-900 mb-2">Pengaturan Area</h3>
                        <p class="text-gray-600 mb-4">Atur tarif, informasi area, dan preferensi</p>
                        <a href="{{ route('owner.settings') }}" class="inline-block bg-pink-600 text-white px-4 py-2 rounded-lg hover:bg-pink-700 transition">
                            Atur →
                        </a>
                    </div>
                </div>

                <!-- Key Metrics -->
                <div class="grid grid-cols-1 md:grid-cols-2 gap-6 mb-12">
                    <!-- Monthly Revenue -->
                    <div class="bg-white rounded-lg shadow-lg p-8">
                        <h2 class="text-2xl font-bold text-gray-900 mb-6">Pendapatan Bulan Ini</h2>
                        <div class="grid grid-cols-3 gap-4">
                            <div class="bg-pink-50 rounded-lg p-6 text-center">
                                <div class="text-3xl font-bold text-pink-600">Rp 15M</div>
                                <p class="text-gray-600 mt-2 text-sm">Total Bulan Ini</p>
                            </div>
                            <div class="bg-pink-50 rounded-lg p-6 text-center">
                                <div class="text-3xl font-bold text-pink-600">Rp 500K</div>
                                <p class="text-gray-600 mt-2 text-sm">Rata-rata Harian</p>
                            </div>
                            <div class="bg-pink-50 rounded-lg p-6 text-center">
                                <div class="text-3xl font-bold text-pink-600">↑ 12%</div>
                                <p class="text-gray-600 mt-2 text-sm">Pertumbuhan</p>
                            </div>
                        </div>
                    </div>

                    <!-- Parking Performance -->
                    <div class="bg-white rounded-lg shadow-lg p-8">
                        <h2 class="text-2xl font-bold text-gray-900 mb-6">Performa Parkir</h2>
                        <div class="grid grid-cols-3 gap-4">
                            <div class="bg-pink-50 rounded-lg p-6 text-center">
                                <div class="text-3xl font-bold text-pink-600">150</div>
                                <p class="text-gray-600 mt-2 text-sm">Total Tempat</p>
                            </div>
                            <div class="bg-pink-50 rounded-lg p-6 text-center">
                                <div class="text-3xl font-bold text-pink-600">98</div>
                                <p class="text-gray-600 mt-2 text-sm">Terisi Saat Ini</p>
                            </div>
                            <div class="bg-pink-50 rounded-lg p-6 text-center">
                                <div class="text-3xl font-bold text-pink-600">65%</div>
                                <p class="text-gray-600 mt-2 text-sm">Tingkat Okupansi</p>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Recent Activity -->
                <div class="bg-white rounded-lg shadow-lg p-8">
                    <h2 class="text-2xl font-bold text-gray-900 mb-6">Aktivitas Terbaru</h2>
                    <div class="space-y-3">
                        <div class="flex justify-between items-center p-4 bg-pink-50 rounded-lg">
                            <span>12 kendaraan masuk hari ini</span>
                            <span class="text-xs text-gray-500">Hari ini</span>
                        </div>
                        <div class="flex justify-between items-center p-4 bg-pink-50 rounded-lg">
                            <span>Pendapatan hari kemarin: Rp 480K</span>
                            <span class="text-xs text-gray-500">Kemarin</span>
                        </div>
                        <div class="flex justify-between items-center p-4 bg-pink-50 rounded-lg">
                            <span>Petugas tambahan bertugas</span>
                            <span class="text-xs text-gray-500">2 jam yang lalu</span>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</body>
</html>
