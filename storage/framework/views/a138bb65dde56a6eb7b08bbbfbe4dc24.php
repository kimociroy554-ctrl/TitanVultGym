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
            <?php echo e(__('Edit Data Trainer')); ?>

        </h2>
     <?php $__env->endSlot(); ?>

    <div class="py-12">
        <div class="max-w-3xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white p-6 shadow sm:rounded-lg">
                
                <form action="<?php echo e(route('trainers.update', $trainer->id)); ?>" method="POST">
                    <?php echo csrf_field(); ?>
                    <?php echo method_field('PUT'); ?>

                    <div style="margin-bottom: 15px;">
                        <label style="display: block; font-weight: bold; margin-bottom: 5px; color: #374151;">Nama Trainer</label>
                        <input type="text" name="name" value="<?php echo e($trainer->name); ?>" required style="width: 100%; padding: 8px; border: 1px solid #d1d5db; border-radius: 5px;">
                    </div>

                    <div style="margin-bottom: 15px;">
                        <label style="display: block; font-weight: bold; margin-bottom: 5px; color: #374151;">No HP</label>
                        <input type="text" name="no_hp" value="<?php echo e($trainer->no_hp); ?>" required style="width: 100%; padding: 8px; border: 1px solid #d1d5db; border-radius: 5px;">
                    </div>

                    <div style="margin-bottom: 20px;">
                        <label style="display: block; font-weight: bold; margin-bottom: 5px; color: #374151;">Spesialisasi</label>
                        <input type="text" name="specialty" value="<?php echo e($trainer->specialty); ?>" required style="width: 100%; padding: 8px; border: 1px solid #d1d5db; border-radius: 5px;">
                    </div>

                    <div style="text-align: right;">
                        <a href="<?php echo e(route('trainers.index')); ?>" style="color: #6b7280; margin-right: 15px; text-decoration: none; font-weight: bold;">Batal</a>
                        <button type="submit" style="background-color: #2563eb; color: white; padding: 8px 20px; border: none; border-radius: 5px; font-weight: bold; cursor: pointer;">
                            Perbarui Data
                        </button>
                    </div>

                </form>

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
<?php endif; ?><?php /**PATH C:\xampp\htdocs\uas-gym-app\uas-gym-app\resources\views/trainers/edit.blade.php ENDPATH**/ ?>