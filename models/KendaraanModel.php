<?php
class KendaraanModel {
    private $conn;
    private $table = "kendaraan";

    public function __construct($db) {
        $this->conn = $db;
    }

    // ... (KODE LAMA TETAP ADA) ...

    // --- TAMBAHKAN KODE INI DI BAGIAN BAWAH CLASS ---
    
    // Ambil SEMUA kendaraan (untuk Admin) + Fitur Cari
    public function getAllWithOwners($keyword = null) {
        $query = "SELECT k.*, u.nama_lengkap 
                  FROM " . $this->table . " k 
                  JOIN users u ON k.user_id = u.id ";
        
        if ($keyword) {
            $query .= "WHERE k.plat_nomor LIKE :k OR u.nama_lengkap LIKE :k ";
        }
        
        $query .= "ORDER BY k.created_at DESC";
        
        $stmt = $this->conn->prepare($query);
        if ($keyword) {
            $keyword = "%$keyword%";
            $stmt->bindParam(':k', $keyword);
        }
        
        $stmt->execute();
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }
    
    // ... (KODE LAMA TETAP ADA) ...
    
    // Update sedikit fungsi hapus agar Admin bisa menghapus punya siapa saja
    // Ubah fungsi hapus() yang lama menjadi:
    public function hapus($id, $userId, $isAdmin = false) {
        if ($isAdmin) {
             // Admin bisa hapus tanpa cek user_id
             $query = "DELETE FROM " . $this->table . " WHERE id = ?";
             $stmt = $this->conn->prepare($query);
             return $stmt->execute([$id]);
        } else {
             // User biasa hanya bisa hapus miliknya sendiri
             $query = "DELETE FROM " . $this->table . " WHERE id = ? AND user_id = ?";
             $stmt = $this->conn->prepare($query);
             return $stmt->execute([$id, $userId]);
        }
    }
    
    // Tambah & CekPlat & getAllByUser biarkan tetap sama...
    // Salin ulang fungsi lama Anda jika tidak ingin bingung, 
    // atau cukup tambahkan getAllWithOwners dan edit fungsi hapus.
    
    // (Fungsi lama untuk referensi agar tidak hilang saat copy-paste)
    public function getAllByUser($userId) {
        $query = "SELECT * FROM " . $this->table . " WHERE user_id = ? ORDER BY created_at DESC";
        $stmt = $this->conn->prepare($query);
        $stmt->bindParam(1, $userId);
        $stmt->execute();
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }
    public function tambah($userId, $plat, $merk, $jenis) {
        $query = "INSERT INTO " . $this->table . " (user_id, plat_nomor, merk_kendaraan, jenis) VALUES (?, ?, ?, ?)";
        $stmt = $this->conn->prepare($query);
        $plat = strtoupper(htmlspecialchars(strip_tags($plat)));
        $merk = htmlspecialchars(strip_tags($merk));
        return $stmt->execute([$userId, $plat, $merk, $jenis]);
    }
    public function cekPlat($plat) {
        $query = "SELECT id FROM " . $this->table . " WHERE plat_nomor = ?";
        $stmt = $this->conn->prepare($query);
        $stmt->execute([$plat]);
        return $stmt->rowCount() > 0;
    }
}
?>