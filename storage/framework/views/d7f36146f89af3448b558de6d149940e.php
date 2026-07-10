<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Edit Member - TitanVaultGym</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">

    <style>
        body {
            font-family: 'Plus Jakarta Sans', sans-serif;
            background-color: #0b111e;
            color: #ffffff;
            min-height: 100vh;
        }
        .edit-container {
            max-width: 600px;
            margin: 50px auto;
        }
        .card-custom {
            background-color: #111827;
            border: 1px solid #1f2937;
            border-radius: 16px;
            padding: 30px;
        }
        .form-control, .form-select {
            background-color: #1f2937;
            border: 1px solid #374151;
            color: #ffffff;
            border-radius: 8px;
        }
        .form-control:focus, .form-select:focus {
            background-color: #1f2937;
            border-color: #3b82f6;
            color: #ffffff;
            box-shadow: 0 0 0 0.25rem rgba(59, 130, 246, 0.25);
        }
        .form-label {
            color: #9ca3af;
            font-weight: 500;
        }
    </style>
</head>
<body>

    <div class="container py-5">
        <div class="edit-container">
            
            <div class="d-flex align-items-center mb-4">
                <a href="<?php echo e(route('members.index')); ?>" class="btn btn-outline-secondary btn-sm me-3 rounded-circle">
                    <i class="fa-solid fa-arrow-left"></i>
                </a>
                <h4 class="fw-bold m-0 text-uppercase tracking-wide"><i class="fa-solid fa-user-pen text-primary me-2"></i>Edit Data Member</h4>
            </div>

            <div class="card-custom shadow-sm">
                <form action="<?php echo e(route('members.update', $member->id)); ?>" method="POST">
                    <?php echo csrf_field(); ?>
                    <?php echo method_field('PUT'); ?>

                    <div class="mb-3">
                        <label class="form-label">Nama Member</label>
                        <input type="text" class="form-control" name="name" value="<?php echo e(old('name', $member->name)); ?>" required autocomplete="off">
                    </div>

                    <div class="mb-3">
                        <label class="form-label">No. HP</label>
                        <input type="text" class="form-control" name="no_hp" value="<?php echo e(old('no_hp', $member->no_hp)); ?>" required>
                    </div>

                    <div class="mb-3">
                        <label class="form-label">Jenis Paket Membership</label>
                        <select name="jenis_paket" id="jenis_paket" class="form-select" required>
                            <option value="">-- Pilih Jenis Paket --</option>
                            <option value="Umum" <?php echo e(old('jenis_paket', $member->jenis_paket) == 'Umum' ? 'selected' : ''); ?>>Umum</option>
                            <option value="Pelajar" <?php echo e(old('jenis_paket', $member->jenis_paket) == 'Pelajar' ? 'selected' : ''); ?>>Pelajar</option>
                            <option value="Couple" <?php echo e(old('jenis_paket', $member->jenis_paket) == 'Couple' ? 'selected' : ''); ?>>Couple</option>
                        </select>
                    </div>

                    <div class="mb-4">
                        <label class="form-label">Tanggal Mulai Gabung</label>
                        <input type="date" class="form-control" name="tanggal_gabung" value="<?php echo e(old('tanggal_gabung', $member->tanggal_gabung ? \Carbon\Carbon::parse($member->tanggal_gabung)->format('Y-m-d') : '')); ?>" required>
                    </div>

                    <div class="d-grid gap-2 d-md-flex justify-content-md-end">
                        <a href="<?php echo e(route('members.index')); ?>" class="btn btn-outline-light px-4">Batal</a>
                        <button type="submit" class="btn btn-primary px-4">
                            <i class="fa-solid fa-floppy-disk me-2"></i>Simpan Perubahan
                        </button>
                    </div>
                </form>
            </div>

        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html><?php /**PATH C:\xampp\htdocs\uas-gym-app\uas-gym-app\resources\views/members/edit.blade.php ENDPATH**/ ?>