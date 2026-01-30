<?php
// Load Koneksi Database
require_once 'config/database.php';

try {
    $database = new Database();
    $db = $database->getConnection();

    // 1. Password yang diinginkan
    $password_baru = "admin123";
    
    // 2. Enkripsi password sesuai standar PHP server Anda
    $password_hash = password_hash($password_baru, PASSWORD_BCRYPT);

    // 3. Update User Admin
    // Kita gunakan email admin@smk.com sebagai target
    $query = "UPDATE users SET password = :pass, role = 'admin' WHERE email = 'admin@smk.com'";
    $stmt = $db->prepare($query);
    $stmt->bindParam(':pass', $password_hash);

    if ($stmt->execute()) {
        echo "<h1>BERHASIL!</h1>";
        echo "<p>Password untuk <b>admin@smk.com</b> berhasil di-reset menjadi: <b>$password_baru</b></p>";
        echo "<p>Silakan <a href='/smk_parkir/login'>LOGIN DISINI</a></p>";
    } else {
        echo "<h1>GAGAL UPDATE</h1>";
    }

} catch(PDOException $e) {
    echo "Error Database: " . $e->getMessage();
}
?>