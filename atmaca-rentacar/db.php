<?php
// db.php - Atmaca Rent a Car Veritabanı Bağlantısı

$host     = 'localhost';
$db_name  = 'atmaca_rentacar'; // Veritabanı adın neyse onunla değiştir 
$username = 'root';            // Localhost kullanıcı adın
$password = '';                // Localhost şifren (Genelde boş olur)
$charset  = 'utf8mb4';

try {
    $dsn = "mysql:host=$host;dbname=$db_name;charset=$charset";
    $options = [
        PDO::ATTR_ERRMODE            => PDO::ERRMODE_EXCEPTION,
        PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
        PDO::ATTR_EMULATE_PREPARES   => false,
    ];
    
    $pdo = new PDO($dsn, $username, $password, $options);
    
} catch (PDOException $e) {
     // Hata durumunda ekrana mesaj basıyoruz
     die("Veritabanı bağlantı hatası kanka: " . $e->getMessage());
}
?>