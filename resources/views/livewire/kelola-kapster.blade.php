<div class="min-h-screen bg-gray-50 py-12 px-4 sm:px-6 lg:px-8">
    <div class="max-w-5xl mx-auto">
        <div class="bg-white overflow-hidden shadow-lg rounded-2xl p-6 mb-8">
            <div class="flex justify-between items-center">
                <h1 class="text-3xl font-extrabold text-gray-900">Kelola Kapster</h1>
                <a href="{{ route('mitra.dashboard') }}" class="text-indigo-600 hover:text-indigo-800 font-medium">&larr; Kembali ke Dashboard</a>
            </div>
            <p class="mt-2 text-sm text-gray-500">Tambah, ubah, atau hapus data kapster Anda.</p>
        </div>

        @if(session()->has('message'))
            <div class="bg-green-100 border border-green-400 text-green-700 px-4 py-3 rounded relative mb-4" role="alert">
                {{ session('message') }}
            </div>
        @endif

        <div class="grid grid-cols-1 md:grid-cols-3 gap-6">
            <div class="bg-white p-6 rounded-2xl shadow border border-gray-100 col-span-1">
                <h2 class="text-xl font-bold mb-4">{{ $isEdit ? 'Edit Kapster' : 'Tambah Kapster' }}</h2>
                <form wire:submit="simpan" class="space-y-4">
                    <div>
                        <label class="block text-sm font-medium text-gray-700">Nama Kapster</label>
                        <input type="text" wire:model="nama" class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:border-indigo-500 focus:ring-indigo-500 sm:text-sm">
                        @error('nama') <span class="text-red-500 text-xs">{{ $message }}</span> @enderror
                    </div>
                    <div>
                        <label class="block text-sm font-medium text-gray-700">Keahlian</label>
                        <input type="text" wire:model="keahlian" class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:border-indigo-500 focus:ring-indigo-500 sm:text-sm" placeholder="Contoh: Fade, Pompadour">
                    </div>
                    <div>
                        <label class="block text-sm font-medium text-gray-700">No. Telepon</label>
                        <input type="text" wire:model="no_telepon" class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:border-indigo-500 focus:ring-indigo-500 sm:text-sm">
                    </div>
                    <div class="flex gap-2">
                        <button type="submit" class="w-full bg-indigo-600 text-white py-2 px-4 rounded-md hover:bg-indigo-700 transition">
                            {{ $isEdit ? 'Simpan Perubahan' : 'Tambah Kapster' }}
                        </button>
                        @if($isEdit)
                            <button type="button" wire:click="resetForm" class="bg-gray-400 text-white py-2 px-4 rounded-md hover:bg-gray-500 transition">
                                Batal
                            </button>
                        @endif
                    </div>
                </form>
            </div>

            <div class="bg-white p-6 rounded-2xl shadow border border-gray-100 col-span-2">
                <h2 class="text-xl font-bold mb-4">Daftar Kapster</h2>
                <div class="overflow-x-auto">
                    <table class="w-full text-left border-collapse">
                        <thead>
                            <tr class="border-b">
                                <th class="py-2 px-4">Nama</th>
                                <th class="py-2 px-4">Keahlian</th>
                                <th class="py-2 px-4">No. Telp</th>
                                <th class="py-2 px-4">Aksi</th>
                            </tr>
                        </thead>
                        <tbody>
                            @forelse($kapsters as $kapster)
                                <tr class="border-b hover:bg-gray-50">
                                    <td class="py-2 px-4 font-medium">{{ $kapster->nama }}</td>
                                    <td class="py-2 px-4">{{ $kapster->keahlian ?? '-' }}</td>
                                    <td class="py-2 px-4">{{ $kapster->no_telepon ?? '-' }}</td>
                                    <td class="py-2 px-4 flex gap-2">
                                        <button wire:click="edit({{ $kapster->id }})" class="text-blue-600 hover:text-blue-800 text-sm">Edit</button>
                                        <button wire:click="hapus({{ $kapster->id }})" wire:confirm="Yakin ingin menghapus kapster ini?" class="text-red-600 hover:text-red-800 text-sm">Hapus</button>
                                    </td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="4" class="text-center py-4 text-gray-500">Belum ada kapster.</td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>
</div>