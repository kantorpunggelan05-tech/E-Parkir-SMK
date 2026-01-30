<?php 
// --- LOGIKA DATA (Model Initialization) ---
// Karena index.php memanggil view ini langsung, kita perlu siapkan datanya di sini
require_once BASE_PATH . '/models/KendaraanModel.php';
require_once BASE_PATH . '/models/TransaksiModel.php';

$kendaraanModel = new KendaraanModel($db);
$transaksiModel = new TransaksiModel($db);

$userId = $_SESSION['user_id'];

// 1. Ambil Daftar Kendaraan
$daftar_kendaraan = $kendaraanModel->getAllByUser($userId);

// 2. Cek Status Parkir Aktif (Untuk Realtime)
$parkir_aktif = $transaksiModel->getActiveParkingByOwner($userId);
$info_parkir = null;
$active_jenis = 'motor';

if ($parkir_aktif) {
    $hitung = $transaksiModel->hitungEstimasi($parkir_aktif['waktu_masuk'], $parkir_aktif['jenis_kendaraan']);
    $info_parkir = [
        'plat' => $parkir_aktif['plat_nomor'],
        'karcis' => $parkir_aktif['kode_karcis'],
        'masuk' => $parkir_aktif['waktu_masuk'],
        'durasi' => $hitung['durasi_teks'],
        'biaya' => $hitung['biaya']
    ];
    // Cari jenis kendaraan yang sedang parkir
    foreach($daftar_kendaraan as $k) {
        if($k['plat_nomor'] == $info_parkir['plat']) {
            $active_jenis = $k['jenis'];
            break;
        }
    }
}
?>

<?php require BASE_PATH . '/views/layouts/header.php'; ?>

