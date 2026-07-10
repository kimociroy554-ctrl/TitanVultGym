<svg <?php echo e($attributes); ?> xmlns="http://www.w3.org/2000/svg" viewBox="0 0 64 64" fill="none">
    <!-- Batang Besi Barbell Tengah -->
    <rect x="12" y="28" width="40" height="8" rx="2" fill="url(#ironGradient)" />
    
    <!-- Pengunci Plat Kiri & Kanan -->
    <rect x="12" y="25" width="2" height="14" rx="1" fill="#cbd5e1" />
    <rect x="50" y="25" width="2" height="14" rx="1" fill="#cbd5e1" />

    <!-- Plat Beban Dalam (Besar - Warna Biru Neon khas TitanVault) -->
    <rect x="7" y="14" width="5" height="36" rx="2.5" fill="url(#neonBlueGym)" />
    <rect x="52" y="14" width="5" height="36" rx="2.5" fill="url(#neonBlueGym)" />

    <!-- Plat Beban Luar (Kecil - Warna Biru Gelap) -->
    <rect x="2" y="19" width="5" height="26" rx="2" fill="url(#darkBlueGym)" />
    <rect x="57" y="19" width="5" height="26" rx="2" fill="url(#darkBlueGym)" />

    <!-- Definisi Efek Gradasi Pewarnaan Besi & Neon -->
    <defs>
        <!-- Gradasi Efek Besi Chrome Metalik -->
        <linearGradient id="ironGradient" x1="12" y1="28" x2="52" y2="28" gradientUnits="userSpaceOnUse">
            <stop offset="0%" stop-color="#94a3b8" />
            <stop offset="30%" stop-color="#e2e8f0" />
            <stop offset="70%" stop-color="#cbd5e1" />
            <stop offset="100%" stop-color="#475569" />
        </linearGradient>
        
        <!-- Gradasi Biru Neon Khas Aplikasi Modern -->
        <linearGradient id="neonBlueGym" x1="7" y1="14" x2="12" y2="50" gradientUnits="userSpaceOnUse">
            <stop offset="0%" stop-color="#3b82f6" />
            <stop offset="100%" stop-color="#1d4ed8" />
        </linearGradient>

        <!-- Gradasi Plat Luar -->
        <linearGradient id="darkBlueGym" x1="2" y1="19" x2="7" y2="45" gradientUnits="userSpaceOnUse">
            <stop offset="0%" stop-color="#1d4ed8" />
            <stop offset="100%" stop-color="#1e40af" />
        </linearGradient>
    </defs>
</svg><?php /**PATH C:\xampp\htdocs\uas-gym-app\uas-gym-app\resources\views/components/application-logo.blade.php ENDPATH**/ ?>