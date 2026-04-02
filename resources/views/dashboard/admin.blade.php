<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Dashboard Admin - Sistem Manajemen Parkir</title>
    <script src="https://cdn.tailwindcss.com"></script>
</head>
<body class="bg-gradient-to-br from-pink-50 to-pink-100">
    <div class="min-h-screen flex flex-col">
        <!-- Header -->
        <header class="bg-pink-600 text-white p-4 shadow-lg">
            <div class="container mx-auto flex justify-between items-center">
                <div>
                    <h2 class="text-xl font-bold">🅿️ Sistem Manajemen Parkir</h2>
                    <p class="text-pink-100 text-sm">Role: Admin | User: {{ session('user_name') }}</p>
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
                    <h1 class="text-4xl font-bold text-gray-900 mb-2">Dashboard Admin</h1>
                    <p class="text-gray-600">Kelola seluruh sistem parkir dan pengguna</p>
                </div>

                <!-- Admin Features Grid -->
                <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6 mb-12">
                    <!-- Vehicle Types Management -->
                    <div class="bg-white rounded-lg shadow-lg p-6 hover:shadow-xl transition">
                        <div class="text-4xl mb-4">🏷️</div>
                        <h3 class="text-xl font-semibold text-gray-900 mb-2">Manajemen Tipe Kendaraan</h3>
                        <p class="text-gray-600 mb-4">Kelola jenis kendaraan, tarif per jam, dan tarif harian</p>
                        <a href="{{ route('admin.vehicle-types') }}" class="inline-block bg-pink-600 text-white px-4 py-2 rounded-lg hover:bg-pink-700 transition">
                            Kelola →
                        </a>
                    </div>

                    <!-- Parking Spaces Management -->
                    <div class="bg-white rounded-lg shadow-lg p-6 hover:shadow-xl transition">
                        <div class="text-4xl mb-4">🅿️</div>
                        <h3 class="text-xl font-semibold text-gray-900 mb-2">Manajemen Tempat Parkir</h3>
                        <p class="text-gray-600 mb-4">Atur dan monitor semua tempat parkir yang tersedia</p>
                        <a href="{{ route('admin.parking-spaces') }}" class="inline-block bg-pink-600 text-white px-4 py-2 rounded-lg hover:bg-pink-700 transition">
                            Kelola →
                        </a>
                    </div>

                    <!-- User Management -->
                    <div class="bg-white rounded-lg shadow-lg p-6 hover:shadow-xl transition">
                        <div class="text-4xl mb-4">👥</div>
                        <h3 class="text-xl font-semibold text-gray-900 mb-2">Manajemen Pengguna</h3>
                        <p class="text-gray-600 mb-4">Kelola akun petugas dan pemilik area parkir</p>
                        <a href="{{ route('admin.users') }}" class="inline-block bg-pink-600 text-white px-4 py-2 rounded-lg hover:bg-pink-700 transition">
                            Kelola →
                        </a>
                    </div>

                    <!-- Reports & Analytics -->
                    <div class="bg-white rounded-lg shadow-lg p-6 hover:shadow-xl transition">
                        <div class="text-4xl mb-4">📊</div>
                        <h3 class="text-xl font-semibold text-gray-900 mb-2">Laporan & Analitik</h3>
                        <p class="text-gray-600 mb-4">Lihat laporan pendapatan, penggunaan, dan statistik</p>
                        <a href="{{ route('admin.reports') }}" class="inline-block bg-pink-600 text-white px-4 py-2 rounded-lg hover:bg-pink-700 transition">
                            Lihat →
                        </a>
                    </div>

                    <!-- System Settings -->
                    <div class="bg-white rounded-lg shadow-lg p-6 hover:shadow-xl transition">
                        <div class="text-4xl mb-4">⚙️</div>
                        <h3 class="text-xl font-semibold text-gray-900 mb-2">Pengaturan Sistem</h3>
                        <p class="text-gray-600 mb-4">Konfigurasi sistem, backup data, dan lainnya</p>
                        <a href="{{ route('admin.settings') }}" class="inline-block bg-pink-600 text-white px-4 py-2 rounded-lg hover:bg-pink-700 transition">
                            Atur →
                        </a>
                    </div>

                    <!-- Activity Log -->
                    <div class="bg-white rounded-lg shadow-lg p-6 hover:shadow-xl transition">
                        <div class="text-4xl mb-4">📝</div>
                        <h3 class="text-xl font-semibold text-gray-900 mb-2">Log Aktivitas</h3>
                        <p class="text-gray-600 mb-4">Monitor log aktivitas sistem dan keamanan</p>
                        <a href="{{ route('admin.activity-log') }}" class="inline-block bg-pink-600 text-white px-4 py-2 rounded-lg hover:bg-pink-700 transition">
                            Lihat →
                        </a>
                    </div>
                </div>

                <!-- Statistics Section -->
                <div class="bg-white rounded-lg shadow-lg p-8">
                    <h2 class="text-2xl font-bold text-gray-900 mb-6">Statistik Sistem</h2>
                    <div class="grid grid-cols-1 md:grid-cols-4 gap-6">
                        <div class="bg-pink-50 rounded-lg p-6 text-center">
                            <div class="text-4xl font-bold text-pink-600">12</div>
                            <p class="text-gray-600 mt-2">Total Petugas</p>
                        </div>
                        <div class="bg-pink-50 rounded-lg p-6 text-center">
                            <div class="text-4xl font-bold text-pink-600">5</div>
                            <p class="text-gray-600 mt-2">Total Area Parkir</p>
                        </div>
                        <div class="bg-pink-50 rounded-lg p-6 text-center">
                            <div class="text-4xl font-bold text-pink-600">150</div>
                            <p class="text-gray-600 mt-2">Total Tempat Parkir</p>
                        </div>
                        <div class="bg-pink-50 rounded-lg p-6 text-center">
                            <div class="text-4xl font-bold text-pink-600">Rp 5M+</div>
                            <p class="text-gray-600 mt-2">Total Pendapatan</p>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</body>
</html>
