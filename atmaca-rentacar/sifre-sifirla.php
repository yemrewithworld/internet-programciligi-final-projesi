<?php
// Arka plandaki tüm hataları ekrana zorla basmasını sağlıyoruz
ini_set('display_errors', 1);
ini_set('display_startup_errors', 1);
error_reporting(E_ALL);

// Veritabanı bağlantısını çağırıyoruz
require_once 'db.php';

// Giriş bilgileri
$yeni_kullanici = 'admin';
$yeni_sifre = 'admin123';

// Şifreyi en kararlı şekilde hash'liyoruz
$hashed_password = password_hash($yeni_sifre, PASSWORD_BCRYPT);

try {
    // 1. Önce admins tablosu gerçekten var mı diye kontrol edip yoksa oluşturalım
    $pdo->exec("CREATE TABLE IF NOT EXISTS admins (
        id INT AUTO_INCREMENT PRIMARY KEY,
        username VARCHAR(50) NOT NULL UNIQUE,
        password VARCHAR(255) NOT NULL,
        created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
    ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;");

    // 2. Tablonun içini temizleyelim
    $pdo->exec("TRUNCATE TABLE admins");
    
    // 3. Yeni temiz admin hesabını ekleyelim
    $stmt = $pdo->prepare("INSERT INTO admins (id, username, password) VALUES (1, ?, ?)");
    $stmt->execute([$yeni_kullanici, $hashed_password]);
    
    // Her şey yolunda giderse ekrana basılacak mesaj
    echo "<div style='padding:20px; background:#28a745; color:#fff; font-family:sans-serif; border-radius:5px;'>";
    echo "<h3>Başarılı Dostum!</h3>";
    echo "Yönetici hesabı başarıyla sıfırlandı ve oluşturuldu.<br><br>";
    echo "<b>Kullanıcı Adı:</b> admin<br>";
    echo "<b>Şifre:</b> admin123<br><br>";
    echo "Şimdi <a href='admin-login.php' style='color:#fff; font-weight:bold;'>admin-login.php</a> sayfasına giderek giriş yapabilirsin.";
    echo "</div>";

} catch (PDOException $e) {
    // Eğer veritabanı bağlantısında veya sorguda hata varsa burası çalışacak
    echo "<div style='padding:20px; background:#dc3545; color:#fff; font-family:sans-serif; border-radius:5px;'>";
    echo "<h3>Veritabanı Hatası Çıktı Kanka!</h3>";
    echo "<b>Hata Mesajı:</b> " . $e->getMessage();
    echo "</div>";
}
?>