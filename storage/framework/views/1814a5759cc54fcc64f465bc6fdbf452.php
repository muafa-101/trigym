<?php $__env->startSection('content'); ?>
<main class="w-full max-w-[1000px] mx-4 min-[1050px]:mx-auto mt-6 mb-12 p-4 min-[901px]:p-5 bg-[#F1F1F1] rounded-[20px] border-[3px] border-[#006A8B] flex flex-col gap-6">

    <!-- Header Section -->
    <section class="border-[4px] border-white rounded-[20px] overflow-hidden bg-white">
        <div class="bg-[#006A8B] px-6 py-4 flex items-center justify-between flex-wrap gap-3">
            <div class="text-white">
                <h1 class="font-display text-[1.8rem] leading-none uppercase">Pengelolaan Member & User</h1>
                <p class="text-[0.78rem] mt-1 tracking-wide opacity-80">Kelola data informasi member TriGym — CRUD lengkap Controller (Pertemuan 10)</p>
            </div>
            <a href="<?php echo e(route('users.create')); ?>" class="font-display px-6 py-2 text-[0.95rem] uppercase text-[#006A8B] bg-white rounded-full transition-all duration-200 hover:bg-[#FBC436] hover:text-white hover:-translate-y-0.5 focus-visible:outline-3 focus-visible:outline-[#C42B6F]">
                + Tambah Member
            </a>
        </div>
    </section>

    <?php if(session('success')): ?>
        <div class="rounded-[14px] border-2 border-[#22A94F] bg-white px-5 py-3 text-sm text-[#14602B] font-semibold" role="alert">
            ✓ <?php echo e(session('success')); ?>

        </div>
    <?php endif; ?>

    <?php if($errors->any()): ?>
        <div class="rounded-[14px] border-2 border-[#FF4444] bg-white px-5 py-3 text-sm text-[#B42318]" role="alert">
            <ul class="list-disc pl-5">
                <?php $__currentLoopData = $errors->all(); $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $err): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                    <li><?php echo e($err); ?></li>
                <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
            </ul>
        </div>
    <?php endif; ?>

    <!-- Tabel READ Member -->
    <section class="border-[4px] border-white rounded-[20px] overflow-hidden bg-white">
        <div class="bg-[#0090BE] px-5 py-3 flex items-center justify-between flex-wrap gap-2">
            <h2 class="font-display text-[1.3rem] uppercase text-white">Daftar Pengguna TriGym</h2>
            <span class="text-white text-[0.82rem] opacity-80"><?php echo e(count($users)); ?> Member Terdaftar</span>
        </div>

        <div class="overflow-x-auto">
            <table class="w-full text-sm">
                <thead>
                    <tr class="bg-[#F1F1F1] text-left">
                        <th class="px-4 py-3 font-semibold text-[#333] w-12 text-center">No</th>
                        <th class="px-4 py-3 font-semibold text-[#333]">Member / Nama</th>
                        <th class="px-4 py-3 font-semibold text-[#333]">Email</th>
                        <th class="px-4 py-3 font-semibold text-[#333]">Paket</th>
                        <th class="px-4 py-3 font-semibold text-[#333] text-center">Status</th>
                        <th class="px-4 py-3 font-semibold text-[#333]">Masa Aktif</th>
                        <th class="px-4 py-3 font-semibold text-[#333] text-center w-36">Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    <?php $__empty_1 = true; $__currentLoopData = $users; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $i => $u): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_1 = false; ?>
                        <tr class="border-t border-[#E5E5E5] hover:bg-[#F9F9F9] transition-colors">
                            <td class="px-4 py-3 text-[#555] text-center"><?php echo e($i + 1); ?></td>
                            <td class="px-4 py-3">
                                <div class="font-semibold text-[#222]"><?php echo e($u->name); ?></div>
                                <div class="text-[0.75rem] text-[#006A8B] font-display"><?php echo e($u->memberCode()); ?></div>
                            </td>
                            <td class="px-4 py-3 text-[#555] break-all"><?php echo e($u->email); ?></td>
                            <td class="px-4 py-3 text-[#555]">
                                <?php echo e($u->package ? $u->package->name : 'Tanpa Paket'); ?>

                            </td>
                            <td class="px-4 py-3 text-center">
                                <?php if($u->status === 'Aktif'): ?>
                                    <span class="inline-block px-3 py-0.5 rounded-full text-xs font-semibold bg-[#E8F8EE] text-[#14602B] border border-[#22A94F]">
                                        Aktif
                                    </span>
                                <?php else: ?>
                                    <span class="inline-block px-3 py-0.5 rounded-full text-xs font-semibold bg-[#FEE4E2] text-[#B42318] border border-[#FF4444]">
                                        Nonaktif
                                    </span>
                                <?php endif; ?>
                            </td>
                            <td class="px-4 py-3 text-[#555]">
                                <?php echo e($u->expiryLabel()); ?>

                            </td>
                            <td class="px-4 py-3">
                                <div class="flex items-center justify-center gap-2">
                                    <!-- Edit -->
                                    <a href="<?php echo e(route('users.edit', $u->id)); ?>" class="font-display px-3 py-1 text-[0.82rem] uppercase text-white bg-[#006A8B] rounded-full transition-all duration-200 hover:-translate-y-0.5 hover:bg-[#005070] focus-visible:outline-3 focus-visible:outline-[#C42B6F]">
                                        Edit
                                    </a>
                                    <!-- Delete -->
                                    <?php if($u->id !== auth()->id()): ?>
                                        <form action="<?php echo e(route('users.destroy', $u->id)); ?>" method="POST" onsubmit="return confirm('Hapus user «<?php echo e(addslashes($u->name)); ?>»?')">
                                            <?php echo csrf_field(); ?>
                                            <button type="submit" class="font-display px-3 py-1 text-[0.82rem] uppercase text-white bg-[#C42B6F] rounded-full cursor-pointer transition-all duration-200 hover:-translate-y-0.5 hover:bg-[#d93a82] focus-visible:outline-3 focus-visible:outline-[#C42B6F]">
                                                Hapus
                                            </button>
                                        </form>
                                    <?php endif; ?>
                                </div>
                            </td>
                        </tr>
                    <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); if ($__empty_1): ?>
                        <tr>
                            <td colspan="7" class="px-4 py-8 text-center text-[#777]">
                                Belum ada user terdaftar.
                            </td>
                        </tr>
                    <?php endif; ?>
                </tbody>
            </table>
        </div>
    </section>

</main>
<?php $__env->stopSection(); ?>

<?php echo $__env->make('layouts.main', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH D:\ADIT\MAK AKU KULIAH\SMT 5\pemweb\MATERI\trigym\resources\views/users/index.blade.php ENDPATH**/ ?>