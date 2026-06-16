<?php
require_once 'db.php';
session_start();

// Eğer zaten giriş yapmışsa ana sayfaya şutlayalım
if(isset($_SESSION['customer_id'])){
    header('Location: index.php');
    exit;
}

$error = '';
$success = '';

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $full_name = trim($_POST['full_name']);
    $email = trim($_POST['email']);
    $phone = trim($_POST['phone']);
    $password = $_POST['password'];

    if (empty($full_name) || empty($email) || empty($phone) || empty($password)) {
        $error = " tüm alanları doldurman gerekiyor.";
    } else {
        // E-posta adresi daha önce alınmış mı kontrol edelim
        $stmt = $pdo->prepare("SELECT id FROM customers WHERE email = ?");
        $stmt->execute([$email]);
        if ($stmt->fetch()) {
            $error = "Bu e-posta adresi zaten kayıtlı.";
        } else {
            // Şifreyi güvenli bir şekilde hash'liyoruz
            $hashed_password = password_hash($password, PASSWORD_BCRYPT);
            
            $insert = $pdo->prepare("INSERT INTO customers (full_name, email, phone, password) VALUES (?, ?, ?, ?)");
            if ($insert->execute([$full_name, $email, $phone, $hashed_password])) {
                $success = "Kayıt başarılı! Şimdi giriş yapabilirsin.";
            } else {
                $error = "Sistemsel bir hata oluştu, tekrar dene.";
            }
        }
    }
}
?>
<!DOCTYPE html>
<html lang="tr">
<head>
    <meta charset="UTF-8">
    <title>Atmaca Rent a Car | Kayıt Ol</title>
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@4.6.2/dist/css/bootstrap.min.css">
    <link rel="stylesheet" href="style.css">
</head>
<body class="d-flex align-items-center justify-content-center" style="min-height: 100vh;">

<div class="container">
    <div class="row justify-content-center">
        <div class="col-md-5">
            <div class="p-4" style="background-color: var(--bg-card); border: 1px solid rgba(211, 47, 47, 0.2); border-radius: 8px;">
                <h3 class="text-center fw-bold mb-4">ATMACA <span style="color: var(--brand-red);">KAYIT OL</span></h3>
                
                <?php if($error): ?>
                    <div class="alert alert-danger" style="background-color: rgba(211,47,47,0.2); color: #fff; border: 1px solid var(--brand-red);"><?php echo $error; ?></div>
                <?php endif; ?>
                <?php if($success): ?>
                    <div class="alert alert-success" style="background-color: rgba(40,167,69,0.2); color: #fff; border: 1px solid #28a745;"><?php echo $success; ?></div>
                <?php endif; ?>

                <form action="register.php" method="POST">
                    <div class="form-group">
                        <label class="text-muted small">Ad Soyadı</label>
                        <input type="text" name="full_name" class="form-control text-white" style="background-color: var(--bg-dark); border: 1px solid rgba(255,255,255,0.1);" required>
                    </div>
                    <div class="form-group">
                        <label class="text-muted small">E-Posta Adresi</label>
                        <input type="email" name="email" class="form-control text-white" style="background-color: var(--bg-dark); border: 1px solid rgba(255,255,255,0.1);" required>
                    </div>
                    <div class="form-group">
                        <label class="text-muted small">Telefon Numarası</label>
                        <input type="text" name="phone" class="form-control text-white" style="background-color: var(--bg-dark); border: 1px solid rgba(255,255,255,0.1);" placeholder="0555..." required>
                    </div>
                    <div class="form-group mb-4">
                        <label class="text-muted small">Şifre</label>
                        <input type="password" name="password" class="form-control text-white" style="background-color: var(--bg-dark); border: 1px solid rgba(255,255,255,0.1);" required>
                    </div>
                    <button type="submit" class="btn btn-custom-premium btn-block text-white">Kayıt Ol</button>
                </form>
                <div class="text-center mt-3">
                    <a href="login.php" style="color: var(--brand-gold); font-size: 0.9rem;">Zaten hesabın var mı? Giriş Yap</a>
                </div>
            </div>
        </div>
    </div>
</div>

</body>
</html>