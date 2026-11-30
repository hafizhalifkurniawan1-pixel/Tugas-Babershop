<div class="min-h-screen bg-gray-50 py-12 px-4 sm:px-6 lg:px-8">
    <div class="max-w-5xl mx-auto">
        <div class="bg-white overflow-hidden shadow-lg rounded-2xl p-6 mb-8">
            <div class="flex justify-between items-center"><h1 class="text-3xl font-extrabold text-gray-900">Kelola Jadwal Kapster</h1><a href="{{ route('mitra.dashboard') }}" class="text-indigo-600 hover:text-indigo-800 font-medium">&larr; Kembali ke Dashboard</a></div>
            <p class="mt-2 text-sm text-gray-500">Atur hari dan jam kerja kapster Anda.</p>
        </div>

        @if(session()->has('message'))
            <div class="bg-green-100 border border-green-400 text-green-700 px-4 py-3 rounded relative mb-4">
                {{ session('message') }}
            </div>
        @endif

        <div class="mb-6 bg-white p-4 rounded-2xl shadow border border-gray-100">
            <label class="block text-sm font-medium text-gray-700">Pilih Kapster</label>
            <select wire:model.live="selectedKapster" class="mt-1 block w-full md:w-1/2 rounded-md border-gray-300 shadow-sm focus:border-indigo-500 focus:ring-indigo-500 sm:text-sm">
                <option value="">-- Pilih Kapster --</option>
                @foreach($kapsters as $kapster)
                    <option value="{{ $kapster->id }}">{{ $kapster->nama }}</option>
                @endforeach
            </select>
        </div>

        @if($selectedKapster)
            <div class="grid grid-cols-1 md:grid-cols-3 gap-6">
                <!-- Form -->
                <div class="bg-white p-6 rounded-2xl shadow border border-gray-100 col-span-1">
                    <h2 class="text-xl font-bold mb-4">{{ $isEdit ? 'Edit Jadwal' : 'Tambah Jadwal' }}</h2>
                    <form wire:submit="simpan" class="space-y-4">
                        <div>
                            <label class="block text-sm font-medium text-gray-700">Hari</label>
                            <select wire:model="hari" class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:border-indigo-500 focus:ring-indigo-500 sm:text-sm">
                                <option value="">-- Pilih Hari --</option>
                                <option value="Senin">Senin</option>
                                <option value="Selasa">Selasa</option>
                                <option value="Rabu">Rabu</option>
                                <option value="Kamis">Kamis</option>
                                <option value="Jumat">Jumat</option>
                                <option value="Sabtu">Sabtu</option>
                                <option value="Minggu">Minggu</option>
                            </select>
                            @error('hari') <span class="text-red-500 text-xs">{{ $message }}</span> @enderror
                        </div>
                        <div>
                            <label class="block text-sm font-medium text-gray-700">Jam Mulai</label>
                            <input type="time" wire:model="jam_mulai" class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:border-indigo-500 focus:ring-indigo-500 sm:text-sm">
                            @error('jam_mulai') <span class="text-red-500 text-xs">{{ $message }}</span> @enderror
                        </div>
                        <div>
                            <label class="block text-sm font-medium text-gray-700">Jam Selesai</label>
                            <input type="time" wire:model="jam_selesai" class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:border-indigo-500 focus:ring-indigo-500 sm:text-sm">
                            @error('jam_selesai') <span class="text-red-500 text-xs">{{ $message }}</span> @enderror
                        </div>
                        <div class="flex gap-2">
                            <button type="submit" class="w-full bg-indigo-600 text-white py-2 px-4 rounded-md hover:bg-indigo-700 transition">
                                {{ $isEdit ? 'Simpan Perubahan' : 'Tambah Jadwal' }}
                            </button>
                            @if($isEdit)
                                <button type="button" wire:click="resetForm" class="bg-gray-400 text-white py-2 px-4 rounded-md hover:bg-gray-500 transition">Batal</button>
                            @endif
                        </div>
                    </form>
                </div>

                <!-- Tabel -->
                <div class="bg-white p-6 rounded-2xl shadow border border-gray-100 col-span-2">
                    <h2 class="text-xl font-bold mb-4">Jadwal Kapster</h2>
                    <table class="w-full text-left border-collapse">
                        <thead>
                            <tr class="border-b">
                                <th class="py-2 px-4">Hari</th>
                                <th class="py-2 px-4">Jam Mulai</th>
                                <th class="py-2 px-4">Jam Selesai</th>
                                <th class="py-2 px-4">Aksi</th>
                            </tr>
                        </thead>
                        <tbody>
                            @forelse($jadwals as $jadwal)
                                <tr class="border-b hover:bg-gray-50">
                                    <td class="py-2 px-4 font-medium">{{ $jadwal->hari }}</td>
                                    <td class="py-2 px-4">{{ $jadwal->jam_mulai }}</td>
                                    <td class="py-2 px-4">{{ $jadwal->jam_selesai }}</td>
                                    <td class="py-2 px-4 flex gap-2">
                                        <button wire:click="edit({{ $jadwal->id }})" class="text-blue-600 hover:text-blue-800 text-sm">Edit</button>
                                        <button wire:click="hapus({{ $jadwal->id }})" wire:confirm="Yakin ingin menghapus jadwal ini?" class="text-red-600 hover:text-red-800 text-sm">Hapus</button>
                                    </td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="4" class="text-center py-4 text-gray-500">Belum ada jadwal untuk kapster ini.</td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </div>
        @endif
    </div>
</div>