<div class="d-flex">
    <?php require BASE_PATH . '/views/layouts/sidebar.php'; ?>

    <div class="w-100 bg-light">
        <?php require BASE_PATH . '/views/layouts/navbar.php'; ?>
        
        <div class="container p-4">
            <h2 class="mb-4"><i class="fas fa-user-cog"></i> Profil & Kendaraan</h2>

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

            <div class="row">
                <!-- KOLOM KIRI: DATA DIRI & GANTI PASSWORD -->
                <div class="col-md-5 mb-4">
                    <!-- Kartu Profil -->
                    <div class="card shadow-sm border-0 mb-4">
                        <div class="card-body text-center p-4">
                            <div class="bg-primary text-white rounded-circle d-flex align-items-center justify-content-center mx-auto mb-3" style="width: 80px; height: 80px; font-size: 30px;">
                                <?= strtoupper(substr($_SESSION['nama'] ?? 'U', 0, 1)) ?>
                            </div>
                            <h5 class="fw-bold"><?= $_SESSION['nama'] ?? 'User' ?></h5>
                            <p class="text-muted small mb-1"><?= $_SESSION['email'] ?? '-' ?></p>
                            <span class="badge bg-<?= ($_SESSION['role'] ?? 'user') == 'admin' ? 'danger' : 'success' ?> text-uppercase">
                                <?= $_SESSION['role'] ?? 'User' ?>
                            </span>
                            <div class="mt-3 text-start small">
                                <hr>
                                <div class="d-flex justify-content-between mb-2">
                                    <span class="text-muted">Bergabung</span>
                                    <span class="fw-bold"><?= isset($_SESSION['joined_at']) ? date('d M Y', strtotime($_SESSION['joined_at'])) : '-' ?></span>
                                </div>
                            </div>
                        </div>
                    </div>

                    <!-- Kartu Ganti Password -->
                    <div class="card shadow-sm border-0">
                        <div class="card-header bg-white py-3">
                            <h6 class="mb-0 fw-bold"><i class="fas fa-lock me-2"></i> Ganti Password</h6>
                        </div>
                        <div class="card-body p-3">
                            <form action="/smk_parkir/profile/update" method="POST">
                                <div class="mb-2">
                                    <label class="form-label small text-muted">Password Lama</label>
                                    <input type="password" name="old_password" class="form-control form-control-sm" required>
                                </div>
                                <div class="mb-2">
                                    <label class="form-label small text-muted">Password Baru</label>
                                    <input type="password" name="new_password" class="form-control form-control-sm" required minlength="6">
                                </div>
                                <div class="mb-3">
                                    <label class="form-label small text-muted">Konfirmasi</label>
                                    <input type="password" name="confirm_password" class="form-control form-control-sm" required minlength="6">
                                </div>
                                <button type="submit" class="btn btn-primary btn-sm w-100">
                                    Simpan Password
                                </button>
                            </form>
                        </div>
                    </div>
                </div>

                <!-- KOLOM KANAN: MANAJEMEN KENDARAAN (FITUR BARU DI PROFIL) -->
                <div class="col-md-7">
                    <!-- STATUS PARKIR REALTIME (JIKA ADA) -->
                    <?php if(isset($info_parkir) && $info_parkir): ?>
                    <div class="card border-0 shadow-sm mb-4 bg-primary text-white">
                        <div class="card-body p-3 position-relative">
                            <div class="row align-items-center">
                                <div class="col-8">
                                    <h6 class="fw-bold text-uppercase opacity-75 mb-1"><i class="fas fa-parking me-1"></i> Sedang Parkir</h6>
                                    <h2 class="fw-bold mb-0"><?= $info_parkir['plat'] ?></h2>
                                </div>
                                <div class="col-4 text-end">
                                    <h5 class="fw-bold mb-0" id="biaya-realtime">Rp <?= number_format($info_parkir['biaya'], 0, ',', '.') ?></h5>
                                    <small class="d-block text-warning fw-bold" id="durasi-realtime"><?= $info_parkir['durasi'] ?></small>
                                </div>
                            </div>
                        </div>
                        <!-- Script JS Realtime (Mini Version) -->
                        <script>
                            document.addEventListener('DOMContentLoaded', function() {
                                const startTime = new Date('<?= $info_parkir['masuk'] ?>'.replace(' ', 'T')).getTime(); 
                                const rate = <?= ($active_jenis == 'mobil') ? 5000 : 2000 ?>;
                                setInterval(function() {
                                    const diff = Math.floor((new Date().getTime() - startTime) / 1000);
                                    if(diff < 0) return;
                                    const hours = Math.floor(diff / 3600);
                                    const mins = Math.floor((diff % 3600) / 60);
                                    const secs = diff % 60;
                                    document.getElementById('durasi-realtime').innerText = hours + " Jam " + mins + " Mnt " + secs + " Dtk";
                                    const cost = ((hours + (mins > 0 || secs > 0 ? 1 : 0)) || 1) * rate; // Pembulatan 1 jam
                                    document.getElementById('biaya-realtime').innerText = 'Rp ' + new Intl.NumberFormat('id-ID').format(cost);
                                }, 1000);
                            });
                        </script>
                    </div>
                    <?php endif; ?>

                    <!-- DAFTAR KENDARAAN -->
                    <div class="card shadow-sm border-0">
                        <div class="card-header bg-white py-3 d-flex justify-content-between align-items-center">
                            <h5 class="mb-0 fw-bold"><i class="fas fa-car me-2"></i> Kendaraan Saya</h5>
                            <button class="btn btn-success btn-sm" data-bs-toggle="modal" data-bs-target="#modalTambahProfil">
                                <i class="fas fa-plus"></i> Tambah
                            </button>
                        </div>
                        <div class="card-body p-0">
                            <?php if(empty($daftar_kendaraan)): ?>
                                <div class="text-center py-5 text-muted">
                                    <i class="fas fa-car-side fa-2x mb-2"></i>
                                    <p class="small">Belum ada kendaraan.</p>
                                </div>
                            <?php else: ?>
                                <div class="table-responsive">
                                    <table class="table table-hover align-middle mb-0">
                                        <thead class="table-light small">
                                            <tr>
                                                <th>Plat Nomor</th>
                                                <th>Merk</th>
                                                <th>Jenis</th>
                                                <th>Aksi</th>
                                            </tr>
                                        </thead>
                                        <tbody>
                                            <?php foreach($daftar_kendaraan as $k): ?>
                                            <tr>
                                                <td class="fw-bold"><?= $k['plat_nomor'] ?></td>
                                                <td><?= $k['merk_kendaraan'] ?></td>
                                                <td>
                                                    <?php if($k['jenis'] == 'motor'): ?>
                                                        <span class="badge bg-success small">Motor</span>
                                                    <?php else: ?>
                                                        <span class="badge bg-primary small">Mobil</span>
                                                    <?php endif; ?>
                                                </td>
                                                <td>
                                                    <a href="/smk_parkir/kendaraan/hapus?id=<?= $k['id'] ?>&redirect=profile" 
                                                       class="btn btn-outline-danger btn-sm py-0"
                                                       onclick="return confirm('Hapus?')">
                                                       <i class="fas fa-trash small"></i>
                                                    </a>
                                                </td>
                                            </tr>
                                            <?php endforeach; ?>
                                        </tbody>
                                    </table>
                                </div>
                            <?php endif; ?>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<!-- Modal Tambah Kendaraan (Khusus Profil) -->
<div class="modal fade" id="modalTambahProfil" tabindex="-1">
    <div class="modal-dialog">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title">Tambah Kendaraan</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
            </div>
            <form action="/smk_parkir/kendaraan/tambah" method="POST">
                <div class="modal-body">
                    <!-- Input Redirect agar kembali ke halaman Profile -->
                    <input type="hidden" name="redirect_to" value="profile">

                    <div class="mb-3">
                        <label class="form-label">Plat Nomor</label>
                        <input type="text" name="plat_nomor" class="form-control text-uppercase" placeholder="AA 1234 BB" required>
                    </div>
                    <div class="mb-3">
                        <label class="form-label">Merk</label>
                        <input type="text" name="merk" class="form-control" placeholder="Contoh: Honda Jazz" required>
                    </div>
                    <div class="mb-3">
                        <label class="form-label">Jenis</label>
                        <select name="jenis" class="form-select" required>
                            <option value="motor">Sepeda Motor</option>
                            <option value="mobil">Mobil</option>
                        </select>
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Batal</button>
                    <button type="submit" class="btn btn-success">Simpan</button>
                </div>
            </form>
        </div>
    </div>
</div>

<?php require BASE_PATH . '/views/layouts/footer.php'; ?>