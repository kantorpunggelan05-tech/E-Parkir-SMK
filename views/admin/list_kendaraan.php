<?php require BASE_PATH . '/views/layouts/header.php'; ?>

<div class="d-flex">
    <?php require BASE_PATH . '/views/layouts/sidebar.php'; ?>

    <div class="w-100 bg-light">
        <?php require BASE_PATH . '/views/layouts/navbar.php'; ?>
        
        <div class="container p-4">
            <h2 class="mb-4"><i class="fas fa-car-side"></i> Data Seluruh Kendaraan</h2>

            <?php if(isset($_SESSION['success'])): ?>
                <div class="alert alert-success alert-dismissible fade show">
                    <?= $_SESSION['success']; unset($_SESSION['success']); ?>
                    <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                </div>
            <?php endif; ?>

            <div class="card shadow-sm border-0">
                <div class="card-header bg-white py-3 d-flex justify-content-between align-items-center">
                    <h5 class="mb-0 fw-bold">Daftar Kendaraan Terdaftar</h5>
                    <!-- Fitur Search Sederhana -->
                    <form action="" method="GET" class="d-flex">
                        <input type="text" name="q" class="form-control form-control-sm me-2" placeholder="Cari Plat / Pemilik..." value="<?= $_GET['q'] ?? '' ?>">
                        <button type="submit" class="btn btn-primary btn-sm">Cari</button>
                    </form>
                </div>
                <div class="card-body">
                    <div class="table-responsive">
                        <table class="table table-hover align-middle table-striped">
                            <thead class="table-dark">
                                <tr>
                                    <th>No</th>
                                    <th>Pemilik (Siswa/Guru)</th>
                                    <th>Plat Nomor</th>
                                    <th>Merk/Tipe</th>
                                    <th>Jenis</th>
                                    <th>Tgl Daftar</th>
                                    <th>Aksi</th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php if(empty($semua_kendaraan)): ?>
                                    <tr>
                                        <td colspan="7" class="text-center py-4 text-muted">Data tidak ditemukan.</td>
                                    </tr>
                                <?php else: ?>
                                    <?php $no = 1; foreach($semua_kendaraan as $k): ?>
                                    <tr>
                                        <td><?= $no++ ?></td>
                                        <td>
                                            <div class="d-flex align-items-center">
                                                <div class="bg-secondary text-white rounded-circle d-flex justify-content-center align-items-center me-2" style="width: 30px; height: 30px; font-size: 12px;">
                                                    <?= strtoupper(substr($k['nama_lengkap'], 0, 1)) ?>
                                                </div>
                                                <?= htmlspecialchars($k['nama_lengkap']) ?>
                                            </div>
                                        </td>
                                        <td class="fw-bold"><?= $k['plat_nomor'] ?></td>
                                        <td><?= $k['merk_kendaraan'] ?></td>
                                        <td>
                                            <?php if($k['jenis'] == 'motor'): ?>
                                                <span class="badge bg-success">Motor</span>
                                            <?php else: ?>
                                                <span class="badge bg-primary">Mobil</span>
                                            <?php endif; ?>
                                        </td>
                                        <td><?= date('d/m/Y', strtotime($k['created_at'])) ?></td>
                                        <td>
                                            <a href="/smk_parkir/kendaraan/hapus?id=<?= $k['id'] ?>&redirect=admin" 
                                               class="btn btn-danger btn-sm"
                                               onclick="return confirm('Hapus kendaraan milik <?= $k['nama_lengkap'] ?> ini?')">
                                               <i class="fas fa-trash"></i>
                                            </a>
                                        </td>
                                    </tr>
                                    <?php endforeach; ?>
                                <?php endif; ?>
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<?php require BASE_PATH . '/views/layouts/footer.php'; ?>