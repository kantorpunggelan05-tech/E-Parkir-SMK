<?php require BASE_PATH . '/views/layouts/header.php'; ?>

<div class="d-flex">
    <!-- Sidebar -->
    <?php require BASE_PATH . '/views/layouts/sidebar.php'; ?>

    <div class="w-100 bg-light">
        <?php require BASE_PATH . '/views/layouts/navbar.php'; ?>

        <div class="container-fluid p-4">
            <h2 class="mb-4">Panel Kontrol Petugas</h2>
            
            <!-- Quick Actions -->
            <div class="row mb-4">
                <div class="col-md-6">
                    <a href="/smk_parkir/admin/entry" class="btn btn-success w-100 py-3 fw-bold shadow-sm">
                        <i class="fas fa-sign-in-alt fa-lg me-2"></i> CATAT KENDARAAN MASUK
                    </a>
                </div>
                <div class="col-md-6">
                    <a href="/smk_parkir/admin/exit" class="btn btn-danger w-100 py-3 fw-bold shadow-sm">
                        <i class="fas fa-sign-out-alt fa-lg me-2"></i> PROSES KENDARAAN KELUAR
                    </a>
                </div>
            </div>

            <!-- Statistik Cards -->
            <div class="row mb-4">
                <div class="col-md-6">
                    <div class="card border-0 shadow-sm bg-primary text-white">
                        <div class="card-body">
                            <h5 class="card-title text-white-50">Sedang Parkir</h5>
                            <h1 class="display-4 fw-bold"><?= $total_parkir ?> <span class="fs-5">Unit</span></h1>
                        </div>
                    </div>
                </div>
                <div class="col-md-6">
                    <div class="card border-0 shadow-sm bg-success text-white">
                        <div class="card-body">
                            <h5 class="card-title text-white-50">Pendapatan Hari Ini</h5>
                            <h1 class="display-4 fw-bold">Rp <?= number_format($pendapatan, 0, ',', '.') ?></h1>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Tabel Parkir Aktif -->
            <div class="card border-0 shadow-sm">
                <div class="card-header bg-white py-3">
                    <h5 class="mb-0 fw-bold">Parkir Aktif (Terbaru)</h5>
                </div>
                <div class="card-body">
                    <div class="table-responsive">
                        <table class="table table-striped">
                            <thead>
                                <tr>
                                    <th>Karcis</th>
                                    <th>Plat Nomor</th>
                                    <th>Jenis</th>
                                    <th>Jam Masuk</th>
                                    <th>Status</th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php foreach($recent_parkir as $row): ?>
                                <tr>
                                    <td><span class="badge bg-dark"><?= $row['kode_karcis'] ?></span></td>
                                    <td class="fw-bold"><?= $row['plat_nomor'] ?></td>
                                    <td><?= ucfirst($row['jenis_kendaraan']) ?></td>
                                    <td><?= date('H:i', strtotime($row['waktu_masuk'])) ?> WIB</td>
                                    <td><span class="badge bg-success">Masuk</span></td>
                                </tr>
                                <?php endforeach; ?>
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>

        </div>
    </div>
</div>

<?php require BASE_PATH . '/views/layouts/footer.php'; ?>