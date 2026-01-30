<?php
// Pastikan BASE_PATH didefinisikan di index.php
if (!defined('BASE_PATH')) { exit('Akses langsung tidak diizinkan.'); }

require_once BASE_PATH . '/models/KendaraanModel.php';
require_once BASE_PATH . '/models/TransaksiModel.php';

class DashboardController {
    private $kendaraanModel;
    private $transaksiModel;

    public function __construct($db) {
        $this->kendaraanModel = new KendaraanModel($db);
        $this->transaksiModel = new TransaksiModel($db);
    }

    public function index() {
        if (!isset($_SESSION['user_id'])) { header("Location: /smk_parkir/login"); exit; }

        $role = $_SESSION['role'];
        $userId = $_SESSION['user_id'];

        if ($role == 'admin') {
            // --- LOGIKA ADMIN ---
            $title = "Dashboard Admin - E-Parkir";
            $total_parkir = $this->transaksiModel->countParkirAktif();
            $pendapatan = $this->transaksiModel->getPendapatanHariIni();
            $recent_parkir = $this->transaksiModel->getRecentParkir();

            $viewPath = BASE_PATH . '/views/admin/dashboard.php';
            if (file_exists($viewPath)) require $viewPath;

        } else {
            // --- LOGIKA USER (SISWA/GURU) ---
            $title = "Dashboard Siswa/Guru";
            
            // 1. Ambil daftar kendaraan terdaftar
            $daftar_kendaraan = $this->kendaraanModel->getAllByUser($userId);
            
            // 2. CEK STATUS PARKIR REAL-TIME
            // Mencari apakah ada kendaraan milik user ini yang statusnya 'masuk'
            $parkir_aktif = $this->transaksiModel->getActiveParkingByOwner($userId);
            
            $info_parkir = null;
            if ($parkir_aktif) {
                // Jika ada, hitung durasi dan biaya saat ini juga
                $hitung = $this->transaksiModel->hitungEstimasi($parkir_aktif['waktu_masuk'], $parkir_aktif['jenis_kendaraan']);
                
                $info_parkir = [
                    'plat' => $parkir_aktif['plat_nomor'],
                    'karcis' => $parkir_aktif['kode_karcis'],
                    'masuk' => $parkir_aktif['waktu_masuk'],
                    'durasi' => $hitung['durasi_teks'],
                    'biaya' => $hitung['biaya']
                ];
            }
            
            $viewPath = BASE_PATH . '/views/user/dashboards.php';
            if (file_exists($viewPath)) require $viewPath;
        }
    }
}
?>