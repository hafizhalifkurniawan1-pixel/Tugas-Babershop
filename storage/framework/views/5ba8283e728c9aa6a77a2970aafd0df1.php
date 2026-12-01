<?php # [BlazeVersion]:{v3} ?>
<div class="min-h-screen bg-gray-50 py-12 px-4 sm:px-6 lg:px-8">
    <div class="max-w-7xl mx-auto">
        <div class="bg-white overflow-hidden shadow-lg rounded-2xl p-6 mb-8">
            <h1 class="text-3xl font-extrabold text-gray-900">Dashboard Mitra</h1>
            <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if($mitra): ?>
                <p class="mt-2 text-lg text-gray-600">Selamat datang di <strong><?php echo e($mitra->nama_barbershop); ?></strong></p>
            <?php else: ?>
                <p class="mt-2 text-lg text-red-600">Anda belum memiliki data Barbershop. Silakan hubungi Admin.</p>
            <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
        </div>

        <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if($mitra): ?>
            <div class="grid grid-cols-1 md:grid-cols-3 gap-6">
                <div class="bg-white p-6 rounded-2xl shadow border border-gray-100">
                    <h2 class="text-xl font-bold text-gray-800 mb-2">Kelola Layanan</h2>
                    <p class="text-sm text-gray-500 mb-4">Tambah, ubah, atau hapus layanan barbershop Anda.</p>
                    <a href="<?php echo e(route('mitra.layanan')); ?>" class="block text-center w-full py-2 px-4 bg-indigo-600 text-white rounded-lg hover:bg-indigo-700 transition">Buka Layanan</a>
                </div>

                <div class="bg-white p-6 rounded-2xl shadow border border-gray-100">
                    <h2 class="text-xl font-bold text-gray-800 mb-2">Kelola Kapster</h2>
                    <p class="text-sm text-gray-500 mb-4">Atur data kapster dan jadwal ketersediaan mereka.</p>
                    <a href="<?php echo e(route('mitra.kapster')); ?>" class="block text-center w-full py-2 px-4 bg-indigo-600 text-white rounded-lg hover:bg-indigo-700 transition">Buka Kapster</a><a href="<?php echo e(route('mitra.jadwal')); ?>" class="block text-center w-full py-2 px-4 bg-green-600 text-white rounded-lg hover:bg-green-700 transition mt-2">Kelola Jadwal</a>
                </div>

                <div class="bg-white p-6 rounded-2xl shadow border border-gray-100">
                    <h2 class="text-xl font-bold text-gray-800 mb-2">Reservasi Masuk</h2>
                    <p class="text-sm text-gray-500 mb-4">Lihat dan proses pesanan dari pelanggan.</p>
                    <a href="<?php echo e(route('mitra.reservasi')); ?>" class="block text-center w-full py-2 px-4 bg-indigo-600 text-white rounded-lg hover:bg-indigo-700 transition">Buka Reservasi</a>
                </div>
            </div>
        <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
    </div>
<div class="mt-8"><a href="<?php echo e(route('mitra.profil')); ?>" class="block text-center w-full py-2 px-4 bg-gray-800 text-white rounded-lg hover:bg-gray-900 transition">Profil Barbershop</a></div></div>
<?php /**PATH D:\ServBay\www\barbershop-app\resources\views/livewire/dashboard-mitra.blade.php ENDPATH**/ ?>