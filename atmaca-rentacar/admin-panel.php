<?php
require_once 'db.php';
session_start();

if (!isset($_SESSION['admin_logged_in'])) {
    header('Location: admin-login.php');
    exit;
}

$success_message = '';
$error_message = '';

// ==========================================
// 1. REZERVASYON DURUMU GÜNCELLEME İŞLEMİ
// ==========================================
if (isset($_GET['update_status']) && isset($_GET['res_id'])) {
    $res_id = (int)$_GET['res_id'];
    $new_status = trim($_GET['update_status']); // 'onaylandi' veya 'reddedildi'

    if (in_array($new_status, ['onaylandi', 'reddedildi'])) {
        $stmt_status = $pdo->prepare("UPDATE reservations SET status = ? WHERE id = ?");
        if ($stmt_status->execute([$new_status, $res_id])) {
            header("Location: admin-panel.php");
            exit;
        } else {
            $error_message = "Durum güncellenirken sistemsel bir hata oluştu.";
        }
    }
}

// ==========================================
// 2. ARAÇ EKLEME VE DOSYA YÜKLEME İŞLEMİ
// ==========================================
if ($_SERVER['REQUEST_METHOD'] == 'POST' && isset($_POST['action']) && $_POST['action'] == 'add_vehicle') {
    $brand = trim($_POST['brand']);
    $model = trim($_POST['model']);
    $year = (int)$_POST['year'];
    $fuel_type = trim($_POST['fuel_type']);
    $engine_power = trim($_POST['engine_power']);
    $daily_price = (float)$_POST['daily_price'];
    
    $image_url = ''; 

    if (isset($_FILES['vehicle_image']) && $_FILES['vehicle_image']['error'] == 0) {
        $allowed_extensions = ['jpg', 'jpeg', 'png', 'webp'];
        $file_name = $_FILES['vehicle_image']['name'];
        $file_ext = strtolower(pathinfo($file_name, PATHINFO_EXTENSION));

        if (in_array($file_ext, $allowed_extensions)) {
            $new_file_name = uniqid('car_', true) . '.' . $file_ext;
            $upload_path = 'uploads/' . $new_file_name;

            if (move_uploaded_file($_FILES['vehicle_image']['tmp_name'], $upload_path)) {
                $image_url = $upload_path; 
            } else {
                $error_message = "Fotoğraf klasöre yüklenirken bir hata oluştu.";
            }
        } else {
            $error_message = "Sadece JPG, JPEG, PNG ve WEBP formatlarında fotoğraf yükleyebilirsiniz.";
        }
    }

    if (empty($error_message)) {
        if (empty($brand) || empty($model) || empty($daily_price)) {
            $error_message = "Lütfen marka, model ve fiyat alanlarını boş bırakmayınız.";
        } else {
            $stmt = $pdo->prepare("INSERT INTO vehicles (brand, model, year, fuel_type, engine_power, daily_price, image_url, is_available) VALUES (?, ?, ?, ?, ?, ?, ?, 1)");
            if ($stmt->execute([$brand, $model, $year, $fuel_type, $engine_power, $daily_price, $image_url])) {
                $success_message = "Yeni lüks araç ve fotoğrafı başarıyla filoya eklendi.";
            } else {
                $error_message = "Araç veritabanına eklenirken sistemsel bir hata oluştu.";
            }
        }
    }
}

// ==========================================
// 3. ARAÇ SİLME İŞLEMİ
// ==========================================
if (isset($_GET['delete_vehicle'])) {
    $delete_id = (int)$_GET['delete_vehicle'];
    
    $stmt_img = $pdo->prepare("SELECT image_url FROM vehicles WHERE id = ?");
    $stmt_img->execute([$delete_id]);
    $v_data = $stmt_img->fetch();
    
    $stmt = $pdo->prepare("DELETE FROM vehicles WHERE id = ?");
    if ($stmt->execute([$delete_id])) {
        if (!empty($v_data['image_url']) && file_exists($v_data['image_url'])) {
            unlink($v_data['image_url']);
        }
        $success_message = "Seçilen araç filodan başarıyla silindi.";
    } else {
        $error_message = "Araç silinirken bir hata oluştu.";
    }
}

