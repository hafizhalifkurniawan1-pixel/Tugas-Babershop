<div class="max-w-3xl mx-auto py-8 px-4">
    <div class="bg-white shadow rounded-lg p-6">
        <div class="mb-6 border-b pb-4">
            <h1 class="text-2xl font-bold text-gray-800">Buat Reservasi</h1>
            <p class="text-gray-600 text-sm mt-1">
                Barbershop: <span class="font-semibold text-gray-800">{{ $mitra->nama_barbershop ?? $mitra->nama ?? 'Mitra Barbershop' }}</span>
            </p>
        </div>

        @if (session()->has('error'))
            <div class="bg-red-100 border border-red-400 text-red-700 px-4 py-3 rounded mb-4">
                {{ session('error') }}
            </div>
        @endif

        <form wire:submit.prevent="simpan" class="space-y-4">
            <div>
                <label class="block text-sm font-medium text-gray-700 mb-1">Pilih Layanan *</label>
                <select wire:model="selectedLayanan"
                        class="w-full border rounded-lg px-3 py-2 focus:outline-none focus:ring-2 focus:ring-blue-500">
                    <option value="">-- Pilih Layanan --</option>
                    @foreach ($layanans as $layanan)
                        <option value="{{ $layanan->id }}">
                            {{ $layanan->nama_layanan ?? $layanan->nama }} - Rp {{ number_format($layanan->harga, 0, ',', '.') }}
                        </option>
                    @endforeach
                </select>
                @error('selectedLayanan') <span class="text-red-500 text-xs">{{ $message }}</span> @enderror
            </div>

            <div>
                <label class="block text-sm font-medium text-gray-700 mb-1">Pilih Kapster *</label>
                <select wire:model="selectedKapster"
                        class="w-full border rounded-lg px-3 py-2 focus:outline-none focus:ring-2 focus:ring-blue-500">
                    <option value="">-- Pilih Kapster --</option>
                    @foreach ($kapsters as $kapster)
                        <option value="{{ $kapster->id }}">
                            {{ $kapster->nama }} {{ $kapster->keahlian ? '(' . $kapster->keahlian . ')' : '' }}
                        </option>
                    @endforeach
                </select>
                @error('selectedKapster') <span class="text-red-500 text-xs">{{ $message }}</span> @enderror
            </div>

            <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-1">Tanggal Reservasi *</label>
                    <input type="date" wire:model="tanggal_reservasi" min="{{ date('Y-m-d') }}"
                           class="w-full border rounded-lg px-3 py-2 focus:outline-none focus:ring-2 focus:ring-blue-500">
                    @error('tanggal_reservasi') <span class="text-red-500 text-xs">{{ $message }}</span> @enderror
                </div>

                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-1">Jam Mulai *</label>
                    <input type="time" wire:model="jam_mulai"
                           class="w-full border rounded-lg px-3 py-2 focus:outline-none focus:ring-2 focus:ring-blue-500">
                    @error('jam_mulai') <span class="text-red-500 text-xs">{{ $message }}</span> @enderror
                </div>
            </div>

            <div>
                <label class="block text-sm font-medium text-gray-700 mb-1">Catatan Tambahan (Opsional)</label>
                <textarea wire:model="catatan" rows="3" placeholder="Contoh: Potong rapi bagian samping, tipis 2mm"
                          class="w-full border rounded-lg px-3 py-2 focus:outline-none focus:ring-2 focus:ring-blue-500"></textarea>
                @error('catatan') <span class="text-red-500 text-xs">{{ $message }}</span> @enderror
            </div>

            <div class="pt-4 flex items-center gap-3">
                <button type="submit"
                        class="bg-blue-600 hover:bg-blue-700 text-white font-medium px-6 py-2.5 rounded-lg">
                    Konfirmasi Reservasi
                </button>
                <a href="{{ route('home') }}"
                   class="bg-gray-200 hover:bg-gray-300 text-gray-800 font-medium px-5 py-2.5 rounded-lg">
                    Batal
                </a>
            </div>
        </form>
    </div>
</div>