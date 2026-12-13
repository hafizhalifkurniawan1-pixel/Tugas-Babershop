<div class="min-h-screen bg-gray-50 py-12 px-4 sm:px-6 lg:px-8">
    <div class="max-w-7xl mx-auto">
        <!-- Hero & Search -->
        <div class="text-center mb-10">
            <h1 class="text-4xl font-extrabold text-gray-900 tracking-tight">Temukan Barbershop Terbaik</h1>
            <p class="mt-3 text-lg text-gray-500">Pilih barbershop favoritmu dan pesan jadwal potong rambut tanpa perlu antre.</p>

            <div class="mt-6 max-w-xl mx-auto">
                <input
                    type="text"
                    wire:model.live.debounce.300ms="search"
                    placeholder="Cari nama barbershop atau lokasi (contoh: Gentlemen, Kings, Jakarta)..."
                    class="w-full px-5 py-3 rounded-xl border border-gray-300 shadow-sm focus:outline-none focus:ring-2 focus:ring-indigo-500 focus:border-indigo-500 text-gray-800"
                >
            </div>
        </div>

        <!-- Grid Daftar Barbershop -->
        <div class="grid grid-cols-1 gap-8 md:grid-cols-2 lg:grid-cols-3">
            @forelse ($mitras as $mitra)
                <div class="bg-white overflow-hidden shadow-lg rounded-2xl hover:shadow-2xl transition duration-300 ease-in-out border border-gray-100 flex flex-col justify-between">
                    <div class="p-6">
                        <div class="flex items-start justify-between gap-2">
                            <h2 class="text-2xl font-bold text-gray-900">{{ $mitra->nama_barbershop }}</h2>
                            <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-medium bg-green-100 text-green-800">
                                Buka
                            </span>
                        </div>

                        <p class="mt-2 text-sm text-gray-500">{{ $mitra->deskripsi ?? 'Layanan potong rambut profesional dan nyaman.' }}</p>

                        <div class="mt-4 space-y-1 text-sm text-gray-600">
                            <div><strong>Alamat:</strong> {{ $mitra->alamat }}</div>
                            @if($mitra->jam_buka && $mitra->jam_tutup)
                                <div><strong>Jam Operasional:</strong> {{ \Carbon\Carbon::parse($mitra->jam_buka)->format('H:i') }} - {{ \Carbon\Carbon::parse($mitra->jam_tutup)->format('H:i') }} WIB</div>
                            @endif
                            <div><strong>Kapster Aktif:</strong> {{ $mitra->kapsters->count() }} orang</div>
                        </div>

                        <div class="mt-6 border-t border-gray-100 pt-4">
                            <h3 class="text-sm font-semibold text-gray-900 mb-3">Daftar Layanan:</h3>
                            <ul class="space-y-2">
                                @forelse ($mitra->layanans as $layanan)
                                    <li class="flex justify-between items-center text-sm">
                                        <span class="text-gray-600">{{ $layanan->nama }} ({{ $layanan->durasi_menit }} mnt)</span>
                                        <span class="font-semibold text-gray-900">Rp {{ number_format($layanan->harga, 0, ',', '.') }}</span>
                                    </li>
                                @empty
                                    <li class="text-xs text-gray-400 italic">Belum ada layanan tersedia.</li>
                                @endforelse
                            </ul>
                        </div>
                    </div>

                    <div class="px-6 pb-6">
                        @auth
                            @if(Auth::user()->role === 'pelanggan')
                                <a href="{{ route('reservasi.create', $mitra->id) }}" class="block text-center w-full py-2.5 px-4 rounded-lg shadow-sm text-sm font-medium text-white bg-indigo-600 hover:bg-indigo-700 transition">
                                    Reservasi Sekarang
                                </a>
                            @else
                                <div class="text-center w-full py-2 px-4 rounded-lg bg-gray-100 text-xs text-gray-500">
                                    Login sebagai Pelanggan untuk memesan
                                </div>
                            @endif
                        @else
                            <a href="{{ route('login') }}" class="block text-center w-full py-2.5 px-4 rounded-lg shadow-sm text-sm font-medium text-white bg-indigo-600 hover:bg-indigo-700 transition">
                                Login untuk Reservasi
                            </a>
                        @endauth
                    </div>
                </div>
            @empty
                <div class="col-span-3 text-center py-12 bg-white rounded-2xl shadow border border-gray-100">
                    <p class="text-gray-500 text-lg">
                        {{ $search ? 'Barbershop dengan kata kunci "' . $search . '" tidak ditemukan.' : 'Belum ada barbershop yang terdaftar.' }}
                    </p>
                </div>
            @endforelse
        </div>
    </div>
</div>