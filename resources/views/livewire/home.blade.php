<div class="min-h-screen bg-gray-50 py-12 px-4 sm:px-6 lg:px-8">
    <div class="max-w-7xl mx-auto">
        <div class="text-center mb-12">
            <h1 class="text-4xl font-extrabold text-gray-900 tracking-tight">Temukan Barbershop Terbaik</h1>
            <p class="mt-3 text-xl text-gray-500">Pesan layanan favoritmu tanpa perlu antre.</p>
        </div>

        <div class="grid grid-cols-1 gap-8 md:grid-cols-2 lg:grid-cols-3">
            @forelse ($mitras as $mitra)
                <div class="bg-white overflow-hidden shadow-lg rounded-2xl hover:shadow-2xl transition duration-300 ease-in-out border border-gray-100">
                    <div class="p-6">
                        <h2 class="text-2xl font-bold text-gray-900">{{ $mitra->nama_barbershop }}</h2>
                        <p class="mt-2 text-sm text-gray-500">{{ $mitra->deskripsi }}</p>
                        
                        <div class="mt-4 flex items-center text-sm text-gray-500">
                            {{ $mitra->alamat }}
                        </div>

                        <div class="mt-6 border-t border-gray-100 pt-4">
                            <h3 class="text-sm font-medium text-gray-900 mb-3">Layanan Tersedia:</h3>
                            <ul class="space-y-2">
                                @foreach ($mitra->layanans as $layanan)
                                    <li class="flex justify-between items-center text-sm">
                                        <span class="text-gray-600">{{ $layanan->nama }} ({{ $layanan->durasi_menit }} menit)</span>
                                        <span class="font-semibold text-gray-900">Rp {{ number_format($layanan->harga, 0, ',', '.') }}</span>
                                    </li>
                                @endforeach
                            </ul>
                        </div>

                        <div class="mt-6">
                            <button class="w-full flex justify-center py-2 px-4 border border-transparent rounded-md shadow-sm text-sm font-medium text-white bg-indigo-600 hover:bg-indigo-700 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-indigo-500">
                                Reservasi Sekarang
                            </button>
                        </div>
                    </div>
                </div>
            @empty
                <div class="col-span-3 text-center py-12 bg-white rounded-lg shadow">
                    <p class="text-gray-500 text-lg">Belum ada barbershop yang terdaftar.</p>
                </div>
            @endforelse
        </div>
    </div>
</div>