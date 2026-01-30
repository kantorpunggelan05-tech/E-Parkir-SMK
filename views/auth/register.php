<?php 
$title = "Daftar Akun - E-Parkir SMK";
require 'views/layouts/header.php'; 
?>

<div class="auth-bg">
    <div class="container">
        <div class="row justify-content-center">
            <div class="col-md-6 col-lg-5">
                <div class="card card-custom">
                    <div class="card-header-custom">
                        <h4 class="fw-bold text-dark">Buat Akun Baru</h4>
                        <p class="text-muted small mb-0">Lengkapi data diri Anda</p>
                    </div>
                    <div class="card-body p-4">
                        
                        <!-- Alert Notifikasi -->
                        <?php if(isset($_SESSION['error'])): ?>
                            <div class="alert alert-danger alert-dismissible fade show" role="alert">
                                <?= $_SESSION['error']; unset($_SESSION['error']); ?>
                                <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                            </div>
                        <?php endif; ?>

                        <form action="/smk_parkir/register" method="POST">
                            <div class="mb-3">
                                <label class="form-label text-muted">Nama Lengkap</label>
                                <div class="input-group">
                                    <span class="input-group-text bg-light"><i class="fas fa-user"></i></span>
                                    <input type="text" name="nama" class="form-control" placeholder="Contoh: Ahmad Dahlan" required>
                                </div>
                            </div>

                            <div class="mb-3">
                                <label class="form-label text-muted">Email Address</label>
                                <div class="input-group">
                                    <span class="input-group-text bg-light"><i class="fas fa-envelope"></i></span>
                                    <input type="email" name="email" class="form-control" placeholder="nama@email.com" required>
                                </div>
                            </div>
                            
                            <div class="mb-4">
                                <label class="form-label text-muted">Password</label>
                                <div class="input-group">
                                    <span class="input-group-text bg-light"><i class="fas fa-lock"></i></span>
                                    <input type="password" name="password" class="form-control" placeholder="Minimal 6 karakter" required minlength="6">
                                </div>
                                <div class="form-text small">Gunakan password yang kuat dan mudah diingat.</div>
                            </div>

                            <button type="submit" class="btn btn-primary btn-primary-custom mb-3">
                                DAFTAR SEKARANG
                            </button>
                        </form>

                        <div class="text-center mt-3">
                            <p class="small text-muted">Sudah punya akun? 
                                <a href="/smk_parkir/login" class="text-decoration-none fw-bold">Login disini</a>
                            </p>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<?php require 'views/layouts/footer.php'; ?>