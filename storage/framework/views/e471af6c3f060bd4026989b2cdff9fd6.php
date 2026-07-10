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
            <?php echo e(Auth::user()->role === 'admin' ? 'Input Pendaftaran Member (Admin)' : 'Pilih Paket Membership'); ?>

        </h2>
     <?php $__env->endSlot(); ?>

    <div class="py-12">
        <div class="max-w-4xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg" style="padding: 30px; border: 1px solid #e5e7eb;">
                
                <div style="margin-bottom: 25px; border-bottom: 2px solid #f3f4f6; padding-bottom: 15px;">
                    <h3 style="font-size: 20px; font-weight: bold; color: #111827; margin-bottom: 5px;">
                        <?php echo e(Auth::user()->role === 'admin' ? 'Registrasi Gym Offline 📝' : 'Mulai Latihan Sekarang! 🏋️‍♂️'); ?>

                    </h3>
                    <p style="color: #6b7280; font-size: 14px;">
                        <?php echo e(Auth::user()->role === 'admin' ? 'Pilih member dan paket yang ingin diaktifkan melalui sistem kasir.' : 'Silakan pilih paket gym dan personal trainer yang sesuai dengan kebutuhan fitness kamu.'); ?>

                    </p>
                </div>

                <form action="<?php echo e(route('subscriptions.store')); ?>" method="POST">
                    <?php echo csrf_field(); ?>

                    <?php if(Auth::user()->role === 'admin'): ?>
                        <div style="margin-bottom: 20px;">
                            <label style="display: block; font-weight: bold; color: #374151; margin-bottom: 8px; font-size: 14px;">
                                Pilih Akun Member <span style="color: #dc2626;">*</span>
                            </label>
                            <select name="user_id" id="user_id_select" required 
                                    style="width: 100%; padding: 10px; border: 1px solid #d1d5db; border-radius: 6px; color: #1f2937; background-color: #fff;">
                                <option value="">-- Pilih Member Gym --</option>
                                <?php $__currentLoopData = \App\Models\User::where('role', 'member')->get(); $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $member): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                                    <option value="<?php echo e($member->id); ?>" <?php echo e(old('user_id') == $member->id ? 'selected' : ''); ?>>
                                        <?php echo e($member->name); ?> (ID: #00<?php echo e($member->id); ?>)
                                    </option>
                                <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                            </select>
                            <?php $__errorArgs = ['user_id'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?>
                                <span style="color: #dc2626; font-size: 13px; margin-top: 5px; display: block;"><?php echo e($message); ?></span>
                            <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>
                        </div>
                    <?php endif; ?>

                    <div style="margin-bottom: 20px;">
                        <label style="display: block; font-weight: bold; color: #374151; margin-bottom: 8px; font-size: 14px;">
                            Pilih Paket Membership <span style="color: #dc2626;">*</span>
                        </label>
                        <select name="package_id" required 
                                style="width: 100%; padding: 10px; border: 1px solid #d1d5db; border-radius: 6px; color: #1f2937; background-color: #fff;">
                            <option value="">-- Pilih Paket --</option>
                            <?php $__currentLoopData = $packages; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $package): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                                <option value="<?php echo e($package->id); ?>" <?php echo e(old('package_id') == $package->id ? 'selected' : ''); ?>>
                                    <?php echo e($package->name); ?> - Rp<?php echo e(number_format($package->price, 0, ',', '.')); ?>

                                </option>
                            <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                        </select>
                        <?php $__errorArgs = ['package_id'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?>
                            <span style="color: #dc2626; font-size: 13px; margin-top: 5px; display: block;"><?php echo e($message); ?></span>
                        <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>
                    </div>

                    <div style="margin-bottom: 25px;">
                        <label style="display: block; font-weight: bold; color: #374151; margin-bottom: 8px; font-size: 14px;">
                            Pilih Personal Trainer <span style="color: #6b7280; font-weight: normal;">(Opsional)</span>
                        </label>
                        <select name="trainer_id" 
                                style="width: 100%; padding: 10px; border: 1px solid #d1d5db; border-radius: 6px; color: #1f2937; background-color: #fff;">
                            <option value="Latihan Mandiri">Latihan Mandiri (Tanpa Trainer)</option>
                            <?php $__currentLoopData = $trainers; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $trainer): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                                <option value="<?php echo e($trainer->id); ?>" <?php echo e(old('trainer_id') == $trainer->id ? 'selected' : ''); ?>>
                                    <?php echo e($trainer->name); ?> (Spesialis: <?php echo e($trainer->specialty ?? 'Gym Expert'); ?>)
                                </option>
                            <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                        </select>
                        <?php $__errorArgs = ['trainer_id'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?>
                            <span style="color: #dc2626; font-size: 13px; margin-top: 5px; display: block;"><?php echo e($message); ?></span>
                        <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>
                    </div>

                    <div style="margin-bottom: 20px;">
                        <label style="display: block; font-weight: bold; color: #374151; margin-bottom: 8px; font-size: 14px;">
                            Nomor HP / WhatsApp Member <span style="color: #dc2626;">*</span>
                        </label>
                        <input type="text" name="no_hp" id="no_hp_input" required 
                               placeholder="Contoh: 081234567890"
                               value="<?php echo e(old('no_hp', Auth::user()->role === 'member' ? Auth::user()->no_hp : '')); ?>"
                               style="width: 100%; padding: 10px; border: 1px solid #d1d5db; border-radius: 6px; color: #1f2937; background-color: #fff;">
                        <?php $__errorArgs = ['no_hp'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?>
                            <span style="color: #dc2626; font-size: 13px; margin-top: 5px; display: block;"><?php echo e($message); ?></span>
                        <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>
                    </div>

                    <div style="display: flex; justify-content: flex-end; gap: 12px; margin-top: 30px; border-top: 1px solid #f3f4f6; padding-top: 20px;">
                        
                        <a href="<?php echo e(route('dashboard')); ?>" 
                           style="display: inline-block; padding: 10px 20px; background-color: #f3f4f6; color: #374151; font-weight: bold; border-radius: 6px; text-decoration: none; border: 1px solid #d1d5db; font-size: 14px; transition: background 0.1s;">
                            Batal
                        </a>

                        <button type="submit" 
                                style="padding: 10px 25px; background-color: #2563eb; color: white; font-weight: bold; border-radius: 6px; border: none; cursor: pointer; font-size: 14px; box-shadow: 0 2px 4px rgba(0,0,0,0.1); transition: background 0.15s ease-in-out;"
                                onmouseover="this.style.backgroundColor='#1d4ed8'"
                                onmouseout="this.style.backgroundColor='#2563eb'">
                            <?php echo e(Auth::user()->role === 'admin' ? 'Daftarkan Member 📝' : 'Aktivasi Membership 🚀'); ?>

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
<?php endif; ?>

<script>
    document.addEventListener('DOMContentLoaded', function () {
        const userSelect = document.getElementById('user_id_select');
        const noHpInput = document.getElementById('no_hp_input');

        if (userSelect && noHpInput) {
            const memberPhoneMap = {
                <?php $__currentLoopData = \App\Models\User::where('role', 'member')->get(); $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $member): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                    "<?php echo e($member->id); ?>": "<?php echo e($member->no_hp); ?>",
                <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
            };

            userSelect.addEventListener('change', function () {
                const selectedUserId = this.value;
                if (selectedUserId && memberPhoneMap[selectedUserId]) {
                    noHpInput.value = memberPhoneMap[selectedUserId];
                } else {
                    noHpInput.value = '';
                }
            });
        }
    });
</script><?php /**PATH C:\xampp\htdocs\uas-gym-app\uas-gym-app\resources\views/subscriptions/create.blade.php ENDPATH**/ ?>