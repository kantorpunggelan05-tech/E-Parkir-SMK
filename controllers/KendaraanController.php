<?php
require_once BASE_PATH . '/models/KendaraanModel.php';

class KendaraanController {
    private $model;

    public function __construct($db) {
        $this->model = new KendaraanModel($db);
    }

    public function indexAdmin() {
        if ($_SESSION['role'] !== 'admin') { header("Location: /smk_parkir/dashboard"); exit; }
        $keyword = $_GET['q'] ?? null;
        $semua_kendaraan = $this->model->getAllWithOwners($keyword);
        require BASE_PATH . '/views/admin/list_kendaraan.php';
    }

    public function tambah() {
        if (!isset($_SESSION['user_id'])) { header("Location: /smk_parkir/login"); exit; }

        if ($_SERVER['REQUEST_METHOD'] == 'POST') {
            $plat = $_POST['plat_nomor'];
            $merk = $_POST['merk'];
            $jenis = $_POST['jenis'];
            $userId = $_SESSION['user_id'];
            
            // Cek jika ada request redirect khusus (misal dari halaman profile)
            $redirectTo = $_POST['redirect_to'] ?? 'dashboard';

            if ($this->model->cekPlat($plat)) {
                $_SESSION['error'] = "Plat nomor $plat sudah terdaftar!";
            } else {
                if ($this->model->tambah($userId, $plat, $merk, $jenis)) {
                    $_SESSION['success'] = "Kendaraan berhasil ditambahkan!";
                } else {
                    $_SESSION['error'] = "Gagal menambahkan kendaraan.";
                }
            }
            
            // Redirect cerdas sesuai asal form
            if ($redirectTo == 'profile') {
                header("Location: /smk_parkir/profile");
            } else {
                header("Location: /smk_parkir/dashboard");
            }
        }
    }

    public function hapus($id) {
        if (!isset($_SESSION['user_id'])) { header("Location: /smk_parkir/login"); exit; }

        $isAdmin = ($_SESSION['role'] === 'admin');
        
        if ($this->model->hapus($id, $_SESSION['user_id'], $isAdmin)) {
            $_SESSION['success'] = "Kendaraan berhasil dihapus.";
        } else {
            $_SESSION['error'] = "Gagal menghapus kendaraan.";
        }

        // Cek parameter redirect di URL (contoh: ?redirect=profile)
        $redirect = $_GET['redirect'] ?? 'dashboard';
        
        if ($redirect == 'admin') {
            header("Location: /smk_parkir/admin/kendaraan");
        } elseif ($redirect == 'profile') {
            header("Location: /smk_parkir/profile");
        } else {
            header("Location: /smk_parkir/dashboard");
        }
    }
}
?>