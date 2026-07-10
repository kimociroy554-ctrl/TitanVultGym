<?php if (isset($component)) { $__componentOriginal9ac128a9029c0e4701924bd2d73d7f54 = $component; } ?>
<?php if (isset($attributes)) { $__attributesOriginal9ac128a9029c0e4701924bd2d73d7f54 = $attributes; } ?>
<?php $component = App\View\Components\AppLayout::resolve([] + (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag ? $attributes->all() : [])); ?>
<?php $component->withName('app-layout'); ?>
<?php if ($component->shouldRender()): ?>
<?php $__env->startComponent($component->resolveView(), $component->data()); ?>
<?php if (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag): ?>
<?php $attributes = $attributes->except(\App\View\Components\AppLayout::ignoredParameterNames()); ?>
<?php endif; ?>
<?php $component->withAttributes([]); ?>
     <?php $__env->slot('header', null, []); ?> 
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            <?php echo e(__('Daftar Member')); ?>

        </h2>
     <?php $__env->endSlot(); ?>

    <div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white p-6 shadow sm:rounded-lg">
                
                <div style="margin-bottom: 20px; text-align: right;">
                    <a href="<?php echo e(route('members.create')); ?>" 
                       style="background-color: #16a34a; color: white; padding: 10px 20px; border-radius: 5px; text-decoration: none; font-weight: bold; display: inline-block;">
                        + Tambah Member
                    </a>
                </div>

                <table style="width: 100%; border-collapse: collapse; text-align: left;">
                    <thead>
                        <tr style="border-bottom: 1px solid #ddd;">
                            <th style="padding: 10px;">NAMA</th>
                            <th style="padding: 10px;">NO HP</th>
                            <th style="padding: 10px;">JENIS PAKET</th>
                            <th style="padding: 10px;">TANGGAL GABUNG</th>
                            <th style="padding: 10px;">AKSI</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php $__empty_1 = true; $__currentLoopData = $members; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $member): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_1 = false; ?>
                            <tr style="border-bottom: 1px solid #eee;">
                                <td style="padding: 10px;"><?php echo e($member->name); ?></td>
                                <td style="padding: 10px;"><?php echo e($member->no_hp ?? '-'); ?></td>
                                
                                <td style="padding: 10px;"><?php echo e($member->jenis_paket ?? 'Belum Pilih Paket'); ?></td>
                                
                                <td style="padding: 10px;">
                                    <?php echo e($member->created_at ? $member->created_at->format('d M Y') : '-'); ?>

                                </td>
                                
                                <td style="padding: 10px;">
                                    
                                    <a href="<?php echo e(route('members.edit', $member->id)); ?>" 
                                       style="color: blue; margin-right: 15px; text-decoration: underline; font-weight: 500;">
                                         Edit
                                    </a>

                                    <form action="<?php echo e(route('members.destroy', $member->id)); ?>" method="POST" style="display:inline;" onsubmit="return confirm('Yakin mau hapus member ini?')">
                                        <?php echo csrf_field(); ?>
                                        <?php echo method_field('DELETE'); ?>
                                        <button type="submit" style="color: red; background: none; border: none; cursor: pointer; text-decoration: underline; font-weight: 500; padding: 0;">
                                            Hapus
                                        </button>
                                    </form>

                                </td>
                            </tr>
                        <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); if ($__empty_1): ?>
                            <tr>
                                <td colspan="5" style="padding: 20px; text-align: center; color: #666;">
                                    Belum ada member, silakan tambah data!
                                </td>
                            </tr>
                        <?php endif; ?>
                    </tbody>
                </table>

            </div>
        </div>
    </div>
 <?php echo $__env->renderComponent(); ?>
<?php endif; ?>
<?php if (isset($__attributesOriginal9ac128a9029c0e4701924bd2d73d7f54)): ?>
<?php $attributes = $__attributesOriginal9ac128a9029c0e4701924bd2d73d7f54; ?>
<?php unset($__attributesOriginal9ac128a9029c0e4701924bd2d73d7f54); ?>
<?php endif; ?>
<?php if (isset($__componentOriginal9ac128a9029c0e4701924bd2d73d7f54)): ?>
<?php $component = $__componentOriginal9ac128a9029c0e4701924bd2d73d7f54; ?>
<?php unset($__componentOriginal9ac128a9029c0e4701924bd2d73d7f54); ?>
<?php endif; ?><?php /**PATH C:\xampp\htdocs\uas-gym-app\uas-gym-app\resources\views/members/index.blade.php ENDPATH**/ ?>