<?php require BASE_PATH . '/views/layouts/header.php'; ?>

<style>
    /* CSS INI HANYA BERLAKU SAAT PRINT */
    @media print {
        /* 1. Sembunyikan SEMUA elemen di body */
        body * {
            visibility: hidden;
        }

        /* 2. Reset Margin & Padding Halaman */
        @page {
            size: A4;
            margin: 1cm 1.5cm; /* Atas/Bawah 1cm, Kiri/Kanan 1.5cm */
        }

        /* 3. Tampilkan HANYA area laporan */
        #printableArea, #printableArea * {
            visibility: visible;
        }

        /* 4. Posisikan area laporan di pojok kiri atas mutlak */
        #printableArea {
            position: absolute;
            left: 0;
            top: 0;
            width: 100%;
            background-color: white;
            color: black;
        }

        /* 5. Styling Kop Surat & Tabel saat Print */
        .kop-surat {
            display: block !important;
            border-bottom: 3px double black;
            margin-bottom: 20px;
            padding-bottom: 10px;
            text-align: center;
        }
        
        .table-print {
            width: 100%;
            border-collapse: collapse;
            font-size: 12pt;
        }
        
        .table-print th, .table-print td {
            border: 1px solid black !important;
            padding: 8px;
            color: black;
        }

        .table-print th {
            background-color: #f0f0f0 !important;
            -webkit-print-color-adjust: exact; /* Agar warna background tercetak */
        }
        
        .no-print {
            display: none !important;
        }
        
        .tanda-tangan {
            display: flex !important;
            justify-content: flex-end;
            margin-top: 50px;
        }
    }

    /* Style untuk tampilan Web Biasa */
    .kop-surat { display: none; }
    .tanda-tangan { display: none; }
</style>

<div class="d-flex">
    <div class="sidebar no-print">
        <?php require BASE_PATH . '/views/layouts/sidebar.php'; ?>
    </div>
    
    <div class="w-100 bg-light">
        <div class="navbar no-print">
            <?php require BASE_PATH . '/views/layouts/navbar.php'; ?>
        </div>
        
        <div class="container p-4">
            <!-- Form Filter (Tidak dicetak) -->
            <div class="card shadow-sm border-0 mb-4 no-print">
                <div class="card-body">
                    <h4 class="mb-3"><i class="fas fa-filter"></i> Filter Laporan</h4>
                    <form action="" method="GET" class="row g-3 align-items-end">
                        <div class="col-md-3">
                            <label class="form-label fw-bold">Dari Tanggal</label>
                            <input type="date" name="tgl_awal" class="form-control" value="<?= $tgl_awal ?>">
                        </div>
                        <div class="col-md-3">
                            <label class="form-label fw-bold">Sampai Tanggal</label>
                            <input type="date" name="tgl_akhir" class="form-control" value="<?= $tgl_akhir ?>">
                        </div>
                        <div class="col-md-6">
                            <button type="submit" class="btn btn-primary"><i class="fas fa-search me-1"></i> Tampilkan</button>
                            <a href="?tgl_awal=<?= $tgl_awal ?>&tgl_akhir=<?= $tgl_akhir ?>&export=excel" target="_blank" class="btn btn-success ms-2">
                                <i class="fas fa-file-excel me-1"></i> Export Excel
                            </a>
                            <button onclick="window.print()" class="btn btn-secondary ms-2"><i class="fas fa-print me-1"></i> Cetak PDF</button>
                        </div>
                    </form>
                </div>
            </div>

            <!-- AREA YANG AKAN DICETAK -->
            <div id="printableArea">
                
                <!-- 1. Kop Surat (Hanya muncul saat print) -->
                <div class="kop-surat">
                    <h2 style="margin:0; font-family: 'Times New Roman', serif; text-transform: uppercase;">SMK Muhammadiyah 1 Muntilan</h2>
                    <p style="margin:5px 0 0 0; font-size: 11pt;">Jl.KHA. Dahlan Gatak Gamol, Pucungrejo, Muntilan, Kab. Magelang, Jawa Tengah</p>
                    <p style="margin:0; font-size: 10pt; font-style:italic;">Telp: (0293)585092 | Email: esemkamuhsatumtl@yahoo.co.id</p>
                </div>

                <h3 class="text-center mb-4 fw-bold" style="font-family: Arial, sans-serif;">LAPORAN PENDAPATAN PARKIR</h3>
                <p class="text-center mb-4">Periode: <?= date('d F Y', strtotime($tgl_awal)) ?> s/d <?= date('d F Y', strtotime($tgl_akhir)) ?></p>

                <!-- 2. Tabel Data -->
                <div class="table-responsive">
                    <table class="table table-bordered table-striped table-print">
                        <thead class="table-dark">
                            <tr>
                                <th width="5%" class="text-center">No</th>
                                <th>Kode Karcis</th>
                                <th>Plat Nomor</th>
                                <th>Jenis</th>
                                <th>Masuk</th>
                                <th>Keluar</th>
                                <th class="text-end">Biaya</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php if(count($data_laporan) > 0): ?>
                                <?php $no=1; foreach($data_laporan as $row): ?>
                                <tr>
                                    <td class="text-center"><?= $no++ ?></td>
                                    <td><?= $row['kode_karcis'] ?></td>
                                    <td class="fw-bold"><?= $row['plat_nomor'] ?></td>
                                    <td><?= ucfirst($row['jenis_kendaraan']) ?></td>
                                    <td><?= date('d/m/y H:i', strtotime($row['waktu_masuk'])) ?></td>
                                    <td><?= date('d/m/y H:i', strtotime($row['waktu_keluar'])) ?></td>
                                    <td class="text-end">Rp <?= number_format($row['biaya_akhir'], 0, ',', '.') ?></td>
                                </tr>
                                <?php endforeach; ?>
                                <tr class="fw-bold" style="background-color: #f8f9fa;">
                                    <td colspan="6" class="text-center text-uppercase">Total Pendapatan</td>
                                    <td class="text-end">Rp <?= number_format($total_pendapatan, 0, ',', '.') ?></td>
                                </tr>
                            <?php else: ?>
                                <tr>
                                    <td colspan="7" class="text-center py-4">Tidak ada data transaksi pada periode ini.</td>
                                </tr>
                            <?php endif; ?>
                        </tbody>
                    </table>
                </div>

                <!-- 3. Tanda Tangan (Hanya muncul saat print) -->
                <div class="tanda-tangan mt-5">
                    <div style="text-align: center; width: 200px;">
                        <p>Muntilan, <?= date('d F Y') ?></p>
                        <p>Petugas Parkir,</p>
                        <br><br><br>
                        <p class="fw-bold text-decoration-underline"><?= $_SESSION['nama'] ?? 'Admin' ?></p>
                    </div>
                </div>
            </div>
            <!-- AKHIR AREA CETAK -->

        </div>
    </div>
</div>

<?php require BASE_PATH . '/views/layouts/footer.php'; ?>