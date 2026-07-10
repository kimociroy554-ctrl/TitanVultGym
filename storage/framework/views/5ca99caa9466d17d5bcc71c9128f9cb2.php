<!DOCTYPE html>
<html lang="<?php echo e(str_replace('_', '-', app()->getLocale())); ?>">
    <head>
        <meta charset="utf-8">
        <meta name="viewport" content="width=device-width, initial-scale=1">
        <meta name="csrf-token" content="<?php echo e(csrf_token()); ?>">

        <title><?php echo e(config('app.name', 'TitanVaultGym')); ?></title>

        <link rel="preconnect" href="https://fonts.bunny.net">
        <link href="https://fonts.bunny.net/css?family=figtree:400,500,600&display=swap" rel="stylesheet" />
        <?php echo app('Illuminate\Foundation\Vite')(['resources/css/app.css', 'resources/js/app.js']); ?>

        <style>
            /* 1. Mengubah Background Dasar Aplikasi */
            body, .min-h-screen {
                background: #090d16 !important;
                background-image: radial-gradient(circle at top right, rgba(37, 99, 235, 0.15), transparent 45%), 
                                  radial-gradient(circle at bottom left, rgba(168, 85, 247, 0.08), transparent 40%) !important;
                color: #f8fafc !important;
            }

            /* 2. Menyulap Navbar Atas Menjadi Transparan Mewah */
            nav, .bg-white {
                background-color: rgba(15, 23, 42, 0.7) !important;
                backdrop-filter: blur(12px) !important;
                -webkit-backdrop-filter: blur(12px) !important;
                border-color: rgba(51, 65, 85, 0.4) !important;
            }

            /* 3. MEMAKSA Card Putih & Inline Style 'background: white' Menjadi Efek Kaca Gelap */
            div[style*="background: white"], 
            div[style*="background:white"],
            .bg-white.overflow-hidden.shadow-sm {
                background: rgba(22, 30, 49, 0.5) !important;
                backdrop-filter: blur(16px) !important;
                -webkit-backdrop-filter: blur(16px) !important;
                border: 1px solid rgba(255, 255, 255, 0.08) !important;
                box-shadow: 0 15px 35px -5px rgba(0, 0, 0, 0.6) !important;
            }

            /* 4. Menyelaraskan Semua Warna Teks Agar Terbaca Sempurna */
            h2, h3, p, th, td, label {
                color: #f1f5f9 !important;
            }
            
            /* Memastikan teks hitam bawaan berubah jadi putih abu-abu */
            span[style*="color: #1f2937"], .text-gray-800, .text-gray-900 {
                color: #ffffff !important;
            }

            /* Menjaga teks keterangan/label kecil tetap abu-abu proporsional */
            span[style*="color: #6b7280"], .text-gray-500, .text-gray-600 {
                color: #94a3b8 !important;
            }

            /* 5. Mengubah Desain Input Form (Halaman Tambah & Edit) Biar Selaras */
            input, select, textarea {
                background-color: rgba(15, 23, 42, 0.6) !important;
                border-color: rgba(255, 255, 255, 0.1) !important;
                color: #ffffff !important;
            }
            input::placeholder {
                color: #475569 !important;
            }

            /* 6. Header Sub-Menu Halaman */
            header {
                background: rgba(15, 23, 42, 0.4) !important;
                border-bottom: 1px solid rgba(255, 255, 255, 0.05) !important;
            }
        </style>
    </head>
    <body class="font-sans antialiased">
        <div class="min-h-screen">
            <?php echo $__env->make('layouts.navigation', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?>

            <?php if(isset($header)): ?>
                <header class="shadow-sm">
                    <div class="max-w-7xl mx-auto py-6 px-4 sm:px-6 lg:px-8">
                        <?php echo e($header); ?>

                    </div>
                </header>
            <?php endif; ?>

            <main>
                <?php echo e($slot); ?>

            </main>
        </div>
    </body>
</html><?php /**PATH C:\xampp\htdocs\uas-gym-app\uas-gym-app\resources\views/layouts/app.blade.php ENDPATH**/ ?>