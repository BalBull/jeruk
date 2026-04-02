<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login - Sistem Manajemen Parkir</title>
    <script src="https://cdn.tailwindcss.com"></script>
</head>
<body class="bg-gradient-to-br from-pink-500 to-pink-600">
    <div class="min-h-screen flex items-center justify-center p-4">
        <div class="w-full max-w-md bg-white rounded-lg shadow-2xl p-8">
            <!-- Logo -->
            <div class="text-center mb-8">
                <div class="inline-block bg-pink-600 text-white px-6 py-3 rounded-full text-3xl font-bold mb-4">
                    🅿️ PARKIR
                </div>
                <h1 class="text-2xl font-bold text-gray-900">Sistem Manajemen Parkir</h1>
                <p class="text-gray-600 mt-2">Silakan login untuk melanjutkan</p>
            </div>

            <!-- Error/Success Messages -->
            @if(session('error'))
                <div class="mb-6 p-4 bg-red-100 border-l-4 border-red-600 text-red-700 rounded">
                    <div class="flex items-center">
                        <span class="text-2xl mr-3">❌</span>
                        <p>{{ session('error') }}</p>
                    </div>
                </div>
            @endif

            @if(session('success'))
                <div class="mb-6 p-4 bg-green-100 border-l-4 border-green-600 text-green-700 rounded">
                    <div class="flex items-center">
                        <span class="text-2xl mr-3">✅</span>
                        <p>{{ session('success') }}</p>
                    </div>
                </div>
            @endif

            <!-- Login Form -->
            <form action="{{ route('login') }}" method="POST">
                @csrf

                <!-- Phone Number -->
                <div class="mb-6">
                    <label for="phone" class="block text-sm font-semibold text-gray-700 mb-2">Nomor Telepon</label>
                    <input 
                        type="text" 
                        id="phone" 
                        name="phone" 
                        required 
                        class="w-full px-4 py-3 border-2 border-gray-300 rounded-lg focus:ring-2 focus:ring-pink-500 focus:border-pink-500 focus:outline-none transition"
                        placeholder="Contoh: 1234567890"
                        value="{{ old('phone') }}"
                    >
                    @error('phone')
                        <span class="text-red-500 text-sm mt-1">{{ $message }}</span>
                    @enderror
                </div>

                <!-- Password -->
                <div class="mb-6">
                    <label for="password" class="block text-sm font-semibold text-gray-700 mb-2">Password</label>
                    <input 
                        type="password" 
                        id="password" 
                        name="password" 
                        required 
                        class="w-full px-4 py-3 border-2 border-gray-300 rounded-lg focus:ring-2 focus:ring-pink-500 focus:border-pink-500 focus:outline-none transition"
                        placeholder="Masukkan password"
                    >
                    @error('password')
                        <span class="text-red-500 text-sm mt-1">{{ $message }}</span>
                    @enderror
                </div>

                <!-- Login Button -->
                <button 
                    type="submit" 
                    class="w-full bg-gradient-to-r from-pink-500 to-pink-600 text-white font-semibold py-3 rounded-lg hover:from-pink-600 hover:to-pink-700 transition shadow-lg"
                >
                    🔓 Login
                </button>
            </form>

            <!-- Info Box - Demo Credentials -->
            <div class="mt-8 p-4 bg-blue-50 border-l-4 border-blue-600 rounded">
                <h3 class="font-semibold text-blue-900 mb-3">📋 Akun Demo untuk Testing:</h3>
                <div class="space-y-2 text-sm text-blue-800">
                    <div class="p-2 bg-white rounded">
                        <p class="font-semibold">👨‍💼 Admin:</p>
                        <p>No. Telp: 083800798705</p>
                        <p>Password: ibalaja</p>
                    </div>
                    <div class="p-2 bg-white rounded">
                        <p class="font-semibold">👷 Petugas Parkir:</p>
                        <p>No. Telp: 082111111111</p>
                        <p>Password: petugas123</p>
                    </div>
                    <div class="p-2 bg-white rounded">
                        <p class="font-semibold">🏢 Pemilik Area Parkir:</p>
                        <p>No. Telp: 081222222222</p>
                        <p>Password: owner123</p>
                    </div>
                </div>
            </div>
