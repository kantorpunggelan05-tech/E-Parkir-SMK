<?php
class TransaksiModel {
    private $conn;
    private $table = "transaksi_parkir";

    public function __construct($db) {
        $this->conn = $db;
    }

    // --- FITUR BARU: Cari Parkir Aktif Berdasarkan User ID Pemilik ---
    public function getActiveParkingByOwner($userId) {
        $query = "SELECT t.* FROM " . $this->table . " t
                  JOIN kendaraan k ON t.plat_nomor = k.plat_nomor
                  WHERE k.user_id = :uid 
                  AND t.status = 'masuk' 
                  ORDER BY t.waktu_masuk DESC LIMIT 1";
        
        $stmt = $this->conn->prepare($query);
        $stmt->bindParam(':uid', $userId);
        $stmt->execute();
        
        return $stmt->fetch(PDO::FETCH_ASSOC);
    }

    // --- LOGIKA HITUNG BIAYA (REALTIME & REVISI ATURAN) ---
    public function hitungEstimasi($waktu_masuk, $jenis) {
        $masuk = new DateTime($waktu_masuk);
        $sekarang = new DateTime(); // Waktu saat ini
        $diff = $masuk->diff($sekarang);

        // Hitung total menit agar presisi
        $total_menit = ($diff->days * 24 * 60) + ($diff->h * 60) + $diff->i;

        // Ambil tarif dasar (Bisa juga dari database tabel tarif)
        $tarif_per_jam = ($jenis == 'mobil') ? 5000 : 2000;

        // --- ATURAN BARU ---
        // Jika kurang dari 60 menit (1 jam), Biaya Rp 0
        if ($total_menit < 60) {
            $total_jam = 0; // Belum dihitung jam
            $total_biaya = 0;
        } else {
            // Jika sudah masuk 1 jam atau lebih
            // Hitung pembulatan ke atas. Contoh: 61 menit = 2 jam
            $total_jam = ceil($total_menit / 60);
            $total_biaya = $total_jam * $tarif_per_jam;
        }

        return [
            'durasi_jam' => $total_jam,
            'durasi_teks' => $diff->format('%d Hari, %h Jam, %i Menit'),
            'biaya' => $total_biaya
        ];
    }
    
    // ... (Fungsi CRUD Dasar Tetap Sama) ...

    public function catatMasuk($plat, $jenis) {
        $kode = "P-" . time() . "-" . strtoupper(substr($plat, -2));
        $query = "INSERT INTO " . $this->table . " (kode_karcis, plat_nomor, jenis_kendaraan, waktu_masuk, status) VALUES (:kode, :plat, :jenis, NOW(), 'masuk')";
        $stmt = $this->conn->prepare($query);
        $stmt->bindParam(':kode', $kode);
        $stmt->bindParam(':plat', $plat);
        $stmt->bindParam(':jenis', $jenis);
        if ($stmt->execute()) return $kode;
        return false;
    }

    public function cekKendaraanKeluar($keyword) {
        $query = "SELECT * FROM " . $this->table . " WHERE (plat_nomor = :k OR kode_karcis = :k) AND status = 'masuk' LIMIT 1";
        $stmt = $this->conn->prepare($query);
        $stmt->bindParam(':k', $keyword);
        $stmt->execute();
        return $stmt->fetch(PDO::FETCH_ASSOC);
    }

    public function catatKeluar($id, $petugasId, $biaya) {
        $query = "UPDATE " . $this->table . " SET waktu_keluar = NOW(), biaya_akhir = :biaya, status = 'keluar', petugas_id = :pid WHERE id = :id";
        $stmt = $this->conn->prepare($query);
        $stmt->bindParam(':biaya', $biaya);
        $stmt->bindParam(':pid', $petugasId);
        $stmt->bindParam(':id', $id);
        return $stmt->execute();
    }
    
    // Fungsi Statistik
    public function countParkirAktif() {
        $stmt = $this->conn->prepare("SELECT COUNT(*) as total FROM " . $this->table . " WHERE status = 'masuk'");
        $stmt->execute(); return $stmt->fetch(PDO::FETCH_ASSOC)['total'];
    }
    public function getPendapatanHariIni() {
        $stmt = $this->conn->prepare("SELECT SUM(biaya_akhir) as total FROM " . $this->table . " WHERE status = 'keluar' AND DATE(waktu_keluar) = CURDATE()");
        $stmt->execute(); return $stmt->fetch(PDO::FETCH_ASSOC)['total'] ?? 0;
    }
    public function getRecentParkir() {
        $stmt = $this->conn->prepare("SELECT * FROM " . $this->table . " WHERE status = 'masuk' ORDER BY waktu_masuk DESC LIMIT 10");
        $stmt->execute(); return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }
}
?>