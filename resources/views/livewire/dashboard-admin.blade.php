<div class="min-h-screen bg-gray-50 py-12 px-4 sm:px-6 lg:px-8">
    <div class="max-w-7xl mx-auto">
        <!-- Header -->
        <div class="bg-white overflow-hidden shadow-lg rounded-2xl p-6 mb-8">
            <h1 class="text-3xl font-extrabold text-gray-900">Dashboard Super Admin</h1>
            <p class="mt-2 text-sm text-gray-500">Kelola seluruh data master aplikasi Barbershop.</p>
        </div>

        <!-- Ringkasan Statistik -->
        <div class="grid grid-cols-1 md:grid-cols-2 gap-6 mb-8">
            <div class="bg-indigo-600 text-white p-6 rounded-2xl shadow-lg">
                <h2 class="text-lg font-medium">Total Mitra Terdaftar</h2>
                <p class="text-4xl font-bold mt-2">{{ $mitras->count() }}</p>
            </div>
            <div class="bg-gray-800 text-white p-6 rounded-2xl shadow-lg">
                <h2 class="text-lg font-medium">Total Pengguna (Semua Role)</h2>
                <p class="text-4xl font-bold mt-2">{{ $totalUsers }}</p>
            </div>
        </div>

        <!-- Tabel Daftar Mitra -->
        <div class="bg-white p-6 rounded-2xl shadow border border-gray-100">
            <h2 class="text-xl font-bold mb-4">Daftar Mitra / Barbershop</h2>
            <div class="overflow-x-auto">
                <table class="w-full text-left border-collapse">
                    <thead>
                        <tr class="border-b bg-gray-50">
                            <th class="py-3 px-4 font-semibold text-gray-700">Nama Barbershop</th>
                            <th class="py-3 px-4 font-semibold text-gray-700">Pemilik</th>
                            <th class="py-3 px-4 font-semibold text-gray-700">Alamat</th>
                            <th class="py-3 px-4 font-semibold text-gray-700">Status</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($mitras as $mitra)
                            <tr class="border-b hover:bg-gray-50">
                                <td class="py-3 px-4 font-medium">{{ $mitra->nama_barbershop }}</td>
                                <td class="py-3 px-4">{{ $mitra->owner->nama ?? 'Tidak diketahui' }}</td>
                                <td class="py-3 px-4">{{ $mitra->alamat }}</td>
                                <td class="py-3 px-4">
                                    <span class="px-2 py-1 text-xs font-semibold rounded-full bg-green-100 text-green-800">
                                        {{ $mitra->status }}
                                    </span>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="4" class="text-center py-4 text-gray-500">Belum ada mitra terdaftar.</td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</div>