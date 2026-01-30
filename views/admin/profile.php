<?php require BASE_PATH . '/views/layouts/header.php'; ?>

<div class="d-flex">
    <?php require BASE_PATH . '/views/layouts/sidebar.php'; ?>

    <div class="w-100 bg-light">
        <?php require BASE_PATH . '/views/layouts/navbar.php'; ?>
        
        <div class="container p-4">
            <h2 class="mb-4"><i class="fas fa-user-shield"></i> Pengaturan Akun Admin</h2>

            <!-- NOTIFIKASI -->
            <?php if(isset($_SESSION['success'])): ?>
                <div class="alert alert-success alert-dismissible fade show">
                    <?= $_SESSION['success']; unset($_SESSION['success']); ?>
                    <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                </div>
            <?php endif; ?>
            <?php if(isset($_SESSION['error'])): ?>
                <div class="alert alert-danger alert-dismissible fade show">
                    <?= $_SESSION['error']; unset($_SESSION['error']); ?>
                    <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                </div>
            <?php endif; ?>

            <div class="row mb-4">
                <!-- KOLOM KIRI: INFO ADMIN -->
                <div class="col-md-5 mb-4 mb-md-0">
                    <div class="card shadow-sm border-0 h-100">
                        <div class="card-body text-center p-5">
                            <div class="bg-danger text-white rounded-circle d-flex align-items-center justify-content-center mx-auto mb-3" style="width: 100px; height: 100px; font-size: 40px;">
                                <i class="fas fa-user-shield"></i>
                            </div>
                            <h4 class="fw-bold"><?= $_SESSION['nama'] ?? 'Admin' ?></h4>
                            <p class="text-muted mb-2"><?= $_SESSION['email'] ?? '-' ?></p>
                            <span class="badge bg-danger text-uppercase px-3 py-2">
                                ADMINISTRATOR
                            </span>
                            
                            <hr class="my-4">
                            
                            <div class="text-start">
                                <label class="small text-muted fw-bold">User ID System</label>
                                <p class="fw-bold">#<?= $_SESSION['user_id'] ?></p>
                                
                                <label class="small text-muted fw-bold">Terdaftar Sejak</label>
                                <p class="fw-bold"><?= isset($_SESSION['joined_at']) ? date('d F Y', strtotime($_SESSION['joined_at'])) : '-' ?></p>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- KOLOM KANAN: KEAMANAN (GANTI PASSWORD) -->
                <div class="col-md-7">
                    <div class="card shadow-sm border-0 h-100">
                        <div class="card-header bg-white py-3 border-bottom">
                            <h5 class="mb-0 fw-bold text-danger"><i class="fas fa-key me-2"></i> Keamanan Akun</h5>
                        </div>
                        <div class="card-body p-4">
                            <div class="alert alert-warning small mb-4">
                                <i class="fas fa-exclamation-circle me-1"></i> Demi keamanan sistem parkir, mohon ganti password secara berkala. Gunakan kombinasi huruf dan angka.
                            </div>

                            <form action="/smk_parkir/profile/update" method="POST">
                                <!-- Password Lama -->
                                <div class="mb-3">
                                    <label class="form-label text-muted">Password Saat Ini</label>
                                    <div class="input-group">
                                        <span class="input-group-text bg-light"><i class="fas fa-lock"></i></span>
                                        <input type="password" name="old_password" class="form-control" required>
                                    </div>
                                </div>

                                <!-- Password Baru -->
                                <div class="mb-3">
                                    <label class="form-label text-muted">Password Baru</label>
                                    <div class="input-group">
                                        <span class="input-group-text bg-light"><i class="fas fa-key"></i></span>
                                        <input type="password" name="new_password" class="form-control" required minlength="6">
                                    </div>
                                </div>

                                <!-- Konfirmasi Password -->
                                <div class="mb-4">
                                    <label class="form-label text-muted">Ulangi Password Baru</label>
                                    <div class="input-group">
                                        <span class="input-group-text bg-light"><i class="fas fa-check-circle"></i></span>
                                        <input type="password" name="confirm_password" class="form-control" required minlength="6">
                                    </div>
                                </div>

                                <div class="d-grid">
                                    <button type="submit" class="btn btn-danger py-2 fw-bold">
                                        <i class="fas fa-save me-2"></i> UPDATE PASSWORD
                                    </button>
                                </div>
                            </form>
                        </div>
                    </div>
                </div>
            </div>

            <!-- BAGIAN BARU: MANAJEMEN PETUGAS PARKIR -->
            <div class="row">
                <div class="col-12">
                    <div class="card shadow-sm border-0 border-start border-5 border-danger">
                        <div class="card-header bg-white py-3 border-bottom d-flex justify-content-between align-items-center">
                            <h5 class="mb-0 fw-bold text-dark"><i class="fas fa-users-cog me-2"></i> Tambah Petugas Parkir (Admin Baru)</h5>
                            <span class="badge bg-warning text-dark"><i class="fas fa-info-circle"></i> Khusus Admin Utama</span>
                        </div>
                        <div class="card-body p-4">
                            <div class="row align-items-center">
                                <div class="col-md-4 text-center mb-3 mb-md-0">
                                    <i class="fas fa-user-plus fa-5x text-secondary opacity-25"></i>
                                    <p class="small text-muted mt-3">
                                        Petugas yang ditambahkan akan memiliki akses <strong>Full Admin</strong>. 
                                        Nama mereka akan otomatis tercantum sebagai <strong>Penanggung Jawab (TTD)</strong> pada laporan yang mereka cetak.
                                    </p>
                                </div>
                                <div class="col-md-8">
                                    <form action="/smk_parkir/admin/tambah" method="POST" class="row g-3">
                                        <div class="col-md-6">
                                            <label class="form-label fw-bold">Nama Lengkap Petugas</label>
                                            <input type="text" name="nama" class="form-control" placeholder="Contoh: Budi Santoso" required>
                                        </div>
                                        <div class="col-md-6">
                                            <label class="form-label fw-bold">Email Login</label>
                                            <input type="email" name="email" class="form-control" placeholder="petugas@smk.com" required>
                                        </div>
                                        <div class="col-md-12">
                                            <label class="form-label fw-bold">Password Awal</label>
                                            <div class="input-group">
                                                <input type="password" name="password" class="form-control" placeholder="Minimal 6 karakter" required minlength="6">
                                                <button class="btn btn-secondary" type="submit">
                                                    <i class="fas fa-plus-circle me-1"></i> Tambah Petugas
                                                </button>
                                            </div>
                                            <div class="form-text">Berikan password ini kepada petugas yang bersangkutan.</div>
                                        </div>
                                    </form>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
            
        </div>
    </div>
</div>

<?php require BASE_PATH . '/views/layouts/footer.php'; ?>