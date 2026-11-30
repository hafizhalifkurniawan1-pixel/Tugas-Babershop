<div class="min-h-screen bg-gray-50 py-12 px-4 sm:px-6 lg:px-8">
    <div class="max-w-5xl mx-auto">
        <div class="bg-white overflow-hidden shadow-lg rounded-2xl p-6 mb-8">
            <div class="flex justify-between items-center"><h1 class="text-3xl font-extrabold text-gray-900">Kelola Layanan</h1><a href="{{ route('mitra.dashboard') }}" class="text-indigo-600 hover:text-indigo-800 font-medium">&larr; Kembali ke Dashboard</a></div>
            <p class="mt-2 text-sm text-gray-500">Tambah, ubah, atau hapus layanan barbershop Anda.</p>
        </div>

        @if(session()->has('message'))
            <div class="bg-green-100 border border-green-400 text-green-700 px-4 py-3 rounded relative mb-4" role="alert">
                {{ session('message') }}
            </div>
        @endif

        <div class="grid grid-cols-1 md:grid-cols-3 gap-6">
            <!-- Form Input -->
            <div class="bg-white p-6 rounded-2xl shadow border border-gray-100 col-span-1">
                <h2 class="text-xl font-bold mb-4">{{ $isEdit ? 'Edit Layanan' : 'Tambah Layanan' }}</h2>
                <form wire:submit="simpan" class="space-y-4">
                    <div>
                        <label class="block text-sm font-medium text-gray-700">Nama Layanan</label>
                        <input type="text" wire:model="nama" class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:border-indigo-500 focus:ring-indigo-500 sm:text-sm">
                        @error('nama') <span class="text-red-500 text-xs">{{ $message }}</span> @enderror
                    </div>
                    <div>
                        <label class="block text-sm font-medium text-gray-700">Deskripsi</label>
                        <textarea wire:model="deskripsi" rows="2" class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:border-indigo-500 focus:ring-indigo-500 sm:text-sm"></textarea>
                    </div>
                    <div class="grid grid-cols-2 gap-4">
                        <div>
                            <label class="block text-sm font-medium text-gray-700">Durasi (Menit)</label>
                            <input type="number" wire:model="durasi_menit" class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:border-indigo-500 focus:ring-indigo-500 sm:text-sm">
                            @error('durasi_menit') <span class="text-red-500 text-xs">{{ $message }}</span> @enderror
                        </div>
                        <div>
                            <label class="block text-sm font-medium text-gray-700">Harga (Rp)</label>
                            <input type="number" wire:model="harga" class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:border-indigo-500 focus:ring-indigo-500 sm:text-sm">
                            @error('harga') <span class="text-red-500 text-xs">{{ $message }}</span> @enderror
                        </div>
                    </div>
                    <div class="flex gap-2">
                        <button type="submit" class="w-full bg-indigo-600 text-white py-2 px-4 rounded-md hover:bg-indigo-700 transition">
                            {{ $isEdit ? 'Simpan Perubahan' : 'Tambah Layanan' }}
                        </button>
                        @if($isEdit)
                            <button type="button" wire:click="resetForm" class="bg-gray-400 text-white py-2 px-4 rounded-md hover:bg-gray-500 transition">
                                Batal
                            </button>
                        @endif
                    </div>
                </form>
            </div>

            <!-- Daftar Layanan -->
            <div class="bg-white p-6 rounded-2xl shadow border border-gray-100 col-span-2">
                <h2 class="text-xl font-bold mb-4">Daftar Layanan</h2>
                <div class="overflow-x-auto">
                    <table class="w-full text-left border-collapse">
                        <thead>
                            <tr class="border-b">
                                <th class="py-2 px-4">Nama</th>
                                <th class="py-2 px-4">Durasi</th>
                                <th class="py-2 px-4">Harga</th>
                                <th class="py-2 px-4">Aksi</th>
                            </tr>
                        </thead>
                        <tbody>
                            @forelse($layanans as $layanan)
                                <tr class="border-b hover:bg-gray-50">
                                    <td class="py-2 px-4 font-medium">{{ $layanan->nama }}</td>
                                    <td class="py-2 px-4">{{ $layanan->durasi_menit }} mnt</td>
                                    <td class="py-2 px-4">Rp {{ number_format($layanan->harga, 0, ',', '.') }}</td>
                                    <td class="py-2 px-4 flex gap-2">
                                        <button wire:click="edit({{ $layanan->id }})" class="text-blue-600 hover:text-blue-800 text-sm">Edit</button>
                                        <button wire:click="hapus({{ $layanan->id }})" wire:confirm="Yakin ingin menghapus layanan ini?" class="text-red-600 hover:text-red-800 text-sm">Hapus</button>
                                    </td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="4" class="text-center py-4 text-gray-500">Belum ada layanan.</td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>
</div>
