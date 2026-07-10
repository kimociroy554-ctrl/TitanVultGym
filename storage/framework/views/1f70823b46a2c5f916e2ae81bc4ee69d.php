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
            <?php echo e(__('Invoice Pembayaran Gym')); ?>

        </h2>
     <?php $__env->endSlot(); ?>

    <div style="display: flex; justify-content: center; align-items: center; padding: 40px 20px; font-family: 'Segoe UI', Roboto, sans-serif; background-color: #f8fafc;">
        
        <div style="width: 100%; max-width: 500px; background: #ffffff; padding: 30px; border-radius: 16px; box-shadow: 0 10px 25px rgba(0, 0, 0, 0.05); border: 1px solid #e2e8f0;">
            
            <div style="text-center: center; text-align: center; margin-bottom: 25px;">
                <p style="margin: 0; font-size: 12px; text-transform: uppercase; letter-spacing: 1.5px; color: #64748b; font-weight: 700;">Total Tagihan</p>
                <h1 style="margin: 8px 0; font-size: 32px; font-weight: 800; color: #1e293b;">
                    Rp<?php echo e(number_format($package->price ?? 0, 0, ',', '.')); ?>

                </h1>
                <span style="display: inline-block; background-color: #fef3c7; color: #d97706; font-size: 12px; font-weight: 700; padding: 6px 16px; border-radius: 50px; margin-top: 4px;">
                    Menunggu Pembayaran ⏳
                </span>
            </div>

            <div style="background-color: #f1f5f9; padding: 15px; border-radius: 10px; margin-bottom: 25px; border: 1px solid #e2e8f0;">
                <h4 style="margin: 0 0 10px 0; font-size: 13px; font-weight: 700; color: #475569;">Ringkasan Membership:</h4>
                <div style="display: flex; justify-content: space-between; font-size: 14px; margin-bottom: 6px; color: #64748b;">
                    <span>Paket Gym:</span>
                    <strong style="color: #0f172a;"><?php echo e($package->name ?? 'Paket Pilihan'); ?></strong>
                </div>
                <div style="display: flex; justify-content: space-between; font-size: 14px; color: #64748b;">
                    <span>Personal Trainer:</span>
                    <strong style="color: #0f172a;"><?php echo e($trainer->name ?? 'Latihan Mandiri (Tanpa PT)'); ?></strong>
                </div>
            </div>

            <form action="<?php echo e(route('subscriptions.pay', $subscription->id)); ?>" method="POST">
                <?php echo csrf_field(); ?>

                <div style="margin-bottom: 20px;">
                    <label style="display: block; font-size: 11px; font-weight: 700; color: #94a3b8; text-transform: uppercase; letter-spacing: 1px; margin-bottom: 8px;">
                        Pilihan Metode Transfer Bank:
                    </label>
                    
                    <label class="payment-card" style="display: flex; align-items: center; padding: 14px; border: 2px solid #2563eb; background-color: #eff6ff; border-radius: 12px; cursor: pointer; transition: all 0.2s;">
                        <input type="radio" name="payment_method" value="BCA" checked style="width: 18px; height: 18px; margin-right: 15px; cursor: pointer;">
                        <div style="background-color: #2563eb; color: #ffffff; font-weight: 900; font-size: 11px; padding: 5px 12px; border-radius: 6px; margin-right: 15px; letter-spacing: 0.5px;">
                            BCA
                        </div>
                        <div>
                            <small style="display: block; font-size: 11px; color: #64748b; margin-bottom: 2px;">Nomor Virtual Account</small>
                            <span style="font-family: monospace; font-weight: 700; font-size: 15px; color: #0f172a; letter-spacing: 0.5px;">8830 0821 2345 6789</span>
                        </div>
                    </label>
                </div>

                <div style="margin-bottom: 30px;">
                    <label style="display: block; font-size: 11px; font-weight: 700; color: #94a3b8; text-transform: uppercase; letter-spacing: 1px; margin-bottom: 8px;">
                        Pilihan Metode E-Wallet / QRIS:
                    </label>
                    
                    <label class="payment-card" style="display: flex; align-items: center; padding: 14px; border: 1px solid #cbd5e1; background-color: #ffffff; border-radius: 12px; cursor: pointer; transition: all 0.2s; margin-bottom: 10px;">
                        <input type="radio" name="payment_method" value="GOPAY" style="width: 18px; height: 18px; margin-right: 15px; cursor: pointer;">
                        <div style="background-color: #00AED6; color: #ffffff; font-weight: 900; font-size: 11px; padding: 5px 12px; border-radius: 6px; margin-right: 15px; min-width: 60px; text-align: center;">
                            GOPAY
                        </div>
                        <div>
                            <span style="display: block; font-weight: 700; font-size: 14px; color: #0f172a;">Scan QR / App Instan</span>
                            <small style="font-size: 11px; color: #94a3b8;">Konfirmasi Otomatis</small>
                        </div>
                    </label>

                    <label class="payment-card" style="display: flex; align-items: center; padding: 14px; border: 1px solid #cbd5e1; background-color: #ffffff; border-radius: 12px; cursor: pointer; transition: all 0.2s; margin-bottom: 10px;">
                        <input type="radio" name="payment_method" value="DANA" style="width: 18px; height: 18px; margin-right: 15px; cursor: pointer;">
                        <div style="background-color: #118EEA; color: #ffffff; font-weight: 900; font-size: 11px; padding: 5px 12px; border-radius: 6px; margin-right: 15px; min-width: 60px; text-align: center;">
                            DANA
                        </div>
                        <div>
                            <span style="display: block; font-weight: 700; font-size: 14px; color: #0f172a;">Bayar Pakai No. HP</span>
                            <small style="font-size: 11px; color: #94a3b8;">Koneksi akun DANA instan</small>
                        </div>
                    </label>

                    <label class="payment-card" style="display: flex; align-items: center; padding: 14px; border: 1px solid #cbd5e1; background-color: #ffffff; border-radius: 12px; cursor: pointer; transition: all 0.2s;">
                        <input type="radio" name="payment_method" value="QRIS" style="width: 18px; height: 18px; margin-right: 15px; cursor: pointer;">
                        <div style="background-color: #7c3aed; color: #ffffff; font-weight: 900; font-size: 11px; padding: 5px 12px; border-radius: 6px; margin-right: 15px; min-width: 60px; text-align: center;">
                            QRIS
                        </div>
                        <div>
                            <span style="display: block; font-weight: 700; font-size: 14px; color: #0f172a;">Semua M-Banking / E-Wallet</span>
                            <small style="font-size: 11px; color: #94a3b8;">OVO, ShopeePay, LinkAja, dll.</small>
                        </div>
                    </label>
                </div>

                <button type="submit" style="width: 100%; background-color: #10b981; color: #ffffff; border: none; padding: 14px 20px; font-size: 15px; font-weight: 700; text-transform: uppercase; letter-spacing: 1px; border-radius: 12px; cursor: pointer; box-shadow: 0 4px 12px rgba(16, 185, 129, 0.2); transition: background-color 0.2s;">
                    Konfirmasi & Bayar Sekarang 🚀
                </button>
            </form>
        </div>
    </div>

    <script>
        document.querySelectorAll('input[name="payment_method"]').forEach(radio => {
            radio.addEventListener('change', function() {
                // Kembalikan semua kartu ke desain normal (putih, border abu-abu)
                document.querySelectorAll('.payment-card').forEach(card => {
                    card.style.border = "1px solid #cbd5e1";
                    card.style.backgroundColor = "#ffffff";
                });
                
                // Jika aktif/diklik, ubah bodi kartu jadi biru terang ber-border tebal
                if (this.checked) {
                    const selectedCard = this.closest('.payment-card');
                    selectedCard.style.border = "2px solid #2563eb";
                    selectedCard.style.backgroundColor = "#eff6ff";
                }
            });
        });
    </script>
 <?php echo $__env->renderComponent(); ?>
<?php endif; ?>
<?php if (isset($__attributesOriginal9ac128a9029c0e4701924bd2d73d7f54)): ?>
<?php $attributes = $__attributesOriginal9ac128a9029c0e4701924bd2d73d7f54; ?>
<?php unset($__attributesOriginal9ac128a9029c0e4701924bd2d73d7f54); ?>
<?php endif; ?>
<?php if (isset($__componentOriginal9ac128a9029c0e4701924bd2d73d7f54)): ?>
<?php $component = $__componentOriginal9ac128a9029c0e4701924bd2d73d7f54; ?>
<?php unset($__componentOriginal9ac128a9029c0e4701924bd2d73d7f54); ?>
<?php endif; ?><?php /**PATH C:\xampp\htdocs\uas-gym-app\uas-gym-app\resources\views/subscriptions/payment.blade.php ENDPATH**/ ?>