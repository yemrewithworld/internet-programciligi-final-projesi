<?php
require_once 'db.php';
session_start();

// Admin giriş kontrolü
if (!isset($_SESSION['admin_logged_in'])) {
    header('Location: admin-login.php');
    exit;
}

$success_message = '';
$error_message = '';

// URL'den gelen araç ID'sini alıyoruz
$vehicle_id = isset($_GET['id']) ? (int)$_GET['id'] : 0;

// Düzenlenecek aracı veritabanından çekiyoruz
$stmt = $pdo->prepare("SELECT * FROM vehicles WHERE id = ?");
$stmt->execute([$vehicle_id]);
$vehicle = $stmt->fetch();

// Araç bulunamadıysa panele geri gönderiyoruz
if (!$vehicle) {
    header('Location: admin-panel.php');
    exit;
}

// Güncelleme formu gönderildiğinde çalışacak alan
if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $brand = trim($_POST['brand']);
    $model = trim($_POST['model']);
    $year = (int)$_POST['year'];
    $fuel_type = trim($_POST['fuel_type']);
    $engine_power = trim($_POST['engine_power']);
    $daily_price = (float)$_POST['daily_price'];
    $image_url = trim($_POST['image_url']);
    $is_available = (int)$_POST['is_available'];

    if (empty($brand) || empty($model) || empty($daily_price)) {
        $error_message = "Lütfen marka, model ve fiyat alanlarını boş bırakmayınız.";
    } else {
        $update = $pdo->prepare("UPDATE vehicles SET brand = ?, model = ?, year = ?, fuel_type = ?, engine_power = ?, daily_price = ?, image_url = ?, is_available = ? WHERE id = ?");
        
        if ($update->execute([$brand, $model, $year, $fuel_type, $engine_power, $daily_price, $image_url, $is_available, $vehicle_id])) {
            $success_message = "Araç bilgileri başarıyla güncellendi.";
            
            // Güncel verileri ekranda görebilmek için aracı tekrar çekiyoruz
            $stmt = $pdo->prepare("SELECT * FROM vehicles WHERE id = ?");
            $stmt->execute([$vehicle_id]);
            $vehicle = $stmt->fetch();
        } else {
            $error_message = "Güncelleme yapılırken sistemsel bir hata oluştu.";
        }
    }
}
?>
<!DOCTYPE html>
<html lang="tr">
<head>
    <meta charset="UTF-8">
    <title>Atmaca Rent a Car | Araç Düzenle</title>
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@4.6.2/dist/css/bootstrap.min.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <link rel="stylesheet" href="style.css">
</head>
<body>

    <!-- ADMİN NAVBAR -->
    <nav class="navbar navbar-expand-lg navbar-dark bg-dark sticky-top">
        <div class="container">
            <a class="navbar-brand fs-3 fw-bold" href="admin-panel.php">ATMACA <span style="color: var(--brand-red);">YÖNETİM PANELİ</span></a>
            <div class="collapse navbar-collapse">
                <ul class="navbar-nav ml-auto align-items-center">
                    <li class="nav-item">
                        <a class="nav-link text-white-50" href="admin-panel.php"><i class="fa-solid fa-arrow-left mr-1"></i> Panele Geri Dön</a>
                    </li>
                </ul>
            </div>
        </div>
    </nav>

    <div class="container my-5">
        <div class="row justify-content-center">
            <div class="col-lg-8">
                <div class="p-4" style="background-color: var(--bg-card); border: 1px solid rgba(255, 215, 0, 0.2); border-radius: 8px;">
                    
                    <div class="d-flex justify-content-between align-items-center mb-3">
                        <h4 class="fw-bold m-0" style="color: var(--brand-gold);"><i class="fa-solid fa-pen-to-square mr-2"></i>ARAÇ BİLGİLERİNİ DÜZENLE</h4>
                        <span class="badge badge-secondary py-2 px-3"><?php echo htmlspecialchars($vehicle['brand'] . ' ' . $vehicle['model']); ?></span>
                    </div>
                    
                    <div style="height: 1px; background-color: rgba(255,215,0,0.15); margin-bottom: 20px;"></div>

                    <!-- Bildirim Mesajları -->
                    <?php if($success_message): ?>
                        <div class="alert alert-success small" style="background-color: rgba(40,167,69,0.15); color: #fff; border: 1px solid #28a745;"><?php echo $success_message; ?></div>
                    <?php endif; ?>
                    <?php if($error_message): ?>
                        <div class="alert alert-danger small" style="background-color: rgba(211,47,47,0.15); color: #fff; border: 1px solid var(--brand-red);"><?php echo $error_message; ?></div>
                    <?php endif; ?>

                    <form action="admin-edit-vehicle.php?id=<?php echo $vehicle['id']; ?>" method="POST">
                        
                        <div class="row">
                            <div class="col-md-6">
                                <div class="form-group">
                                    <label class="text-muted small">Marka</label>
                                    <input type="text" name="brand" class="form-control text-white" style="background-color: var(--bg-dark); border: 1px solid rgba(255,255,255,0.1);" value="<?php echo htmlspecialchars($vehicle['brand']); ?>" required>
                                </div>
                            </div>
                            <div class="col-md-6">
                                <div class="form-group">
                                    <label class="text-muted small">Model</label>
                                    <input type="text" name="model" class="form-control text-white" style="background-color: var(--bg-dark); border: 1px solid rgba(255,255,255,0.1);" value="<?php echo htmlspecialchars($vehicle['model']); ?>" required>
                                </div>
                            </div>
                        </div>

                        <div class="row">
                            <div class="col-md-4">
                                <div class="form-group">
                                    <label class="text-muted small">Model Yılı</label>
                                    <input type="number" name="year" class="form-control text-white" style="background-color: var(--bg-dark); border: 1px solid rgba(255,255,255,0.1);" value="<?php echo $vehicle['year']; ?>" required>
                                </div>
                            </div>
                            <div class="col-md-4">
                                <div class="form-group">
                                    <label class="text-muted small">Motor Gücü</label>
                                    <input type="text" name="engine_power" class="form-control text-white" style="background-color: var(--bg-dark); border: 1px solid rgba(255,255,255,0.1);" value="<?php echo htmlspecialchars($vehicle['engine_power']); ?>">
                                </div>
                            </div>
                            <div class="col-md-4">
                                <div class="form-group">
                                    <label class="text-muted small">Yayın Durumu</label>
                                    <select name="is_available" class="form-control text-white" style="background-color: var(--bg-dark); border: 1px solid rgba(255,255,255,0.1);">
                                        <option value="1" <?php echo $vehicle['is_available'] == 1 ? 'selected' : ''; ?>>Aktif (Kiralanabilir)</option>
                                        <option value="0" <?php echo $vehicle['is_available'] == 0 ? 'selected' : ''; ?>>Pasif (Listelenmesin)</option>
                                    </select>
                                </div>
                            </div>
                        </div>

                        <div class="row">
                            <div class="col-md-6">
                                <div class="form-group">
                                    <label class="text-muted small">Yakit Tipi</label>
                                    <select name="fuel_type" class="form-control text-white" style="background-color: var(--bg-dark); border: 1px solid rgba(255,255,255,0.1);">
                                        <option value="Benzin" <?php echo $vehicle['fuel_type'] == 'Benzin' ? 'selected' : ''; ?>>Benzin</option>
                                        <option value="Dizel" <?php echo $vehicle['fuel_type'] == 'Dizel' ? 'selected' : ''; ?>>Dizel</option>
                                        <option value="Hibrit" <?php echo $vehicle['fuel_type'] == 'Hibrit' ? 'selected' : ''; ?>>Hibrit</option>
                                        <option value="Elektrik" <?php echo $vehicle['fuel_type'] == 'Elektrik' ? 'selected' : ''; ?>>Elektrik</option>
                                    </select>
                                </div>
                            </div>
                            <div class="col-md-6">
                                <div class="form-group">
                                    <label class="text-muted small">Günlük Kiralama Fiyatı (₺)</label>
                                    <input type="number" step="0.01" name="daily_price" class="form-control text-white" style="background-color: var(--bg-dark); border: 1px solid rgba(255,255,255,0.1);" value="<?php echo $vehicle['daily_price']; ?>" required>
                                </div>
                            </div>
                        </div>

                        <div class="form-group mb-4">
                            <label class="text-muted small">Fotoğraf Bağlantısı (URL)</label>
                            <input type="url" name="image_url" class="form-control text-white" style="background-color: var(--bg-dark); border: 1px solid rgba(255,255,255,0.1);" value="<?php echo htmlspecialchars($vehicle['image_url']); ?>">
                            <?php if(!empty($vehicle['image_url'])): ?>
                                <div class="mt-3 text-center">
                                    <small class="text-muted d-block mb-1">Mevcut Görsel Önizlemesi:</small>
                                    <img src="<?php echo $vehicle['image_url']; ?>" class="img-fluid rounded" style="max-height: 150px; border: 1px solid rgba(255,255,255,0.1);">
                                </div>
                            <?php endif; ?>
                        </div>

                        <div class="row">
                            <div class="col-6">
                                <a href="admin-panel.php" class="btn btn-outline-light btn-block">İPTAL ET</a>
                            </div>
                            <div class="col-6">
                                <button type="submit" class="btn btn-custom-premium btn-block text-white">DEĞİŞİKLİKLERİ KAYDET</button>
                            </div>
                        </div>

                    </form>
                </div>
            </div>
        </div>
    </div>

</body>
</html>
