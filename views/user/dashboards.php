<?php require BASE_PATH . '/views/layouts/header.php'; ?>

<!-- LOGIKA PHP: Deteksi Jenis Kendaraan yang sedang parkir untuk keperluan JS Realtime -->
<?php
    $active_jenis = 'motor'; // Default fallback
    if(isset($info_parkir) && $info_parkir) {
        // Cari jenis kendaraan dari daftar milik user yang platnya sama dengan yang sedang parkir
        foreach($daftar_kendaraan as $k) {
            if($k['plat_nomor'] == $info_parkir['plat']) {
                $active_jenis = $k['jenis'];
                break;
            }
        }
    }
?>

<div class="d-flex">
    <?php require BASE_PATH . '/views/layouts/sidebar.php'; ?>

    <div class="w-100">
        <?php require BASE_PATH . '/views/layouts/navbar.php'; ?>
        
        <div class="container-fluid p-4">
            <div class="d-flex justify-content-between align-items-center mb-4">
                <h2 class="mb-0">Dashboard Kendaraan Saya</h2>
                <!-- Link Pintas ke Profil -->
                <a href="/smk_parkir/profile" class="btn btn-outline-secondary btn-sm">
                    <i class="fas fa-user-cog me-1"></i> Pengaturan Profil
                </a>
            </div>

            <!-- ALERT NOTIFIKASI -->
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

            <!-- ================================================== -->
            <!-- FITUR UTAMA: INFO PARKIR AKTIF (REALTIME CARD)     -->
            <!-- ================================================== -->
            <?php if(isset($info_parkir) && $info_parkir): ?>
            <div class="card border-0 shadow-sm mb-4 bg-primary text-white overflow-hidden">
                <div class="card-body p-4 position-relative">
                    <!-- Icon Background -->
                    <div class="position-absolute end-0 top-0 opacity-25 me-3 mt-2">
                        <i class="fas fa-clock fa-8x"></i>
                    </div>
                    
                    <div class="row align-items-center position-relative" style="z-index: 1;">
                        <div class="col-md-8">
                            <h4 class="fw-bold mb-3">
                                <span class="blink-text"><i class="fas fa-circle text-danger me-2"></i></span>
                                KENDARAAN SEDANG PARKIR!
                            </h4>
                            <h1 class="display-4 fw-bold mb-0 text-uppercase"><?= $info_parkir['plat'] ?></h1>
                            <p class="mb-0 fs-5 opacity-75">No. Karcis: <?= $info_parkir['karcis'] ?></p>
                        </div>
                        
                        <div class="col-md-4 text-md-end mt-3 mt-md-0">
                            <div class="bg-white text-primary rounded p-3 shadow-sm d-inline-block text-start" style="min-width: 280px;">
                                <small class="text-uppercase fw-bold text-muted">Estimasi Biaya (Realtime)</small>
                                <h2 class="fw-bold mb-0" id="biaya-realtime">Rp <?= number_format($info_parkir['biaya'], 0, ',', '.') ?></h2>
                                <hr class="my-2">
                                <small class="d-block text-dark">
                                    <i class="fas fa-sign-in-alt me-1"></i> Masuk: <?= date('H:i', strtotime($info_parkir['masuk'])) ?> WIB
                                </small>
                                <small class="d-block fw-bold text-danger mt-1">
                                    <i class="fas fa-stopwatch me-1"></i> <span id="durasi-realtime"><?= $info_parkir['durasi'] ?></span>
                                </small>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="card-footer bg-primary border-0 text-white-50 text-center small">
                    <i class="fas fa-sync fa-spin me-1"></i> Data durasi dan biaya diperbarui secara otomatis detik demi detik.
                </div>
            </div>

            <!-- SCRIPT JAVASCRIPT REALTIME COUNTER -->
            <script>
                document.addEventListener('DOMContentLoaded', function() {
                    // Ambil waktu masuk dari PHP
                    // Format PHP biasanya YYYY-MM-DD HH:MM:SS
                    const startTimeStr = '<?= $info_parkir['masuk'] ?>'; 
                    // Ganti spasi dengan T agar valid ISO format untuk JS Date di beberapa browser
                    const startTime = new Date(startTimeStr.replace(' ', 'T')).getTime(); 
                    
                    // Ambil jenis kendaraan dari PHP
                    const vehicleType = '<?= $active_jenis ?>';
                    // Tentukan tarif dasar
                    const rate = (vehicleType === 'mobil') ? 5000 : 2000;
                    
                    function updateRealtime() {
                        const now = new Date().getTime();
                        const diff = now - startTime; // selisih milisecond
                        
                        // Validasi waktu
                        if (diff < 0) return; 

                        const diffSecs = Math.floor(diff / 1000);
                        const diffMins = Math.floor(diffSecs / 60); // Total menit berjalan
                        
                        // Hitung Komponen Waktu Teks (Hari, Jam, Menit, Detik)
                        const days = Math.floor(diffSecs / (3600 * 24));
                        const hours = Math.floor((diffSecs % (3600 * 24)) / 3600);
                        const minutes = Math.floor((diffSecs % 3600) / 60);
                        const seconds = diffSecs % 60;
                        
                        let durationText = "";
                        if(days > 0) durationText += days + " Hari, ";
                        if(hours > 0) durationText += hours + " Jam, ";
                        durationText += minutes + " Menit, " + seconds + " Detik";
                        
                        // Update Teks Durasi di Layar
                        const durasiElem = document.getElementById('durasi-realtime');
                        if(durasiElem) durasiElem.innerText = durationText;
                        
                        // --- LOGIKA HITUNG BIAYA (SAMA DENGAN ADMIN) ---
                        let currentCost = 0;
                        
                        // Aturan: Jika kurang dari 60 menit (1 jam) => GRATIS (Rp 0)
                        if (diffMins < 60) {
                            currentCost = 0;
                        } else {
                            // Jika >= 60 menit => Hitung per jam (pembulatan ke atas)
                            // Contoh: 61 menit = 2 jam bayar
                            const totalHours = Math.ceil(diffSecs / 3600);
                            currentCost = totalHours * rate;
                        }
                        
                        // Update Teks Biaya di Layar (Format Rupiah)
                        const biayaElem = document.getElementById('biaya-realtime');
                        if(biayaElem) {
                            biayaElem.innerText = 'Rp ' + new Intl.NumberFormat('id-ID').format(currentCost);
                        }
                    }

                    // Jalankan fungsi update setiap 1000ms (1 detik)
                    setInterval(updateRealtime, 1000);
                    // Jalankan sekali saat halaman pertama load agar tidak menunggu 1 detik
                    updateRealtime(); 
                });
            </script>
            <?php endif; ?>
            <!-- ================================================== -->
            <!-- END FITUR REALTIME                                 -->
            <!-- ================================================== -->


            <div class="row">
                <!-- KOLOM KIRI: DAFTAR KENDARAAN -->
                <div class="col-md-8">
                    <div class="card shadow-sm border-0">
                        <div class="card-header bg-white py-3 d-flex justify-content-between align-items-center">
                            <h5 class="mb-0 fw-bold text-dark"><i class="fas fa-list"></i> Daftar Kendaraan Terdaftar</h5>
                            <button class="btn btn-primary btn-sm" data-bs-toggle="modal" data-bs-target="#modalTambah">
                                <i class="fas fa-plus"></i> Tambah Kendaraan
                            </button>
                        </div>
                        <div class="card-body">
                            <?php if(empty($daftar_kendaraan)): ?>
                                <div class="text-center py-5 text-muted">
                                    <i class="fas fa-car-side fa-3x mb-3"></i>
                                    <p>Anda belum mendaftarkan kendaraan.</p>
                                    <button class="btn btn-primary btn-sm mt-2" data-bs-toggle="modal" data-bs-target="#modalTambah">
                                        Daftarkan Sekarang
                                    </button>
                                </div>
                            <?php else: ?>
                                <div class="table-responsive">
                                    <table class="table table-hover align-middle">
                                        <thead class="table-light">
                                            <tr>
                                                <th>No</th>
                                                <th>Plat Nomor</th>
                                                <th>Merk/Tipe</th>
                                                <th>Jenis</th>
                                                <th>Status</th>
                                                <th>Aksi</th>
                                            </tr>
                                        </thead>
                                        <tbody>
                                            <?php $no = 1; foreach($daftar_kendaraan as $k): ?>
                                            <tr>
                                                <td><?= $no++ ?></td>
                                                <td><span class="badge bg-dark fs-6 text-uppercase"><?= $k['plat_nomor'] ?></span></td>
                                                <td><?= $k['merk_kendaraan'] ?></td>
                                                <td>
                                                    <?php if($k['jenis'] == 'motor'): ?>
                                                        <span class="text-success"><i class="fas fa-motorcycle"></i> Motor</span>
                                                    <?php else: ?>
                                                        <span class="text-primary"><i class="fas fa-car"></i> Mobil</span>
                                                    <?php endif; ?>
                                                </td>
                                                <td>
                                                    <!-- Indikator Status di Tabel -->
                                                    <?php if(isset($info_parkir) && $info_parkir['plat'] == $k['plat_nomor']): ?>
                                                        <span class="badge bg-warning text-dark blink-badge">
                                                            <i class="fas fa-parking"></i> PARKIR
                                                        </span>
                                                    <?php else: ?>
                                                        <span class="badge bg-light text-muted border">Keluar</span>
                                                    <?php endif; ?>
                                                </td>
                                                <td>
                                                    <a href="/smk_parkir/kendaraan/hapus?id=<?= $k['id'] ?>" 
                                                       class="btn btn-danger btn-sm"
                                                       onclick="return confirm('Yakin ingin menghapus kendaraan ini?')">
                                                       <i class="fas fa-trash"></i>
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
                
                <!-- KOLOM KANAN: INFO TARIF -->
                <div class="col-md-4">
                    <div class="card shadow-sm border-0 bg-info text-white">
                        <div class="card-body p-4">
                            <h4><i class="fas fa-info-circle"></i> Info Tarif Parkir</h4>
                            <p class="mb-2">Tarif berlaku saat ini:</p>
                            <ul class="mb-3">
                                <li><strong>Motor:</strong> Rp 2.000 / jam</li>
                                <li><strong>Mobil:</strong> Rp 5.000 / jam</li>
                            </ul>
                            
                            <div class="alert alert-light text-dark small mb-0">
                                <strong><i class="fas fa-exclamation-circle"></i> Ketentuan Waktu:</strong>
                                <ul class="ps-3 mb-0 mt-1">
                                    <li>Durasi <strong>di bawah 1 jam</strong> = GRATIS (Rp 0).</li>
                                    <li>Durasi <strong>lebih dari 1 jam</strong> = Dihitung per jam (pembulatan ke atas).</li>
                                    <li>Contoh: 1 Jam 1 Menit = Bayar 2 Jam.</li>
                                </ul>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<!-- Modal Tambah Kendaraan -->
