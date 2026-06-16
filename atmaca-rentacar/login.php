<?php
require_once 'db.php';
session_start();

if(isset($_SESSION['customer_id'])){
    header('Location: index.php');
    exit;
}

$error = '';

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $email = trim($_POST['email']);
    $password = $_POST['password'];

    if (empty($email) || empty($password)) {
        $error = "Boş alan bırakma kanka.";
    } else {
        $stmt = $pdo->prepare("SELECT * FROM customers WHERE email = ?");
        $stmt->execute([$email]);
        $customer = $stmt->fetch();

        // Kullanıcı var mı ve şifre doğru mu kontrolü
        if ($customer && password_verify($password, $customer['password'])) {
            $_SESSION['customer_id'] = $customer['id'];
            $_SESSION['customer_name'] = $customer['full_name'];
            header('Location: index.php');
            exit;
        } else {
            $error = "E-posta veya şifre hatalı dostum.";
        }
    }
}
?>
<!DOCTYPE html>
<html lang="tr">
<head>
    <meta charset="UTF-8">
    <title>Atmaca Rent a Car | Giriş Yap</title>
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@4.6.2/dist/css/bootstrap.min.css">
    <link rel="stylesheet" href="style.css">
</head>
<body class="d-flex align-items-center justify-content-center" style="min-height: 100vh;">

<div class="container">
    <div class="row justify-content-center">
        <div class="col-md-5">
            <div class="p-4" style="background-color: var(--bg-card); border: 1px solid rgba(211, 47, 47, 0.2); border-radius: 8px;">
                <h3 class="text-center fw-bold mb-4">ATMACA <span style="color: var(--brand-red);">GİRİŞ YAP</span></h3>
                
                <?php if($error): ?>
                    <div class="alert alert-danger" style="background-color: rgba(211,47,47,0.2); color: #fff; border: 1px solid var(--brand-red);"><?php echo $error; ?></div>
                <?php endif; ?>

                <form action="login.php" method="POST">
                    <div class="form-group">
                        <label class="text-muted small">E-Posta Adresi</label>
                        <input type="email" name="email" class="form-control text-white" style="background-color: var(--bg-dark); border: 1px solid rgba(255,255,255,0.1);" required>
                    </div>
                    <div class="form-group mb-4">
                        <label class="text-muted small">Şifre</label>
                        <input type="password" name="password" class="form-control text-white" style="background-color: var(--bg-dark); border: 1px solid rgba(255,255,255,0.1);" required>
                    </div>
                    <button type="submit" class="btn btn-custom-premium btn-block text-white">Giriş Yap</button>
                </form>
                <div class="text-center mt-3">
                    <a href="register.php" style="color: var(--brand-gold); font-size: 0.9rem;">Henüz hesabın yok mu? Kayıt Ol</a>
                </div>
            </div>
        </div>
    </div>
</div>

</body>
</html>