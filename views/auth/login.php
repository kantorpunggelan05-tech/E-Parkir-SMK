<?php 
$title = "Login - E-Parkir SMK";
require 'views/layouts/header.php'; 
?>

<div class="auth-bg">
    <div class="container">
        <div class="row justify-content-center">
            <div class="col-md-5 col-lg-4">
                <div class="card card-custom">
                    <div class="card-header-custom">
                        <!-- Placeholder Logo (Ganti src dengan path gambar jika ada) -->
                        <div class="mb-2">
                            <i class="fas fa-parking fa-3x text-primary"></i>
                        </div>
                        <h4 class="fw-bold text-dark">Login Sistem</h4>
                        <p class="text-muted small mb-0">SMK Muhammadiyah 1 Muntilan</p>
                    </div>
                    <div class="card-body p-4">
                        
                        <!-- Alert Notifikasi -->
                        <?php if(isset($_SESSION['error'])): ?>
                            <div class="alert alert-danger alert-dismissible fade show" role="alert">
                                <?= $_SESSION['error']; unset($_SESSION['error']); ?>
                                <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                            </div>
                        <?php endif; ?>
                        
                        <?php if(isset($_SESSION['success'])): ?>
                            <div class="alert alert-success alert-dismissible fade show" role="alert">
                                <?= $_SESSION['success']; unset($_SESSION['success']); ?>
                                <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                            </div>
                        <?php endif; ?>

                        <form action="/smk_parkir/login" method="POST">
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
                                    <input type="password" name="password" class="form-control" placeholder="******" required>
                                </div>
                            </div>

                            <button type="submit" class="btn btn-primary btn-primary-custom mb-3">
                                MASUK SEKARANG
                            </button>
                        </form>

                        <div class="text-center mt-3">
                            <p class="small text-muted">Belum punya akun? 
                                <a href="/smk_parkir/register" class="text-decoration-none fw-bold">Daftar disini</a>
                            </p>
                            <p class="small text-muted mt-2">
                                <a href="#" class="text-decoration-none"><i class="fas fa-arrow-left"></i> Kembali ke Beranda</a>
                            </p>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<?php require 'views/layouts/footer.php'; ?>