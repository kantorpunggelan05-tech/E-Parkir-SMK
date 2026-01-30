<?php require BASE_PATH . '/views/layouts/header.php'; ?>
<div class="d-flex">
    <?php require BASE_PATH . '/views/layouts/sidebar.php'; ?>
    <div class="w-100 bg-light">
        <?php require BASE_PATH . '/views/layouts/navbar.php'; ?>
        
        <div class="container p-4">
            <h2 class="mb-4 text-danger"><i class="fas fa-sign-out-alt"></i> Transaksi Keluar</h2>

            <div class="row">
                <!-- 1. Form Pencarian -->
                <div class="col-md-5">
                    <div class="card shadow-sm border-0 mb-4">
                        <div class="card-header bg-white fw-bold">Cari Kendaraan</div>
                        <div class="card-body">
                            <form action="" method="GET">
                                <div class="input-group mb-3">
                                    <input type="text" name="keyword" class="form-control text-uppercase" 
                                           placeholder="Plat Nomor / Kode Karcis" 
                                           value="<?= isset($_GET['keyword']) ? htmlspecialchars($_GET['keyword']) : '' ?>" required>
                                    <button class="btn btn-primary" type="submit"><i class="fas fa-search"></i> Cari</button>
                                </div>
                            </form>
                            <small class="text-muted">
                                <i class="fas fa-info-circle"></i> Masukkan Plat Nomor (tanpa spasi bisa) untuk memproses keluar.
                            </small>
                        </div>
                    </div>

                    <?php if(isset($_SESSION['error'])): ?>
                        <div class="alert alert-danger">
                            <?= $_SESSION['error']; unset($_SESSION['error']); ?>
                        </div>
                    <?php endif; ?>
                    
                    <?php if(isset($_SESSION['success'])): ?>
                        <div class="alert alert-success">
                            <?= $_SESSION['success']; unset($_SESSION['success']); ?>
                        </div>
                    <?php endif; ?>
                </div>

                <!-- 2. Hasil & Pembayaran -->
                <div class="col-md-7">
                    <?php if(isset($data_parkir) && $data_parkir): ?>
                        
                        <!-- LOGIKA PHP: Menghitung Durasi Detail untuk Tampilan -->
                        <?php
                            $masuk = new DateTime($data_parkir['waktu_masuk']);
                            $keluar = new DateTime(); // Waktu Realtime Saat Ini
                            $diff = $masuk->diff($keluar);
                            
                            $durasi_teks = "";
                            if($diff->d > 0) $durasi_teks .= $diff->d . " Hari ";
                            if($diff->h > 0) $durasi_teks .= $diff->h . " Jam ";
                            $durasi_teks .= $diff->i . " Menit";
                            
                            // Logika Label Gratis
                            $is_gratis = ($biaya == 0);
                        ?>

                    <div class="card shadow-lg border-0 border-top border-5 border-danger">
                        <div class="card-body p-4">
                            <div class="text-center mb-4">
                                <h4 class="card-title fw-bold">RINCIAN PEMBAYARAN</h4>
                                <p class="text-muted small">Konfirmasi pembayaran sebelum kendaraan keluar.</p>
                            </div>
                            
                            <table class="table table-borderless fs-5">
                                <tr>
                                    <td class="text-muted">Kode Karcis</td>
                                    <td class="fw-bold text-end font-monospace"><?= $data_parkir['kode_karcis'] ?></td>
                                </tr>
                                <tr>
                                    <td class="text-muted">Plat Nomor</td>
                                    <td class="fw-bold text-end fs-3 text-uppercase"><?= $data_parkir['plat_nomor'] ?></td>
                                </tr>
                                <tr>
                                    <td class="text-muted">Jenis</td>
                                    <td class="text-end">
                                        <?php if($data_parkir['jenis_kendaraan'] == 'motor'): ?>
                                            <i class="fas fa-motorcycle"></i> Motor
                                        <?php else: ?>
                                            <i class="fas fa-car"></i> Mobil
                                        <?php endif; ?>
                                    </td>
                                </tr>
                                <tr class="border-top">
                                    <td class="text-muted">Waktu Masuk</td>
                                    <td class="text-end"><?= date('d/m/Y H:i', strtotime($data_parkir['waktu_masuk'])) ?></td>
                                </tr>
                                <tr>
                                    <td class="text-muted">Waktu Keluar</td>
                                    <td class="text-end fw-bold text-primary"><?= date('d/m/Y H:i') ?> (Sekarang)</td>
                                </tr>
                                <tr>
                                    <td class="text-muted">Durasi Parkir</td>
                                    <td class="text-end"><?= $durasi_teks ?></td>
                                </tr>
                                
                                <!-- BARIS TOTAL BIAYA -->
                                <tr class="bg-light mt-3" style="border-top: 2px dashed #ddd;">
                                    <td class="ps-3 pt-3 align-middle fw-bold">TOTAL BIAYA</td>
                                    <td class="text-end pe-3 pt-3">
                                        <?php if($is_gratis): ?>
                                            <span class="badge bg-success fs-5">GRATIS</span>
                                            <div class="small text-muted fw-normal mt-1">(Durasi < 1 Jam)</div>
                                        <?php else: ?>
                                            <span class="fs-2 fw-bold text-danger">Rp <?= number_format($biaya, 0, ',', '.') ?></span>
                                        <?php endif; ?>
                                    </td>
                                </tr>
                            </table>

                            <form action="" method="POST" class="mt-4">
                                <input type="hidden" name="transaksi_id" value="<?= $data_parkir['id'] ?>">
                                <input type="hidden" name="biaya_final" value="<?= $biaya ?>">
                                
                                <div class="d-grid gap-2">
                                    <button type="submit" class="btn btn-danger btn-lg py-3 fw-bold shadow-sm" onclick="return confirm('Konfirmasi: Kendaraan <?= $data_parkir['plat_nomor'] ?> KELUAR dan LUNAS?')">
                                        <i class="fas fa-money-bill-wave me-2"></i> 
                                        <?= $is_gratis ? 'PROSES KELUAR (GRATIS)' : 'TERIMA PEMBAYARAN & KELUAR' ?>
                                    </button>
                                    <a href="/smk_parkir/admin/exit" class="btn btn-outline-secondary">Batal / Cari Lagi</a>
                                </div>
                            </form>
                        </div>
                    </div>

                    <?php elseif(isset($_GET['keyword'])): ?>
                        <div class="alert alert-warning text-center shadow-sm">
                            <i class="fas fa-exclamation-triangle fa-2x mb-2 text-warning"></i><br>
                            <h5 class="fw-bold">Data Tidak Ditemukan!</h5>
                            <p class="mb-0">Kendaraan dengan kata kunci tersebut tidak sedang parkir (Mungkin sudah keluar).</p>
                        </div>
                    <?php else: ?>
                        <div class="text-center py-5 text-muted">
                            <div class="mb-3 opacity-25">
                                <i class="fas fa-receipt fa-5x"></i>
                            </div>
                            <h5>Siap Memproses Transaksi</h5>
                            <p>Silakan cari Plat Nomor atau Kode Karcis pada kolom di samping.</p>
                        </div>
                    <?php endif; ?>
                </div>
            </div>
        </div>
    </div>
</div>
<?php require BASE_PATH . '/views/layouts/footer.php'; ?>