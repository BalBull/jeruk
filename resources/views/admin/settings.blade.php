<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Pengaturan Sistem</title>
    <script src="https://cdn.tailwindcss.com"></script>
</head>
<body class="bg-gray-100">
    <div class="min-h-screen">
        <!-- Header -->
        <header class="bg-pink-600 text-white p-6">
            <div class="container mx-auto">
                <a href="{{ route('dashboard.admin') }}" class="text-pink-100 hover:text-white">← Kembali</a>
                <h1 class="text-3xl font-bold mt-2">Pengaturan Sistem</h1>
            </div>
        </header>

        <!-- Main Content -->
        <main class="container mx-auto p-6">
            <div class="bg-white rounded-lg shadow p-8">
                <div class="space-y-8">
                    <div>
                        <h2 class="text-2xl font-bold mb-4">Konfigurasi Sistem</h2>
                        <div class="space-y-4">
                            <div class="p-4 bg-blue-50 rounded-lg border-l-4 border-blue-500">
                                <h3 class="font-semibold text-blue-900">📋 Informasi Sistem</h3>
                                <p class="text-blue-800 text-sm mt-2">Versi: 1.0.0</p>
                                <p class="text-blue-800 text-sm">Database: Connected</p>
                                <p class="text-blue-800 text-sm">Status: Operational</p>
                            </div>
                        </div>
                    </div>

                    <div>
                        <h2 class="text-2xl font-bold mb-4">Backup & Restore</h2>
                        <div class="space-y-4">
                            <button class="bg-pink-600 text-white px-6 py-3 rounded-lg hover:bg-pink-700 transition">
                                💾 Backup Database Sekarang
                            </button>
                            <button class="bg-gray-400 text-white px-6 py-3 rounded-lg hover:bg-gray-500 transition">
                                📂 Restore from Backup
                            </button>
                        </div>
                    </div>

                    <div>
                        <h2 class="text-2xl font-bold mb-4">Logs & Debug</h2>
                        <div class="space-y-4">
                            <p class="text-gray-600">Fitur logging dan debug untuk monitoring sistem Anda.</p>
                            <button class="bg-blue-600 text-white px-6 py-3 rounded-lg hover:bg-blue-700 transition">
                                📊 View System Logs
                            </button>
                        </div>
                    </div>
                </div>
            </div>
        </main>
    </div>
</body>
</html>
