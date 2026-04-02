<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Selamat Datang - Sistem Manajemen Parkir</title>
    <script src="https://cdn.tailwindcss.com"></script>
</head>
<body class="bg-gradient-to-br from-pink-50 to-pink-100">
    <div class="min-h-screen flex flex-col">
        <!-- Header -->
        <header class="bg-pink-600 text-white p-4 shadow-lg">
            <div class="container mx-auto flex justify-between items-center">
                <div>
                    <h2 class="text-xl font-bold">🅿️ Sistem Manajemen Parkir</h2>
                    <p class="text-pink-100 text-sm">User: {{ session('user_name') }} | Role: {{ ucfirst(session('user_role')) }}</p>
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
        <div class="flex-1 flex items-center justify-center p-8">
            <div class="text-center max-w-2xl">
                <!-- Logo -->
                <div class="mb-8">
                    <div class="inline-block bg-pink-600 text-white px-8 py-4 rounded-full text-4xl font-bold mb-4">
                        🅿️ PARKIR
                    </div>
                    <h1 class="text-5xl font-bold text-gray-900 mb-2">Sistem Manajemen Parkir</h1>
                    <p class="text-xl text-gray-600">Selamat datang, {{ session('user_name') }}!</p>
                </div>

                <!-- Role-Based Message -->
                <div class="mb-12 p-6 bg-white rounded-lg shadow-lg">
                    @if (session('user_role') === 'admin')
                        <p class="text-gray-700 mb-4">Sebagai Admin, Anda memiliki akses penuh untuk mengelola sistem parkir termasuk user, tipe kendaraan, dan laporan.</p>
                        <a href="{{ route('dashboard.admin') }}" class="inline-block bg-pink-600 text-white px-6 py-3 rounded-lg hover:bg-pink-700 transition font-semibold">
                            → Buka Dashboard Admin
                        </a>
                    @elseif (session('user_role') === 'petugas')
                        <p class="text-gray-700 mb-4">Sebagai Petugas, Anda dapat melakukan parkir kendaraan, check-in, check-out, dan melihat riwayat parkir.</p>
                        <a href="{{ route('dashboard.petugas') }}" class="inline-block bg-pink-600 text-white px-6 py-3 rounded-lg hover:bg-pink-700 transition font-semibold">
                            → Buka Dashboard Petugas
                        </a>
                    @elseif (session('user_role') === 'owner')
                        <p class="text-gray-700 mb-4">Sebagai Pemilik Area, Anda dapat memantau pendapatan, performa, dan laporan keuangan area parkir Anda.</p>
                        <a href="{{ route('dashboard.owner') }}" class="inline-block bg-pink-600 text-white px-6 py-3 rounded-lg hover:bg-pink-700 transition font-semibold">
                            → Buka Dashboard Pemilik
                        </a>
                    @endif
                </div>

                <!-- Quick Links -->
                <div class="bg-white rounded-lg shadow-lg p-8 mb-8">
                    <h2 class="text-2xl font-bold text-gray-900 mb-6">Akses Cepat</h2>
                    <div class="grid grid-cols-1 md:grid-cols-3 gap-4">
                        @if (session('user_role') === 'petugas' || session('user_role') === 'owner')
                            <a href="{{ route('parking.dashboard') }}" class="p-4 bg-pink-50 hover:bg-pink-100 rounded-lg transition cursor-pointer">
                                <div class="text-3xl mb-2">📊</div>
                                <p class="font-semibold text-gray-900">Dashboard Parkir</p>
                            </a>
                            <a href="{{ route('parking.park-now') }}" class="p-4 bg-pink-50 hover:bg-pink-100 rounded-lg transition cursor-pointer">
                                <div class="text-3xl mb-2">🚗</div>
                                <p class="font-semibold text-gray-900">Parkir Sekarang</p>
                            </a>
                            <a href="{{ route('vehicles.index') }}" class="p-4 bg-pink-50 hover:bg-pink-100 rounded-lg transition cursor-pointer">
                                <div class="text-3xl mb-2">🚙</div>
                                <p class="font-semibold text-gray-900">Data Kendaraan</p>
                            </a>
                        @endif
                    </div>
                </div>

                <!-- Footer -->
                <div class="text-gray-600 text-sm">
                    <p>Aplikasi Manajemen Parkir &copy; 2026</p>
                </div>
            </div>
        </div>
    </div>
</body>
</html>
