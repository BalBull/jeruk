<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Manajemen Pengguna</title>
    <script src="https://cdn.tailwindcss.com"></script>
</head>
<body class="bg-gray-100">
    <div class="min-h-screen">
        <!-- Header -->
        <header class="bg-pink-600 text-white p-6">
            <div class="container mx-auto">
                <a href="{{ route('dashboard.admin') }}" class="text-pink-100 hover:text-white">← Kembali</a>
                <h1 class="text-3xl font-bold mt-2">Manajemen Pengguna</h1>
            </div>
        </header>

        <!-- Main Content -->
        <main class="container mx-auto p-6">
            <div class="bg-white rounded-lg shadow p-8">
                <div class="mb-6">
                    <h2 class="text-2xl font-bold mb-4">Daftar Pengguna</h2>
                </div>

                @if($users->count() > 0)
                    <div class="overflow-x-auto">
                        <table class="w-full">
                            <thead class="bg-gray-100 border-b">
                                <tr>
                                    <th class="px-6 py-3 text-left font-semibold">Nama</th>
                                    <th class="px-6 py-3 text-left font-semibold">Nomor Telepon</th>
                                    <th class="px-6 py-3 text-left font-semibold">Role</th>
                                    <th class="px-6 py-3 text-left font-semibold">Dibuat</th>
                                </tr>
                            </thead>
                            <tbody>
                                @foreach($users as $user)
                                    <tr class="border-b hover:bg-gray-50">
                                        <td class="px-6 py-3">{{ $user->name }}</td>
                                        <td class="px-6 py-3">{{ $user->phone }}</td>
                                        <td class="px-6 py-3">
                                            <span class="px-3 py-1 rounded-full text-sm font-semibold 
                                                @if($user->role == 'admin') bg-purple-100 text-purple-700
                                                @elseif($user->role == 'petugas') bg-blue-100 text-blue-700
                                                @else bg-green-100 text-green-700 @endif">
                                                {{ ucfirst($user->role) }}
                                            </span>
                                        </td>
                                        <td class="px-6 py-3">{{ $user->created_at->format('d-m-Y') }}</td>
                                    </tr>
                                @endforeach
                            </tbody>
                        </table>
                    </div>
                @else
                    <p class="text-gray-600 text-center py-8">Belum ada pengguna</p>
                @endif
            </div>
        </main>
    </div>
</body>
</html>