<div class="modal fade" id="modalTambah" tabindex="-1">
    <div class="modal-dialog">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title">Tambah Kendaraan Baru</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
            </div>
            <form action="/smk_parkir/kendaraan/tambah" method="POST">
                <div class="modal-body">
                    <!-- Pesan Penting -->
                    <div class="alert alert-warning small mb-3">
                        <i class="fas fa-exclamation-triangle me-1"></i> <strong>PENTING:</strong> 
                        Pastikan Plat Nomor yang Anda input <strong>SAMA PERSIS</strong> dengan kendaraan fisik. Sistem mendeteksi parkir berdasarkan Plat Nomor ini.
                    </div>

                    <div class="mb-3">
                        <label class="form-label">Plat Nomor</label>
                        <input type="text" name="plat_nomor" class="form-control text-uppercase fw-bold" placeholder="Contoh: AA 1234 BB" required>
                        <div class="form-text">Tanpa spasi atau dengan spasi tidak masalah, sistem otomatis merapikan.</div>
                    </div>
                    <div class="mb-3">
                        <label class="form-label">Merk Kendaraan</label>
                        <input type="text" name="merk" class="form-control" placeholder="Contoh: Vario 150 Hitam" required>
                    </div>
                    <div class="mb-3">
                        <label class="form-label">Jenis Kendaraan</label>
                        <select name="jenis" class="form-select" required>
                            <option value="motor">Sepeda Motor</option>
                            <option value="mobil">Mobil</option>
                        </select>
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Batal</button>
                    <button type="submit" class="btn btn-primary">Simpan Kendaraan</button>
                </div>
            </form>
        </div>
    </div>
</div>

<!-- Animasi CSS untuk Efek Berkedip -->
<style>
    @keyframes blink { 
        0% { opacity: 1; }
        50% { opacity: 0.4; }
        100% { opacity: 1; }
    }
    .blink-text { animation: blink 1s linear infinite; }
    .blink-badge { animation: blink 1.5s linear infinite; }
</style>

<?php require BASE_PATH . '/views/layouts/footer.php'; ?>