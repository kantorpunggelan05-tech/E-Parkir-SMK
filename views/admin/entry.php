<?php require BASE_PATH . '/views/layouts/header.php'; ?>
<div class="d-flex">
    <?php require BASE_PATH . '/views/layouts/sidebar.php'; ?>
    <div class="w-100 bg-light">
        <?php require BASE_PATH . '/views/layouts/navbar.php'; ?>
        
        <div class="container p-4">
            <div class="row justify-content-center">
                <div class="col-md-8">
                    <div class="card shadow-lg border-0">
                        <div class="card-header bg-success text-white py-3">
                            <h4 class="mb-0"><i class="fas fa-parking me-2"></i> Input Kendaraan Masuk</h4>
                        </div>
                        <div class="card-body p-5">
                            
                            <?php if(isset($_SESSION['success'])): ?>
                                <div class="alert alert-success display-6 fs-4 text-center">
                                    <?= $_SESSION['success']; unset($_SESSION['success']); ?>
                                </div>
                            <?php endif; ?>
                            
                            <?php if(isset($_SESSION['error'])): ?>
                                <div class="alert alert-danger text-center">
                                    <?= $_SESSION['error']; unset($_SESSION['error']); ?>
                                </div>
                            <?php endif; ?>

                            <form action="" method="POST">
                                <div class="mb-4">
                                    <label class="form-label fw-bold">Plat Nomor Kendaraan</label>
                                    <input type="text" name="plat_nomor" class="form-control form-control-lg text-uppercase fw-bold text-center" 
                                           placeholder="CONTOH: AB 1234 XX" required autofocus autocomplete="off" style="font-size: 2rem; letter-spacing: 3px;">
                                </div>

                                <div class="mb-4 text-center">
                                    <label class="form-label fw-bold d-block">Jenis Kendaraan</label>
                                    <div class="btn-group w-100" role="group">
                                        <input type="radio" class="btn-check" name="jenis" id="motor" value="motor" checked>
                                        <label class="btn btn-outline-primary btn-lg py-3" for="motor">
                                            <i class="fas fa-motorcycle fa-2x d-block mb-1"></i> MOTOR
                                        </label>

                                        <input type="radio" class="btn-check" name="jenis" id="mobil" value="mobil">
                                        <label class="btn btn-outline-primary btn-lg py-3" for="mobil">
                                            <i class="fas fa-car fa-2x d-block mb-1"></i> MOBIL
                                        </label>
                                    </div>
                                </div>

                                <button type="submit" class="btn btn-success w-100 btn-lg py-3 fw-bold">
                                    <i class="fas fa-save me-2"></i> SIMPAN & CETAK KARCIS
                                </button>
                                <a href="/smk_parkir/dashboard" class="btn btn-light w-100 mt-3 text-muted">Kembali ke Dashboard</a>
                            </form>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
<?php require BASE_PATH . '/views/layouts/footer.php'; ?>