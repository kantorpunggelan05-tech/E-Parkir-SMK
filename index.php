<?php
session_start();

// --- 1. KONFIGURASI TIMEZONE & PATH (WAJIB) ---
// Set Timezone ke Asia/Jakarta (WIB) agar perhitungan durasi parkir & laporan akurat
date_default_timezone_set('Asia/Jakarta');

// Mencegah error "file not found" pada include/require dengan mendefinisikan Path Root
define('BASE_PATH', __DIR__);

// --- 2. LOAD CONFIG & CONTROLLERS ---
require_once BASE_PATH . '/config/database.php';

// Memuat semua controller yang telah dibuat
require_once BASE_PATH . '/controllers/AuthController.php';
require_once BASE_PATH . '/controllers/DashboardController.php';
require_once BASE_PATH . '/controllers/KendaraanController.php';
require_once BASE_PATH . '/controllers/ParkirController.php';
require_once BASE_PATH . '/controllers/LaporanController.php';

// --- 3. INISIALISASI DATABASE ---
$database = new Database();
$db = $database->getConnection();

// --- 4. SYSTEM ROUTING (PENGATUR ALUR URL) ---
$request = $_SERVER['REQUEST_URI'];
$base_path = '/smk_parkir'; // Sesuaikan dengan nama folder di htdocs

// Bersihkan URL dari folder root & query string (misal ?id=1)
$path = str_replace($base_path, '', $request);
$path = strtok($path, '?');

// --- 5. LOGIKA SWITCH CASE (ROUTER) ---
switch ($path) {
    // === AUTHENTICATION (LOGIN/REGISTER/LOGOUT) ===
    case '/':
    case '/login':
        $controller = new AuthController($db);
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $controller->login();
        } else {
            $controller->index();
        }
        break;

    case '/register':
        $controller = new AuthController($db);
        $controller->register();
        break;

    case '/logout':
        $controller = new AuthController($db);
        $controller->logout();
        break;

    // === DASHBOARD UTAMA ===
    case '/dashboard':
        $controller = new DashboardController($db);
        $controller->index();
        break;

    case '/admin':
        // Shortcut jika user mengetik /admin, arahkan ke dashboard
        header("Location: /smk_parkir/dashboard");
        break;

    // === MANAJEMEN KENDARAAN (USER & ADMIN) ===
    case '/kendaraan/tambah':
        $controller = new KendaraanController($db);
        $controller->tambah();
        break;

    case '/kendaraan/hapus':
        $id = $_GET['id'] ?? null;
        if($id){
            $controller = new KendaraanController($db);
            $controller->hapus($id);
        } else {
            header("Location: /smk_parkir/dashboard");
        }
        break;
        
    case '/admin/kendaraan': // Admin melihat semua kendaraan
        $controller = new KendaraanController($db);
        $controller->indexAdmin();
        break;

    // === FITUR PROFIL & PENGATURAN AKUN ===
    case '/profile':
        if(!isset($_SESSION['user_id'])) { header("Location: /smk_parkir/login"); exit; }
        
        // LOGIKA PEMISAH TAMPILAN PROFIL BERDASARKAN ROLE
        if ($_SESSION['role'] == 'admin') {
            // Profil Admin (Fokus ke keamanan & kelola petugas)
            require BASE_PATH . '/views/admin/profile.php';
        } else {
            // Profil User (Ada daftar kendaraan pribadi)
            require BASE_PATH . '/views/user/profile.php';
        }
        break;
        
    case '/profile/update':
        // Route khusus untuk memproses Ganti Password
        $controller = new AuthController($db);
        $controller->updatePassword();
        break;

    // === FITUR KHUSUS ADMIN ===
    case '/admin/tambah': // Fitur Admin menambahkan Admin Baru
        $controller = new AuthController($db);
        $controller->tambahAdmin();
        break;

    case '/admin/entry':
        // Halaman input kendaraan masuk
        $controller = new ParkirController($db);
        $controller->entry();
        break;

    case '/admin/exit':
        // Halaman proses kendaraan keluar & bayar
        $controller = new ParkirController($db);
        $controller->exit();
        break;

    case '/admin/laporan':
        // Halaman laporan pendapatan
        $controller = new LaporanController($db);
        $controller->index();
        break;

    // === HALAMAN ERROR (404 Not Found) ===
    default:
        http_response_code(404);
        echo "<div style='text-align:center; padding:50px; font-family:sans-serif;'>";
        echo "<h1 style='font-size:80px; margin:0; color:#dc3545;'>404</h1>";
        echo "<h3>Halaman Tidak Ditemukan</h3>";
        echo "<p>Maaf, halaman yang Anda tuju tidak tersedia dalam sistem E-Parkir.</p>";
        echo "<a href='/smk_parkir/dashboard' style='text-decoration:none; background:#0d6efd; color:white; padding:10px 20px; border-radius:5px;'>Kembali ke Dashboard</a>";
        echo "</div>";
        break;
}
?>