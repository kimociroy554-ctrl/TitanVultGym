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
            <?php echo e(__('Dashboard ')); ?> - <?php echo e(strtoupper(Auth::user()->role)); ?>

        </h2>
     <?php $__env->endSlot(); ?>

    <div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            
            <?php if(Auth::user()->role === 'admin'): ?>
                <div class="bg-white p-6 shadow sm:rounded-lg mb-6">
                    <h3 class="text-lg font-bold text-gray-900 mb-2">Selamat Datang Kembali, Admin TitanVaultGym! 👋</h3>
                    <p class="text-gray-600">Semua sistem terpantau normal. Gunakan menu navigasi di atas untuk mengelola data operasional gym.</p>
                </div>

                <div style="display: grid; grid-template-columns: repeat(auto-fit, minmax(220px, 1fr)); gap: 20px;">
                    <div style="background: white; padding: 20px; border-radius: 8px; shadow: sm; border-left: 5px solid #2563eb;">
                        <span style="color: #6b7280; font-size: 14px; font-weight: bold; display:block;">TOTAL TRAINERS</span>
                        <span style="font-size: 28px; font-weight: bold; color: #1f2937;"><?php echo e($totalTrainers); ?> Orang</span>
                    </div>
                    <div style="background: white; padding: 20px; border-radius: 8px; shadow: sm; border-left: 5px solid #16a34a;">
                        <span style="color: #6b7280; font-size: 14px; font-weight: bold; display:block;">TOTAL MEMBER GYM</span>
                        <span style="font-size: 28px; font-weight: bold; color: #1f2937;"><?php echo e($totalMembers); ?> Member</span>
                    </div>
                    <div style="background: white; padding: 20px; border-radius: 8px; shadow: sm; border-left: 5px solid #d97706;">
                        <span style="color: #6b7280; font-size: 14px; font-weight: bold; display:block;">VARIAN PAKET GYM</span>
                        <span style="font-size: 28px; font-weight: bold; color: #1f2937;"><?php echo e($totalPackages); ?> Paket</span>
                    </div>
                    <div style="background: white; padding: 20px; border-radius: 8px; shadow: sm; border-left: 5px solid #7c3aed;">
                        <span style="color: #6b7280; font-size: 14px; font-weight: bold; display:block;">LANGGANAN AKTIF</span>
                        <span style="font-size: 28px; font-weight: bold; color: #1f2937;"><?php echo e($totalActiveSubs); ?> Transaksi</span>
                    </div>
                </div>

            <?php else: ?>
                <?php
                    // 1. Ambil nama paket (utamakan hasil edit admin di tabel users)
                    $namaPaket = Auth::user()->jenis_paket ?? ($mySubscription ? $mySubscription->package->name : null);
                    
                    // 2. Ambil tanggal mulai gabung (Jadikan patokan TUNGGAL dari created_at user agar sama dengan tabel admin)
                    $tanggalMulai = Auth::user()->created_at;
                    
                    // 3. Hitung otomatis tanggal habis kontrak BERDASARKAN tanggal mulai
                    $tanggalHabis = null;
                    if ($tanggalMulai) {
                        $tanggalMulaiCarbon = \Carbon\Carbon::parse($tanggalMulai);
                        
                        // Jika paket mengandung kata 'tahun', tambah 1 tahun
                        if ($namaPaket && str_contains(strtolower($namaPaket), 'tahun')) {
                            $tanggalHabis = $tanggalMulaiCarbon->copy()->addYear();
                        } else {
                            // Untuk Umum, Pelajar, Couple, atau Bulanan -> otomatis tambah 1 bulan agar sinkron!
                            $tanggalHabis = $tanggalMulaiCarbon->copy()->addMonth();
                        }
                    } elseif ($mySubscription) {
                        // Fallback aman jika created_at kosong
                        $tanggalMulai = $mySubscription->start_date;
                        $tanggalHabis = $mySubscription->end_date;
                    }
                ?>

                <div class="bg-white p-6 shadow sm:rounded-lg mb-6">
                    <h3 class="text-xl font-bold text-gray-900 mb-2">Halo, <?php echo e(Auth::user()->name); ?>! Kelola Latihanmu Di Sini 💪</h3>
                    <p class="text-gray-600">Selamat datang di member area TitanVaultGym. Berikut adalah detail status kepesertaan gym kamu saat ini.</p>
                </div>

                <div style="display: grid; grid-template-columns: 1fr 2fr; gap: 20px;">
                    
                    <div style="background: linear-gradient(135deg, #1e3a8a, #3b82f6); color: white; padding: 25px; border-radius: 15px; position: relative; overflow: hidden; box-shadow: 0 4px 15px rgba(0,0,0,0.1);">
                        <div style="font-size: 12px; letter-spacing: 2px; font-weight: bold; margin-bottom: 20px;">MEMBER DIGITAL CARD</div>
                        <div style="font-size: 22px; font-weight: bold; margin-bottom: 5px;"><?php echo e(Auth::user()->name); ?></div>
                        <div style="font-size: 14px; opacity: 0.8; margin-bottom: 30px;">ID Member: #00<?php echo e(Auth::user()->id); ?></div>
                        
                        <div style="display: flex; justify-content: space-between; align-items: center;">
                            <div>
                                <div style="font-size: 11px; opacity: 0.7;">STATUS MEMBERSHIP</div>
                                <div style="font-weight: bold; font-size: 16px;">
                                    <?php echo e(Auth::user()->jenis_paket ? 'AKTIF' : ($mySubscription ? strtoupper($mySubscription->status) : 'BELUM AKTIF')); ?>

                                </div>
                            </div>
                            <div style="background: rgba(255,255,255,0.2); padding: 5px 15px; border-radius: 20px; font-size: 12px; font-weight: bold;">
                                TitanVaultGym
                            </div>
                        </div>
                    </div>

                    <div class="bg-white p-6 shadow sm:rounded-lg" style="border: 1px solid #e5e7eb;">
                        <h4 class="font-bold text-lg text-gray-800 mb-4" style="border-bottom: 2px solid #f3f4f6; padding-bottom: 10px;">Informasi Paket Gym Kamu</h4>
                        
                        <?php if(Auth::user()->jenis_paket || $mySubscription): ?>
                            <table style="width: 100%; border-collapse: collapse; text-align: left;">
                                <tr style="border-bottom: 1px solid #f3f4f6;">
                                    <td style="padding: 10px 0; color: #6b7280; font-weight: bold;">Paket yang Diambil</td>
                                    <td style="padding: 10px 0; font-weight: bold; color: #1e3a8a;"><?php echo e($namaPaket); ?></td>
                                </tr>
                                <tr style="border-bottom: 1px solid #f3f4f6;">
                                    <td style="padding: 10px 0; color: #6b7280; font-weight: bold;">Mulai Aktif</td>
                                    <td style="padding: 10px 0;"><?php echo e($tanggalMulai ? \Carbon\Carbon::parse($tanggalMulai)->format('d F Y') : '-'); ?></td>
                                </tr>
                                <tr style="border-bottom: 1px solid #f3f4f6;">
                                    <td style="padding: 10px 0; color: #6b7280; font-weight: bold;">Habis Kontrak</td>
                                    <td style="padding: 10px 0; color: #dc2626; font-weight: bold;"><?php echo e($tanggalHabis ? \Carbon\Carbon::parse($tanggalHabis)->format('d F Y') : '-'); ?></td>
                                </tr>
                                <tr>
                                    <td style="padding: 10px 0; color: #6b7280; font-weight: bold;">Personal Trainer (PT)</td>
                                    <td style="padding: 10px 0; color: #16a34a; font-weight: bold;">
                                        <?php echo e($mySubscription->trainer->name ?? 'Latihan Mandiri (Tanpa PT)'); ?>

                                    </td>
                                </tr>
                            </table>
                        <?php else: ?>
                            <div style="text-align: center; padding: 20px 10px; color: #6b7280; font-style: italic;">
                                Kamu belum terdaftar di paket langganan apapun masbro. <br> 
                                Silakan hubungi admin di kasir atau aktifkan paket pilihanmu secara mandiri di bawah ini!
                                
                                <div style="margin-top: 25px; font-style: normal;">
                                    <a href="<?php echo e(route('subscriptions.create')); ?>" 
                                       style="display: inline-block; width: 100%; text-align: center; background-color: #2563eb; color: white; font-weight: bold; padding: 12px 24px; border-radius: 8px; box-shadow: 0 4px 6px rgba(0,0,0,0.05); text-decoration: none; transition: background 0.15s ease-in-out;"
                                       onmouseover="this.style.backgroundColor='#1d4ed8'"
                                       onmouseout="this.style.backgroundColor='#2563eb'">
                                         Pilih & Aktifkan Paket Mandiri 🚀
                                    </a>
                                </div>
                            </div>
                        <?php endif; ?>
                    </div>

                </div>
            <?php endif; ?>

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
<?php endif; ?><?php /**PATH C:\xampp\htdocs\uas-gym-app\uas-gym-app\resources\views/dashboard.blade.php ENDPATH**/ ?>