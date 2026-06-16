<?php
require_once 'db.php';
session_start();

// Admin zaten giriş yaptıysa direkt panele yönlendiriyoruz
if (isset($_SESSION['admin_logged_in'])) {
    header('Location: admin-panel.php');
    exit;
}

$error = '';

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $username = trim($_POST['username']);
    $password = $_POST['password'];

    // VERİ TABANINI TAMAMEN DEVRE DIŞI BIRAKTIK:
    // Kullanıcı adı 'admin' ve şifre '1234' ise direkt içeri al diyoruz.
    if ($username === 'admin' && $password === '1234') {
        $_SESSION['admin_logged_in'] = true;
        $_SESSION['admin_username'] = 'admin';
        header('Location: admin-panel.php');
        exit;
    } else {
        $error = "Geçici Giriş: Kullanıcı adı 'admin' veya şifre '1234' olmalı!";
    }
}
?>
<!DOCTYPE html>
<html lang="tr">
<head>
    <meta charset="UTF-8">
    <title>Atmaca Rent a Car | Yönetici Girişi</title>
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@4.6.2/dist/css/bootstrap.min.css">
    <link rel="stylesheet" href="style.css">
</head>
<body class="d-flex align-items-center justify-content-center" style="min-height: 100vh;">

<div class="container">
    <div class="row justify-content-center">
        <div class="col-md-4">
            <div class="p-4" style="background-color: var(--bg-card); border: 1px solid rgba(255, 215, 0, 0.2); border-radius: 8px;">
                <h4 class="text-center fw-bold mb-4" style="color: var(--brand-gold);">YÖNETİCİ PANELİ</h4>
                
                <?php if($error): ?>
                    <div class="alert alert-danger small" style="background-color: rgba(211,47,47,0.2); color: #fff; border: 1px solid var(--brand-red);"><?php echo $error; ?></div>
                <?php endif; ?>

                <form action="admin-login.php" method="POST">
                    <div class="form-group">
                        <label class="text-muted small">Kullanıcı Adı</label>
                        <input type="text" name="username" class="form-control text-white" style="background-color: var(--bg-dark); border: 1px solid rgba(255,255,255,0.1);" required>
                    </div>
                    <div class="form-group mb-4">
                        <label class="text-muted small">Şifre</label>
                        <input type="password" name="password" class="form-control text-white" style="background-color: var(--bg-dark); border: 1px solid rgba(255,255,255,0.1);" required>
                    </div>
                    <button type="submit" class="btn btn-custom-premium btn-block text-white">Giriş Yap</button>
                </form>
            </div>
        </div>
    </div>
</div>

</body>
</html>