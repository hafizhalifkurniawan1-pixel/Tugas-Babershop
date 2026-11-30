<div class="min-h-screen bg-gray-50 py-12 px-4 sm:px-6 lg:px-8">
    <div class="max-w-7xl mx-auto">
        <!-- Header -->
        <div class="bg-white overflow-hidden shadow-lg rounded-2xl p-6 mb-8">
            <div class="flex justify-between items-center"><h1 class="text-3xl font-extrabold text-gray-900">Reservasi Masuk</h1><a href="{{ route('mitra.dashboard') }}" class="text-indigo-600 hover:text-indigo-800 font-medium">&larr; Kembali ke Dashboard</a></div>
            <p class="mt-2 text-sm text-gray-500">Kelola pesanan dari pelanggan Anda.</p>
        </div>

        <!-- Notifikasi -->
        @if(session()->has('message'))
            <div class="bg-green-100 border border-green-400 text-green-700 px-4 py-3 rounded relative mb-4" role="alert">
                {{ session('message') }}
            </div>
        @endif

        <!-- Tabel Reservasi -->
        <div class="bg-white rounded-2xl shadow border border-gray-100 overflow-x-auto p-4">
            <table class="w-full text-left border-collapse">
                <thead>
                    <tr class="border-b bg-gray-50">
                        <th class="py-3 px-4 font-semibold text-gray-700">Pelanggan</th>
                        <th class="py-3 px-4 font-semibold text-gray-700">Kapster</th>
                        <th class="py-3 px-4 font-semibold text-gray-700">Layanan</th>
                        <th class="py-3 px-4 font-semibold text-gray-700">Jadwal</th>
                        <th class="py-3 px-4 font-semibold text-gray-700">Status</th>
                        <th class="py-3 px-4 font-semibold text-gray-700">Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($reservasis as $res)
                        <tr class="border-b hover:bg-gray-50">
                            <td class="py-3 px-4 font-medium">{{ $res->pelanggan->nama ?? 'User Dihapus' }}</td>
                            <td class="py-3 px-4">{{ $res->kapster->nama ?? '-' }}</td>
                            <td class="py-3 px-4">
                                <ul class="list-disc pl-4 text-sm">
                                    @foreach($res->detailReservasis as $detail)
                                        <li>{{ $detail->layanan->nama }} ({{ $detail->jumlah }}x)</li>
                                    @endforeach
                                </ul>
                            </td>
                            <td class="py-3 px-4 text-sm">
                                {{ \Carbon\Carbon::parse($res->tanggal_reservasi)->format('d M Y') }} <br> 
                                {{ $res->jam_mulai }}
                            </td>
                            <td class="py-3 px-4">
                                <span class="px-2 py-1 text-xs rounded-full 
                                    @if($res->status == 'menunggu') bg-yellow-100 text-yellow-800 
                                    @elseif($res->status == 'dikonfirmasi') bg-blue-100 text-blue-800 
                                    @else bg-green-100 text-green-800 @endif">
                                    {{ ucfirst($res->status) }}
                                </span>
                            </td>
                            <td class="py-3 px-4 flex gap-2">
                                @if($res->status == 'menunggu')
                                    <button wire:click="ubahStatus({{ $res->id }}, 'dikonfirmasi')" class="bg-blue-600 text-white px-3 py-1 rounded text-sm hover:bg-blue-700">Konfirmasi</button>
                                @elseif($res->status == 'dikonfirmasi')
                                    <button wire:click="ubahStatus({{ $res->id }}, 'selesai')" class="bg-green-600 text-white px-3 py-1 rounded text-sm hover:bg-green-700">Selesai</button>
                                @else
                                    <span class="text-gray-400 text-sm">-</span>
                                @endif
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="6" class="text-center py-4 text-gray-500">Belum ada reservasi masuk.</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
</div>
