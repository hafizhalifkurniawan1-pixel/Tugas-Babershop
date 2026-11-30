<?php # [BlazeVersion]:{v3} ?>
<div class="min-h-screen bg-gray-50 py-12 px-4 sm:px-6 lg:px-8">
    <div class="max-w-7xl mx-auto">
        <!-- Header -->
        <div class="bg-white overflow-hidden shadow-lg rounded-2xl p-6 mb-8">
            <div class="flex justify-between items-center"><h1 class="text-3xl font-extrabold text-gray-900">Reservasi Masuk</h1><a href="<?php echo e(route('mitra.dashboard')); ?>" class="text-indigo-600 hover:text-indigo-800 font-medium">&larr; Kembali ke Dashboard</a></div>
            <p class="mt-2 text-sm text-gray-500">Kelola pesanan dari pelanggan Anda.</p>
        </div>

        <!-- Notifikasi -->
        <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if(session()->has('message')): ?>
            <div class="bg-green-100 border border-green-400 text-green-700 px-4 py-3 rounded relative mb-4" role="alert">
                <?php echo e(session('message')); ?>

            </div>
        <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>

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
                    <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::openLoop(); ?><?php endif; ?><?php $__empty_1 = true; $__currentLoopData = $reservasis; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $res): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_1 = false; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::startLoopIteration(); ?><?php endif; ?>
                        <tr class="border-b hover:bg-gray-50">
                            <td class="py-3 px-4 font-medium"><?php echo e($res->pelanggan->nama ?? 'User Dihapus'); ?></td>
                            <td class="py-3 px-4"><?php echo e($res->kapster->nama ?? '-'); ?></td>
                            <td class="py-3 px-4">
                                <ul class="list-disc pl-4 text-sm">
                                    <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::openLoop(); ?><?php endif; ?><?php $__currentLoopData = $res->detailReservasis; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $detail): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::startLoopIteration(); ?><?php endif; ?>
                                        <li><?php echo e($detail->layanan->nama); ?> (<?php echo e($detail->jumlah); ?>x)</li>
                                    <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::endLoop(); ?><?php endif; ?><?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::closeLoop(); ?><?php endif; ?>
                                </ul>
                            </td>
                            <td class="py-3 px-4 text-sm">
                                <?php echo e(\Carbon\Carbon::parse($res->tanggal_reservasi)->format('d M Y')); ?> <br> 
                                <?php echo e($res->jam_mulai); ?>

                            </td>
                            <td class="py-3 px-4">
                                <span class="px-2 py-1 text-xs rounded-full 
                                    <?php if($res->status == 'menunggu'): ?> bg-yellow-100 text-yellow-800 
                                    <?php elseif($res->status == 'dikonfirmasi'): ?> bg-blue-100 text-blue-800 
                                    <?php else: ?> bg-green-100 text-green-800 <?php endif; ?>">
                                    <?php echo e(ucfirst($res->status)); ?>

                                </span>
                            </td>
                            <td class="py-3 px-4 flex gap-2">
                                <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if($res->status == 'menunggu'): ?>
                                    <button wire:click="ubahStatus(<?php echo e($res->id); ?>, 'dikonfirmasi')" class="bg-blue-600 text-white px-3 py-1 rounded text-sm hover:bg-blue-700">Konfirmasi</button>
                                <?php elseif($res->status == 'dikonfirmasi'): ?>
                                    <button wire:click="ubahStatus(<?php echo e($res->id); ?>, 'selesai')" class="bg-green-600 text-white px-3 py-1 rounded text-sm hover:bg-green-700">Selesai</button>
                                <?php else: ?>
                                    <span class="text-gray-400 text-sm">-</span>
                                <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
                            </td>
                        </tr>
                    <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::endLoop(); ?><?php endif; ?><?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); if ($__empty_1): ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::closeLoop(); ?><?php endif; ?>
                        <tr>
                            <td colspan="6" class="text-center py-4 text-gray-500">Belum ada reservasi masuk.</td>
                        </tr>
                    <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
                </tbody>
            </table>
        </div>
    </div>
</div>
<?php /**PATH D:\ServBay\www\barbershop-app\resources\views/livewire/reservasi-mitra.blade.php ENDPATH**/ ?>