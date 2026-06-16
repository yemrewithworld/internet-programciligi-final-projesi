<?php
require_once 'db.php';
session_start();

// URL'den gelen araç ID'sini alıyoruz ve güvenli hale getiriyoruz
$vehicle_id = isset($_GET['id']) ? (int)$_GET['id'] : 0;

// Araç veritabanında var mı kontrol ediyoruz
$stmt = $pdo->prepare("SELECT * FROM vehicles WHERE id = ? AND is_available = 1");
$stmt->execute([$vehicle_id]);
$vehicle = $stmt->fetch();

// Araç bulunamadıysa ana sayfaya yönlendiriyoruz
if (!$vehicle) {
    header('Location: index.php');
    exit;
}

$error = '';
$success = '';

// Kiralama formu gönderildiğinde çalışacak alan
if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    // Önce kullanıcının giriş yapıp yapmadığını kontrol ediyoruz
    if (!isset($_SESSION['customer_id'])) {
        $error = "Rezervasyon yapabilmek için lütfen önce müşteri girişi yapınız.";
    } else {
        $customer_id = $_SESSION['customer_id'];
        $start_date  = $_POST['start_date'];
        $end_date    = $_POST['end_date'];

        if (empty($start_date) || empty($end_date)) {
            $error = "Lütfen başlangıç ve bitiş tarihlerini eksiksiz seçiniz.";
        } elseif (strtotime($start_date) < strtotime(date('Y-m-d'))) {
            $error = "Geçmiş bir tarihe rezervasyon yapılamaz.";
        } elseif (strtotime($end_date) < strtotime($start_date)) {
            $error = "Bitiş tarihi, başlangıç tarihinden önce olamaz.";
        } else {
            // İki tarih arasındaki gün sayısını hesaplıyoruz
            $diff = strtotime($end_date) - strtotime($start_date);
            $days = ceil($diff / (60 * 60 * 24)) + 1; // Başlangıç ve bitiş dahil
            
            // Toplam tutarı hesaplıyoruz
            $total_price = $days * $vehicle['daily_price'];

            // Rezervasyonu veritabanına kaydediyoruz
            $insert = $pdo->prepare("INSERT INTO reservations (vehicle_id, customer_id, start_date, end_date, total_price, status) VALUES (?, ?, ?, ?, ?, 'Beklemede')");
            
            if ($insert->execute([$vehicle_id, $customer_id, $start_date, $end_date, $total_price])) {
                $success = "Rezervasyon talebiniz başarıyla alınmıştır. Müşteri temsilcilerimiz en kısa sürede sizinle iletişime geçecektir.";
            } else {
                $error = "Sistemsel bir hata oluştu, lütfen daha sonra tekrar deneyiniz.";
            }
        }
    }
}
?>
<!DOCTYPE html>
<html lang="tr">
<head>
    <meta charset="UTF-8">
    <title>Atmaca Rent a Car | <?php echo htmlspecialchars($vehicle['brand'] . ' ' . $vehicle['model']); ?></title>
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@4.6.2/dist/css/bootstrap.min.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <link rel="stylesheet" href="style.css">
</head>
<body>

    <nav class="navbar navbar-expand-lg navbar-dark bg-dark sticky-top">
        <div class="container">
            <a class="navbar-brand fs-3 fw-bold" href="index.php">ATMACA <span style="color: var(--brand-red);">RENT A CAR</span></a>
            <div class="collapse navbar-collapse" id="navbarNav">
                <ul class="navbar-nav ml-auto align-items-center">
                    <li class="nav-item"><a class="nav-link" href="index.php">Ana Sayfa</a></li>
                    <li class="nav-item active"><a class="nav-link" href="index.php#vehicles">Filomuz</a></li>
                    <li class="nav-item ms-3">
                        <?php if(isset($_SESSION['customer_id'])): ?>
                            <span class="text-white mr-3">Hoş geldiniz, <b style="color: var(--brand-gold);"><?php echo htmlspecialchars($_SESSION['customer_name']); ?></b></span>
                            <a href="logout.php" class="btn btn-sm btn-outline-danger px-3 py-1">Çıkış Yap</a>
                        <?php else: ?>
                            <a href="login.php" class="btn btn-sm btn-custom-premium px-3 py-1 text-white">MÜŞTERİ GİRİŞİ</a>
                        <?php endif; ?>
                    </li>
                </ul>
            </div>
        </div>
    </nav>

    <div class="container my-5 py-4">
        <div class="row">
            <div class="col-lg-7 mb-4">
                <div class="p-2" style="background-color: var(--bg-card); border-radius: 8px; border: 1px solid rgba(255,255,255,0.05);">
                    <img src="<?php echo !empty($vehicle['image_url']) ? $vehicle['image_url'] : 'https://via.placeholder.com/600x400/16161a/ffffff?text=Atmaca+Premium'; ?>" class="img-fluid rounded" alt="<?php echo $vehicle['model']; ?>" style="width: 100%;">
                </div>
                <h2 class="mt-4 fw-bold"><?php echo htmlspecialchars($vehicle['brand']); ?> <span style="color: var(--brand-red);"><?php echo htmlspecialchars($vehicle['model']); ?></span></h2>
                <div class="gold-divider my-3" style="width: 150px; background: var(--brand-gold);"></div>
                
                <div class="row text-center mt-4">
                    <div class="col-4">
                        <div class="p-3" style="background-color: var(--bg-card); border-radius: 6px;">
                            <i class="fa-solid fa-gauge-simple-high mb-2" style="color: var(--brand-red); font-size: 1.5rem;"></i>
                            <small class="text-muted d-block">Motor Gücü</small>
                            <span class="font-weight-bold"><?php echo htmlspecialchars($vehicle['engine_power']); ?></span>
                        </div>
                    </div>
                    <div class="col-4">
                        <div class="p-3" style="background-color: var(--bg-card); border-radius: 6px;">
                            <i class="fa-solid fa-gas-pump mb-2" style="color: var(--brand-red); font-size: 1.5rem;"></i>
                            <small class="text-muted d-block">Yakit Tipi</small>
                            <span class="font-weight-bold"><?php echo htmlspecialchars($vehicle['fuel_type']); ?></span>
                        </div>
                    </div>
                    <div class="col-4">
                        <div class="p-3" style="background-color: var(--bg-card); border-radius: 6px;">
                            <i class="fa-solid fa-calendar-days mb-2" style="color: var(--brand-red); font-size: 1.5rem;"></i>
                            <small class="text-muted d-block">Model Yılı</small>
                            <span class="font-weight-bold"><?php echo $vehicle['year']; ?></span>
                        </div>
                    </div>
                </div>
            </div>

            <div class="col-lg-5 mb-4">
                <div class="p-4 h-100" style="background-color: var(--bg-card); border: 1px solid rgba(211, 47, 47, 0.2); border-radius: 8px;">
                    <h4 class="fw-bold mb-2">REZERVASYON <span style="color: var(--brand-red);">FORMA</span></h4>
                    <p class="text-muted small">Seçtiğiniz tarih aralığı için fiyat otomatik hesaplanacaktır.</p>
                    
                    <div class="my-3 p-3 text-center rounded" style="background-color: var(--bg-dark); border-left: 4px solid var(--brand-gold);">
                        <span class="text-muted small d-block">Günlük Kiralama Bedeli</span>
                        <span style="color: var(--brand-gold); font-size: 1.8rem; font-weight: bold;"><?php echo number_format($vehicle['daily_price'], 0, ',', '.'); ?> ₺</span>
                    </div>

                    <?php if($error): ?>
                        <div class="alert alert-danger small" style="background-color: rgba(211,47,47,0.2); color: #fff; border: 1px solid var(--brand-red);"><?php echo $error; ?></div>
                    <?php endif; ?>
                    <?php if($success): ?>
                        <div class="alert alert-success small" style="background-color: rgba(40,167,69,0.2); color: #fff; border: 1px solid #28a745;"><?php echo $success; ?></div>
                    <?php endif; ?>

                    <form action="arac-detay.php?id=<?php echo $vehicle['id']; ?>" method="POST" class="mt-4">
                        <div class="form-group">
                            <label class="text-muted small">Alış Tarihi</label>
                            <input type="date" name="start_date" class="form-control text-white" style="background-color: var(--bg-dark); border: 1px solid rgba(255,255,255,0.1);" min="<?php echo date('Y-m-d'); ?>" required>
                        </div>
                        <div class="form-group mb-4">
                            <label class="text-muted small">İade Tarihi</label>
                            <input type="date" name="end_date" class="form-control text-white" style="background-color: var(--bg-dark); border: 1px solid rgba(255,255,255,0.1);" min="<?php echo date('Y-m-d'); ?>" required>
                        </div>

                        <?php if(isset($_SESSION['customer_id'])): ?>
                            <button type="submit" class="btn btn-custom-premium btn-block text-white py-3">REZERVASYON TALEBİ OLUŞTUR</button>
                        <?php else: ?>
                            <a href="login.php" class="btn btn-outline-light btn-block py-3" style="letter-spacing: 1px; font-weight: 600;">KİRALAMAK İÇİN GİRİŞ YAPIN</a>
                        <?php endif; ?>
                    </form>
                </div>
            </div>
        </div>
    </div>

    <footer class="text-center py-4 mt-5" style="background-color: var(--bg-card); border-top: 1px solid rgba(255,215,0,0.15);">
        <p class="mb-0 text-muted" style="font-size: 0.9rem;">&copy; 2026 Atmaca Rent a Car - Tüm Hakları Saklıdır.</p>
    </footer>

</body>
</html>