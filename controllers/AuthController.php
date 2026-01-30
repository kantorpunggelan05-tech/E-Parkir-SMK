<?php
// Pastikan model User dimuat
require_once BASE_PATH . '/models/UserModel.php';

class AuthController {
    private $db;
    private $userModel;

    public function __construct($dbConnection) {
        $this->db = $dbConnection;
        $this->userModel = new UserModel($this->db);
    }

    // ==========================================
    // 1. HALAMAN LOGIN
    // ==========================================
    public function index() {
        // Jika sudah login, lempar ke dashboard
        if (isset($_SESSION['user_id'])) {
            header("Location: /smk_parkir/dashboard");
            exit;
        }
        // Tampilkan view login
        require BASE_PATH . '/views/auth/login.php';
    }

    // ==========================================
    // 2. PROSES LOGIN
    // ==========================================
    public function login() {
        if ($_SERVER['REQUEST_METHOD'] == 'POST') {
            $email = $_POST['email'];
            $password = $_POST['password'];

            // Cek user by email
            $user = $this->userModel->emailExists($email);

            // Verifikasi Password
            if ($user && password_verify($password, $user['password'])) {
                // SIMPAN SESSION LENGKAP (Penting untuk Profil)
                $_SESSION['user_id'] = $user['id'];
                $_SESSION['nama'] = $user['nama_lengkap'];
                $_SESSION['email'] = $user['email']; 
                $_SESSION['role'] = $user['role'];
                $_SESSION['joined_at'] = $user['created_at']; // Untuk info "Bergabung Sejak"

                // Redirect sesuai Role
                if ($user['role'] == 'admin') {
                    header("Location: /smk_parkir/admin"); // Akan diarahkan ke dashboard via index.php
                } else {
                    header("Location: /smk_parkir/dashboard");
                }
            } else {
                $_SESSION['error'] = "Email atau Password salah!";
                header("Location: /smk_parkir/login");
            }
        }
    }

    // ==========================================
    // 3. PROSES REGISTRASI (USER BIASA)
    // ==========================================
    public function register() {
        // Tampilkan form register
        if ($_SERVER['REQUEST_METHOD'] == 'GET') {
            require BASE_PATH . '/views/auth/register.php';
            return;
        }

        // Proses submit register
        if ($_SERVER['REQUEST_METHOD'] == 'POST') {
            $nama = $_POST['nama'];
            $email = $_POST['email'];
            $password = $_POST['password'];

            // Cek apakah email sudah ada
            if ($this->userModel->emailExists($email)) {
                $_SESSION['error'] = "Email sudah terdaftar!";
                header("Location: /smk_parkir/register");
            } else {
                // Simpan user baru (Role default: user)
                if ($this->userModel->register($nama, $email, $password)) {
                    $_SESSION['success'] = "Registrasi berhasil! Silakan login.";
                    header("Location: /smk_parkir/login");
                } else {
                    $_SESSION['error'] = "Gagal mendaftar, terjadi kesalahan sistem.";
                    header("Location: /smk_parkir/register");
                }
            }
        }
    }

    // ==========================================
    // 4. PROSES LOGOUT
    // ==========================================
    public function logout() {
        session_destroy(); // Hapus semua sesi
        header("Location: /smk_parkir/login");
        exit;
    }

    // ==========================================
    // 5. UPDATE PASSWORD (USER & ADMIN)
    // ==========================================
    public function updatePassword() {
        // Hanya bisa diakses via POST dan jika sudah login
        if ($_SERVER['REQUEST_METHOD'] == 'POST') {
            if (!isset($_SESSION['user_id'])) { 
                header("Location: /smk_parkir/login"); 
                exit; 
            }

            $userId = $_SESSION['user_id'];
            $oldPass = $_POST['old_password'];
            $newPass = $_POST['new_password'];
            $confPass = $_POST['confirm_password'];

            // Validasi: Konfirmasi password baru cocok
            if ($newPass !== $confPass) {
                $_SESSION['error'] = "Konfirmasi password baru tidak cocok!";
                header("Location: /smk_parkir/profile");
                exit;
            }

            // Validasi: Panjang password minimal
            if (strlen($newPass) < 6) {
                $_SESSION['error'] = "Password baru minimal 6 karakter!";
                header("Location: /smk_parkir/profile");
                exit;
            }

            // Ambil hash password lama dari database manual
            // (Kita query langsung disini untuk keamanan ganda)
            $stmt = $this->db->prepare("SELECT password FROM users WHERE id = ?");
            $stmt->execute([$userId]);
            $user = $stmt->fetch(PDO::FETCH_ASSOC);

            // Verifikasi password lama
            if ($user && password_verify($oldPass, $user['password'])) {
                // Hash password baru
                $newHash = password_hash($newPass, PASSWORD_BCRYPT);
                
                // Update ke database
                $update = $this->db->prepare("UPDATE users SET password = ? WHERE id = ?");
                
                if ($update->execute([$newHash, $userId])) {
                    $_SESSION['success'] = "Password berhasil diperbarui!";
                } else {
                    $_SESSION['error'] = "Gagal memperbarui password di database.";
                }
            } else {
                $_SESSION['error'] = "Password lama salah! Mohon cek kembali.";
            }
            
            // Kembali ke halaman profil
            header("Location: /smk_parkir/profile");
            exit;
        }
    }

    // ==========================================
    // 6. TAMBAH ADMIN (KHUSUS ROLE ADMIN)
    // ==========================================
    public function tambahAdmin() {
        // Cek apakah yang akses adalah Admin
        if (!isset($_SESSION['role']) || $_SESSION['role'] !== 'admin') {
            header("Location: /smk_parkir/dashboard");
            exit;
        }

        if ($_SERVER['REQUEST_METHOD'] == 'POST') {
            $nama = $_POST['nama'];
            $email = $_POST['email'];
            $password = $_POST['password'];

            if ($this->userModel->emailExists($email)) {
                $_SESSION['error'] = "Email petugas sudah terdaftar!";
            } else {
                // Panggil register dengan role 'admin'
                // Pastikan UserModel sudah mendukung parameter role di fungsi register()
                if ($this->userModel->register($nama, $email, $password, 'admin')) {
                    $_SESSION['success'] = "Petugas baru ($nama) berhasil ditambahkan!";
                } else {
                    $_SESSION['error'] = "Gagal menambahkan petugas.";
                }
            }
            // Kembali ke halaman profil admin
            header("Location: /smk_parkir/profile");
            exit;
        }
    }
}
?>