<div class="min-h-screen bg-gray-50 py-12 px-4 sm:px-6 lg:px-8">
    <div class="max-w-5xl mx-auto">
        <div class="bg-white overflow-hidden shadow-lg rounded-2xl p-6 mb-8">
            <div class="flex justify-between items-center">
                <h1 class="text-3xl font-extrabold text-gray-900">Kelola Kapster</h1>
                <a href="{{ route('mitra.dashboard') }}" class="text-indigo-600 hover:text-indigo-800 font-medium">&larr; Kembali ke Dashboard</a>
            </div>
            <p class="mt-2 text-sm text-gray-500">Tambah, ubah, atau hapus data kapster barbershop Anda.</p>
        </div>

    @if (session()->has('message'))
        <div class="bg-green-100 border border-green-400 text-green-700 px-4 py-3 rounded mb-4">
            {{ session('message') }}
        </div>
    @endif

    <!-- Form Tambah / Edit Kapster -->
    <div class="bg-white shadow rounded-lg p-6 mb-8">
        <h2 class="text-lg font-semibold mb-4">
            {{ $isEdit ? 'Edit Data Kapster' : 'Tambah Kapster Baru' }}
        </h2>

        <form wire:submit.prevent="simpan" class="grid grid-cols-1 md:grid-cols-3 gap-4">
            <div>
                <label class="block text-sm font-medium text-gray-700 mb-1">Nama Kapster *</label>
                <input type="text" wire:model="nama" placeholder="Contoh: Budi Santoso"
                       class="w-full border rounded-lg px-3 py-2 focus:outline-none focus:ring-2 focus:ring-blue-500">
                @error('nama') <span class="text-red-500 text-xs">{{ $message }}</span> @enderror
            </div>

            <div>
                <label class="block text-sm font-medium text-gray-700 mb-1">Keahlian</label>
                <input type="text" wire:model="keahlian" placeholder="Contoh: Fade, Pompadour"
                       class="w-full border rounded-lg px-3 py-2 focus:outline-none focus:ring-2 focus:ring-blue-500">
                @error('keahlian') <span class="text-red-500 text-xs">{{ $message }}</span> @enderror
            </div>

            <div>
                <label class="block text-sm font-medium text-gray-700 mb-1">No. Telepon / WA</label>
                <input type="text" wire:model="no_telepon" placeholder="08123456789"
                       class="w-full border rounded-lg px-3 py-2 focus:outline-none focus:ring-2 focus:ring-blue-500">
                @error('no_telepon') <span class="text-red-500 text-xs">{{ $message }}</span> @enderror
            </div>

            <div class="md:col-span-3 flex gap-2">
                <button type="submit"
                        class="bg-blue-600 hover:bg-blue-700 text-white font-medium px-5 py-2 rounded-lg">
                    {{ $isEdit ? 'Update Kapster' : 'Simpan Kapster' }}
                </button>

                @if ($isEdit)
                    <button type="button" wire:click="resetForm"
                            class="bg-gray-300 hover:bg-gray-400 text-gray-800 font-medium px-4 py-2 rounded-lg">
                        Batal
                    </button>
                @endif
            </div>
        </form>
    </div>

    <!-- Tabel Daftar Kapster -->
    <div class="bg-white shadow rounded-lg overflow-hidden">
        <table class="w-full text-left border-collapse">
            <thead class="bg-gray-100 border-b">
                <tr>
                    <th class="py-3 px-4 text-sm font-semibold text-gray-700">Nama</th>
                    <th class="py-3 px-4 text-sm font-semibold text-gray-700">Keahlian</th>
                    <th class="py-3 px-4 text-sm font-semibold text-gray-700">No. Telepon</th>
                    <th class="py-3 px-4 text-sm font-semibold text-gray-700">Status</th>
                    <th class="py-3 px-4 text-sm font-semibold text-gray-700 text-right">Aksi</th>
                </tr>
            </thead>
            <tbody class="divide-y">
                @forelse ($kapsters as $kapster)
                    <tr>
                        <td class="py-3 px-4 font-medium text-gray-800">{{ $kapster->nama }}</td>
                        <td class="py-3 px-4 text-gray-600">{{ $kapster->keahlian ?: '-' }}</td>
                        <td class="py-3 px-4 text-gray-600">{{ $kapster->no_telepon ?: '-' }}</td>
                        <td class="py-3 px-4">
                            <span class="px-2 py-1 text-xs rounded-full bg-green-100 text-green-700">
                                {{ ucfirst($kapster->status) }}
                            </span>
                        </td>
                        <td class="py-3 px-4 text-right space-x-2">
                            <button wire:click="edit({{ $kapster->id }})"
                                    class="text-blue-600 hover:underline text-sm">Edit</button>
                            <button wire:click="hapus({{ $kapster->id }})"
                                    onclick="return confirm('Yakin ingin menghapus kapster ini?')"
                                    class="text-red-600 hover:underline text-sm">Hapus</button>
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="5" class="py-6 px-4 text-center text-gray-500">
                            Belum ada data kapster. Silakan tambahkan di form atas.
                        </td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>
</div>