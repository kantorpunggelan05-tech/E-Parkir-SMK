<?php
class UserModel {
    private $conn;
    private $table_name = "users";

    public function __construct($db) {
        $this->conn = $db;
    }

    /**
     * Cek apakah email sudah terdaftar & Ambil Data Lengkap User
     * Digunakan saat Login dan Validasi Register
     */
    public function emailExists($email) {
        // Mengambil data lengkap (termasuk created_at untuk info 'Bergabung Sejak')
        $query = "SELECT id, nama_lengkap, email, password, role, created_at 
                  FROM " . $this->table_name . " 
                  WHERE email = ? LIMIT 0,1";
        
        $stmt = $this->conn->prepare($query);
        $stmt->bindParam(1, $email);
        $stmt->execute();
        
        if ($stmt->rowCount() > 0) {
            return $stmt->fetch(PDO::FETCH_ASSOC);
        }
        return false;
    }

    /**
     * Registrasi User Baru atau Tambah Admin
     * @param string $nama
     * @param string $email
     * @param string $password
     * @param string $role (Optional, default 'user')
     */
    public function register($nama, $email, $password, $role = 'user') {
        $query = "INSERT INTO " . $this->table_name . " 
                  (nama_lengkap, email, password, role) 
                  VALUES (:nama, :email, :password, :role)";
        
        $stmt = $this->conn->prepare($query);

        // Enkripsi password sebelum disimpan
        $password_hash = password_hash($password, PASSWORD_BCRYPT);

        $stmt->bindParam(":nama", $nama);
        $stmt->bindParam(":email", $email);
        $stmt->bindParam(":password", $password_hash);
        $stmt->bindParam(":role", $role); // Menggunakan parameter role

        if ($stmt->execute()) {
            return true;
        }
        return false;
    }
}
?>