// ==========================================
// LİSTELEME SORGULARI
// ==========================================
$vehicles_query = $pdo->query("SELECT * FROM vehicles ORDER BY id DESC");
$vehicles = $vehicles_query->fetchAll();

$reservations_query = $pdo->query("
    SELECT r.*, v.brand, v.model, c.full_name, c.phone 
    FROM reservations r
    JOIN vehicles v ON r.vehicle_id = v.id
    JOIN customers c ON r.customer_id = c.id
    ORDER BY r.id DESC
");
$reservations = $reservations_query->fetchAll();
?>
<!DOCTYPE html>
<html lang="tr">
<head>
    <meta charset="UTF-8">
    <title>Atmaca Rent a Car | Yönetim Paneli</title>
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@4.6.2/dist/css/bootstrap.min.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <link rel="stylesheet" href="style.css">
</head>
<body>

    <nav class="navbar navbar-expand-lg navbar-dark bg-dark sticky-top">
        <div class="container-fluid mx-4">
            <a class="navbar-brand fs-3 fw-bold" href="#">ATMACA <span style="color: var(--brand-red);">YÖNETİM PANELİ</span></a>
            <div class="collapse navbar-collapse" id="navbarNav">
                <ul class="navbar-nav ml-auto align-items-center">
                    <li class="nav-item"><a class="nav-link text-white-50" href="index.php" target="_blank"><i class="fa-solid fa-globe mr-1"></i> Siteyi Görüntüle</a></li>
                    <li class="nav-item ml-3">
                        <span class="text-white-50 mr-3">Oturum: <b style="color: var(--brand-gold);"><?php echo htmlspecialchars($_SESSION['admin_username']); ?></b></span>
                        <a href="admin-logout.php" class="btn btn-sm btn-outline-danger px-3 py-1">Güvenli Çıkış</a>
                    </li>
                </ul>
            </div>
        </div>
    </nav>

    <div class="container-fluid my-5 px-5">
        
        <?php if($success_message): ?>
            <div class="alert alert-success" style="background-color: rgba(40,167,69,0.15); color: #fff; border: 1px solid #28a745;"><?php echo $success_message; ?></div>
        <?php endif; ?>
        <?php if($error_message): ?>
            <div class="alert alert-danger" style="background-color: rgba(211,47,47,0.15); color: #fff; border: 1px solid var(--brand-red);"><?php echo $error_message; ?></div>
        <?php endif; ?>

        <div class="row">
            <!-- SOL KOLON: ARAÇ EKLEME -->
            <div class="col-xl-4 mb-4">
                <div class="p-4" style="background-color: var(--bg-card); border: 1px solid rgba(255,255,255,0.05); border-radius: 8px;">
                    <h4 class="fw-bold mb-3" style="color: var(--brand-gold);"><i class="fa-solid fa-plus mr-2"></i>YENİ ARAÇ EKLE</h4>
                    <div style="height: 1px; background-color: rgba(255,215,0,0.15); margin-bottom: 20px;"></div>
                    
                    <form action="admin-panel.php" method="POST" enctype="multipart/form-data">
                        <input type="hidden" name="action" value="add_vehicle">
                        
                        <div class="form-group">
                            <label class="text-muted small">Marka</label>
                            <input type="text" name="brand" class="form-control text-white" style="background-color: var(--bg-dark); border: 1px solid rgba(255,255,255,0.1);" placeholder="Örn: Mercedes-Benz" required>
                        </div>
                        <div class="form-group">
                            <label class="text-muted small">Model</label>
                            <input type="text" name="model" class="form-control text-white" style="background-color: var(--bg-dark); border: 1px solid rgba(255,255,255,0.1);" placeholder="Örn: S580 Maybach" required>
                        </div>
                        <div class="row">
                            <div class="col-6">
                                <div class="form-group">
                                    <label class="text-muted small">Model Yılı</label>
                                    <input type="number" name="year" class="form-control text-white" style="background-color: var(--bg-dark); border: 1px solid rgba(255,255,255,0.1);" value="2026" required>
                                </div>
                            </div>
                            <div class="col-6">
                                <div class="form-group">
                                    <label class="text-muted small">Motor Gücü</label>
                                    <input type="text" name="engine_power" class="form-control text-white" style="background-color: var(--bg-dark); border: 1px solid rgba(255,255,255,0.1);" placeholder="Örn: 503 HP">
                                </div>
                            </div>
                        </div>
                        <div class="form-group">
                            <label class="text-muted small">Yakit Tipi</label>
                            <select name="fuel_type" class="form-control text-white" style="background-color: var(--bg-dark); border: 1px solid rgba(255,255,255,0.1);">
                                <option value="Benzin">Benzin</option>
                                <option value="Dizel">Dizel</option>
                                <option value="Hibrit">Hibrit</option>
                                <option value="Elektrik">Elektrik</option>
                            </select>
                        </div>
                        <div class="form-group">
                            <label class="text-muted small">Günlük Kiralama Fiyatı (₺)</label>
                            <input type="number" step="0.01" name="daily_price" class="form-control text-white" style="background-color: var(--bg-dark); border: 1px solid rgba(255,255,255,0.1);" placeholder="Örn: 35000" required>
                        </div>
                        <div class="form-group mb-4">
                            <label class="text-muted small">Araç Fotoğrafı Seçin</label>
                            <input type="file" name="vehicle_image" class="form-control-file text-white" accept="image/*" required>
                        </div>
                        <button type="submit" class="btn btn-custom-premium btn-block text-white">ARACI FİLOYA EKLE</button>
                    </form>
                </div>
            </div>

            <!-- SAĞ KOLON: ARAÇ LİSTESİ -->
            <div class="col-xl-8 mb-4">
                <div class="p-4 h-100" style="background-color: var(--bg-card); border: 1px solid rgba(255,255,255,0.05); border-radius: 8px;">
                    <h4 class="fw-bold mb-3"><i class="fa-solid fa-car mr-2"></i>MEVCUT FİLO LİSTESİ</h4>
                    <div style="height: 1px; background-color: rgba(220,53,69,0.15); margin-bottom: 20px;"></div>
                    
                    <div class="table-responsive">
                        <table class="table table-dark table-striped table-hover mb-0" style="background-color: var(--bg-dark);">
                            <thead>
                                <tr style="color: var(--brand-gold);">
                                    <th>Görsel</th>
                                    <th>Marka / Model</th>
                                    <th>Yıl</th>
                                    <th>Motor / Yakıt</th>
                                    <th>Günlük Fiyat</th>
                                    <th class="text-center">İşlemler</th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php if(count($vehicles) > 0): ?>
                                    <?php foreach($vehicles as $row): ?>
                                        <tr>
                                            <td style="vertical-align: middle; width: 90px;">
                                                <img src="<?php echo !empty($row['image_url']) ? $row['image_url'] : 'https://via.placeholder.com/600x400/16161a/ffffff?text=Atmaca+Premium'; ?>" class="img-fluid rounded" style="max-height: 50px; width: 80px; object-fit: cover;">
                                            </td>
                                            <td style="vertical-align: middle;"><b><?php echo htmlspecialchars($row['brand']); ?></b><br><small class="text-muted"><?php echo htmlspecialchars($row['model']); ?></small></td>
                                            <td style="vertical-align: middle;"><?php echo $row['year']; ?></td>
                                            <td style="vertical-align: middle;"><?php echo htmlspecialchars($row['engine_power'] . ' / ' . $row['fuel_type']); ?></td>
                                            <td style="vertical-align: middle; color: var(--brand-gold); font-weight: bold;"><?php echo number_format($row['daily_price'], 0, ',', '.'); ?> ₺</td>
                                            <td style="vertical-align: middle;" class="text-center">
                                                <a href="admin-edit-vehicle.php?id=<?php echo $row['id']; ?>" class="btn btn-sm btn-outline-warning mr-1"><i class="fa-solid fa-pen-to-square"></i></a>
                                                <a href="admin-panel.php?delete_vehicle=<?php echo $row['id']; ?>" class="btn btn-sm btn-outline-danger" onclick="return confirm('Silmek istediğinize emin misiniz?')"><i class="fa-solid fa-trash"></i></a>
                                            </td>
                                        </tr>
                                    <?php endforeach; ?>
                                <?php else: ?>
                                    <tr>
                                        <td colspan="6" class="text-center text-muted">Filoda kayıtlı araç bulunmamaktadır.</td>
                                    </tr>
                                <?php endif; ?>
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
        </div>

        <!-- EN ALT: REZERVASYON TABLOSU -->
        <div class="row mt-4">
            <div class="col-12">
                <div class="p-4" style="background-color: var(--bg-card); border: 1px solid rgba(255,255,255,0.05); border-radius: 8px;">
                    <h4 class="fw-bold mb-3" style="color: var(--brand-red);"><i class="fa-solid fa-receipt mr-2"></i>GELEN KİRALAMA REZERVASYON TALEPLERİ</h4>
                    <div style="height: 1px; background-color: rgba(255,255,255,0.1); margin-bottom: 20px;"></div>
                    
                    <div class="table-responsive">
                        <table class="table table-dark table-hover mb-0" style="background-color: var(--bg-dark);">
                            <thead>
                                <tr class="text-muted">
                                    <th>Müşteri Bilgileri</th>
                                    <th>Kiralanan Araç</th>
                                    <th>Alış Tarihi</th>
                                    <th>İade Tarihi</th>
                                    <th>Toplam Tutar</th>
                                    <th>Durum</th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php if(count($reservations) > 0): ?>
                                    <?php foreach($reservations as $res): ?>
                                        <?php 
                                            // Güçlü büyük/küçük harf kontrolü
                                            $current_status = mb_strtolower(trim($res['status']), 'UTF-8'); 
                                        ?>
                                        <tr>
                                            <td><b><?php echo htmlspecialchars($res['full_name']); ?></b><br><small><?php echo htmlspecialchars($res['phone']); ?></small></td>
                                            <td><?php echo htmlspecialchars($res['brand'] . ' ' . $res['model']); ?></td>
                                            <td><?php echo date('d.m.Y', strtotime($res['start_date'])); ?></td>
                                            <td><?php echo date('d.m.Y', strtotime($res['end_date'])); ?></td>
                                            <td style="color: var(--brand-gold); font-weight: bold;"><?php echo number_format($res['total_price'], 0, ',', '.'); ?> ₺</td>
                                            <td style="vertical-align: middle;">
    
    <!-- Tamamen Güvenli Durum Badge Kontrolleri -->
    <?php if ($current_status == 'beklemede'): ?>
        <span class="badge badge-warning text-uppercase px-2 py-1 mb-2 d-inline-block">Beklemede</span>
        <div class="d-flex">
            <a href="admin-panel.php?update_status=onaylandi&res_id=<?php echo $res['id']; ?>" class="btn btn-sm btn-success mr-1" onclick="return confirm('Bu kiralama talebini onaylamak istiyor musunuz?')">
                <i class="fa-solid fa-check"></i>
            </a>
            <a href="admin-panel.php?update_status=reddedildi&res_id=<?php echo $res['id']; ?>" class="btn btn-sm btn-danger" onclick="return confirm('Bu kiralama talebini reddetmek istiyor musunuz?')">
                <i class="fa-solid fa-xmark"></i>
            </a>
        </div>
    <?php elseif ($current_status == 'onaylandi' || $current_status == 'onaylandı'): ?>
        <span class="badge badge-success text-uppercase px-2 py-1">Onaylandı</span>
    <?php elseif ($current_status == 'reddedildi' || $current_status == 'reddedildi' || strpos($current_status, 'red') !== false): ?>
        <!-- Hem ingilizce karakter, hem türkçe karakter, hem de 'red' kelimesi geçiyorsa bu badge basılacak -->
        <span class="badge badge-danger text-uppercase px-2 py-1">Reddedildi</span>
    <?php else: ?>
        <!-- Ne olur ne olmaz koruması: Eğer başka bir şey yazıyorsa gri renkle doğrudan bas -->
        <span class="badge badge-secondary text-uppercase px-2 py-1"><?php echo htmlspecialchars($res['status']); ?></span>
    <?php endif; ?>
    
</td>
                                        </tr>
                                    <?php endforeach; ?>
                                <?php else: ?>
                                    <tr>
                                        <td colspan="6" class="text-center text-muted">Henüz yapılmış bir kiralama talebi bulunmuyor.</td>
                                    </tr>
                                <?php endif; ?>
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
        </div>

    </div>

</body>
</html>