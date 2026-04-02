<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Dashboard Petugas - Sistem Manajemen Parkir</title>
    <script src="https://cdn.tailwindcss.com"></script>
</head>
<body class="bg-gradient-to-br from-pink-50 to-pink-100">
    <div class="min-h-screen flex flex-col">
        <!-- Header -->
        <header class="bg-pink-600 text-white p-4 shadow-lg">
            <div class="container mx-auto flex justify-between items-center">
                <div>
                    <h2 class="text-xl font-bold">🅿️ Sistem Manajemen Parkir</h2>
                    <p class="text-pink-100 text-sm">Role: Petugas | User: {{ session('user_name') }}</p>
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
                    <h1 class="text-4xl font-bold text-gray-900 mb-2">Dashboard Petugas</h1>
                    <p class="text-gray-600">Kelola kendaraan dan tempat parkir yang masuk dan keluar</p>
                </div>

                <!-- Quick Actions -->
                <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6 mb-12">
                    <!-- Park Now -->
                    <div class="bg-white rounded-lg shadow-lg p-6 hover:shadow-xl transition">
                        <div class="text-4xl mb-4">🚗</div>
                        <h3 class="text-xl font-semibold text-gray-900 mb-2">Parkir Kendaraan</h3>
                        <p class="text-gray-600 mb-4">Catat kendaraan baru yang masuk area parkir</p>
                        <a href="{{ route('parking.park-now') }}" class="inline-block bg-pink-600 text-white px-4 py-2 rounded-lg hover:bg-pink-700 transition">
                            Input Parkir →
                        </a>
                    </div>

                    <!-- Check In -->
                    <div class="bg-white rounded-lg shadow-lg p-6 hover:shadow-xl transition">
                        <div class="text-4xl mb-4">📥</div>
                        <h3 class="text-xl font-semibold text-gray-900 mb-2">Check In Kendaraan</h3>
                        <p class="text-gray-600 mb-4">Catat kendaraan yang masuk dan tempat parkir</p>
                        <a href="{{ route('parking.check-in') }}" class="inline-block bg-pink-600 text-white px-4 py-2 rounded-lg hover:bg-pink-700 transition">
                            Check In →
                        </a>
                    </div>

                    <!-- Check Out -->
                    <div class="bg-white rounded-lg shadow-lg p-6 hover:shadow-xl transition">
                        <div class="text-4xl mb-4">📤</div>
                        <h3 class="text-xl font-semibold text-gray-900 mb-2">Check Out Kendaraan</h3>
                        <p class="text-gray-600 mb-4">Catat kendaraan yang keluar dan hitung biaya</p>
                        <a href="{{ route('parking.dashboard') }}" class="inline-block bg-pink-600 text-white px-4 py-2 rounded-lg hover:bg-pink-700 transition">
                            Check Out →
                        </a>
                    </div>

                    <!-- Vehicle Management -->
                    <div class="bg-white rounded-lg shadow-lg p-6 hover:shadow-xl transition">
                        <div class="text-4xl mb-4">🚙</div>
                        <h3 class="text-xl font-semibold text-gray-900 mb-2">Data Kendaraan</h3>
                        <p class="text-gray-600 mb-4">Lihat dan kelola data kendaraan yang terdaftar</p>
                        <a href="{{ route('vehicles.index') }}" class="inline-block bg-pink-600 text-white px-4 py-2 rounded-lg hover:bg-pink-700 transition">
                            Lihat Data →
                        </a>
                    </div>

                    <!-- Parking History -->
                    <div class="bg-white rounded-lg shadow-lg p-6 hover:shadow-xl transition">
                        <div class="text-4xl mb-4">📋</div>
                        <h3 class="text-xl font-semibold text-gray-900 mb-2">Riwayat Parkir</h3>
                        <p class="text-gray-600 mb-4">Lihat riwayat parkir kendaraan dan pembayaran</p>
                        <a href="{{ route('parking.history') }}" class="inline-block bg-pink-600 text-white px-4 py-2 rounded-lg hover:bg-pink-700 transition">
                            Lihat Riwayat →
                        </a>
                    </div>

                    <!-- Parking Dashboard -->
                    <div class="bg-white rounded-lg shadow-lg p-6 hover:shadow-xl transition">
                        <div class="text-4xl mb-4">📊</div>
                        <h3 class="text-xl font-semibold text-gray-900 mb-2">Dashboard Parkir</h3>
                        <p class="text-gray-600 mb-4">Monitor status real-time tempat parkir</p>
                        <a href="{{ route('parking.dashboard') }}" class="inline-block bg-pink-600 text-white px-4 py-2 rounded-lg hover:bg-pink-700 transition">
                            Monitor →
                        </a>
                    </div>
                </div>

                <!-- Statistics Section -->
                <div class="bg-white rounded-lg shadow-lg p-8">
                    <h2 class="text-2xl font-bold text-gray-900 mb-6">Statistik Hari Ini</h2>
                    <div class="grid grid-cols-1 md:grid-cols-4 gap-6">
                        <div class="bg-pink-50 rounded-lg p-6 text-center">
                            <div class="text-4xl font-bold text-pink-600">24</div>
                            <p class="text-gray-600 mt-2">Kendaraan Masuk</p>
                        </div>
                        <div class="bg-pink-50 rounded-lg p-6 text-center">
                            <div class="text-4xl font-bold text-pink-600">18</div>
                            <p class="text-gray-600 mt-2">Kendaraan Keluar</p>
                        </div>
                        <div class="bg-pink-50 rounded-lg p-6 text-center">
                            <div class="text-4xl font-bold text-pink-600">6</div>
                            <p class="text-gray-600 mt-2">Kendaraan Parkir</p>
                        </div>
                        <div class="bg-pink-50 rounded-lg p-6 text-center">
                            <div class="text-4xl font-bold text-pink-600">Rp 450K</div>
                            <p class="text-gray-600 mt-2">Pendapatan Hari Ini</p>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</body>
</html>
