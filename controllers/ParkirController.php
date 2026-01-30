<?php
require_once BASE_PATH . '/models/TransaksiModel.php';

class ParkirController {
    private $model;

    public function __construct($db) {
        $this->model = new TransaksiModel($db);
    }

    // Halaman Input Parkir Masuk
    public function entry() {
        if ($_SESSION['role'] !== 'admin') { header("Location: /smk_parkir/dashboard"); exit; }

        if ($_SERVER['REQUEST_METHOD'] == 'POST') {
            $plat = strtoupper($_POST['plat_nomor']);
            $jenis = $_POST['jenis'];

            // Cek apakah kendaraan ini sedang parkir
            $cek = $this->model->cekKendaraanKeluar($plat);
            if ($cek) {
                $_SESSION['error'] = "Kendaraan $plat MASIH tercatat parkir (Belum checkout)!";
            } else {
                $kode = $this->model->catatMasuk($plat, $jenis);
                if ($kode) {
                    $_SESSION['success'] = "Masuk Berhasil! Karcis: <b>$kode</b>";
                } else {
                    $_SESSION['error'] = "Gagal mencatat masuk.";
                }
            }
            header("Location: /smk_parkir/admin/entry");
            exit;
        }

        require BASE_PATH . '/views/admin/entry.php';
    }

    // Halaman Proses Keluar (UPDATE LOGIKA DISINI)
    public function exit() {
        if ($_SESSION['role'] !== 'admin') { header("Location: /smk_parkir/dashboard"); exit; }
        
        $data_parkir = null;
        $biaya = 0;
        $durasi_jam = 0;

        // Jika ada pencarian (Search Plat/Karcis)
        if (isset($_GET['keyword'])) {
            $keyword = $_GET['keyword'];
            $data_parkir = $this->model->cekKendaraanKeluar($keyword);

            if ($data_parkir) {
                // GUNAKAN LOGIKA PUSAT DARI MODEL
                // Agar aturan "< 1 jam = 0" berlaku otomatis disini
                $estimasi = $this->model->hitungEstimasi($data_parkir['waktu_masuk'], $data_parkir['jenis_kendaraan']);
                
                $biaya = $estimasi['biaya'];
                $durasi_jam = $estimasi['durasi_jam'];
                
            } else {
                $_SESSION['error'] = "Data tidak ditemukan atau kendaraan sudah keluar.";
            }
        }

        // Jika tombol 'Proses Transaksi' ditekan
        if ($_SERVER['REQUEST_METHOD'] == 'POST') {
            $id = $_POST['transaksi_id'];
            $biaya_final = $_POST['biaya_final'];
            $petugas_id = $_SESSION['user_id'];

            if ($this->model->catatKeluar($id, $petugas_id, $biaya_final)) {
                $_SESSION['success'] = "Transaksi Selesai! Kendaraan telah keluar.";
                header("Location: /smk_parkir/admin/exit"); 
                exit;
            }
        }

        require BASE_PATH . '/views/admin/exit.php';
    }
}
?>