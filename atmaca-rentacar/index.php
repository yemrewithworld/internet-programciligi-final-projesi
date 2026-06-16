<?php
session_start();
// Veritabanı bağlantısını çağırıyoruz
require_once 'db.php';

// Müsait olan lüks araçları veritabanından çekiyoruz
$query = $pdo->query("SELECT * FROM vehicles WHERE is_available = 1 ORDER BY id DESC");
$vehicles = $query->fetchAll();
?>

<!DOCTYPE html>
<html lang="tr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Atmaca Rent a Car | Premium Araç Kiralama</title>
    <!-- Bootstrap 4 CSS -->
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@4.6.2/dist/css/bootstrap.min.css">
    <!-- FontAwesome -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <!-- Özel stil dosyası -->
    <link rel="stylesheet" href="style.css">
</head>
<body>

    <!-- NAVBAR -->
    <nav class="navbar navbar-expand-lg navbar-dark bg-dark sticky-top" style="background-color: var(--bg-card) !important; border-bottom: 1px solid rgba(255, 215, 0, 0.15);">
        <div class="container">
            <a class="navbar-brand fs-3 fw-bold" href="#">ATMACA <span style="color: var(--brand-red);">RENT A CAR</span></a>
            <button class="navbar-toggler" type="button" data-toggle="collapse" data-target="#navbarNav" aria-controls="navbarNav" aria-expanded="false" aria-label="Toggle navigation">
                <span class="navbar-toggler-icon"></span>
            </button>
            <div class="collapse navbar-collapse" id="navbarNav">
                <!-- NAVBAR LİNKLERİ -->
<ul class="navbar-nav ml-auto">
    <li class="nav-item"><a class="nav-link" href="index.php">Ana Sayfa</a></li>
    <li class="nav-item"><a class="nav-link" href="#vehicles">Filomuz</a></li>
    <li class="nav-item"><a class="nav-link" href="#corporate">Kurumsal</a></li>
    <li class="nav-item"><a class="nav-link" href="#contact">İletişim</a></li>
</ul>
                <div class="ml-auto d-flex align-items-center">
                    <?php if (isset($_SESSION['customer_id'])): ?>
                        <span class="text-white mr-3" style="font-size: 0.95rem;">Hoş geldin, <b style="color: var(--brand-gold);"><?php echo htmlspecialchars($_SESSION['customer_name']); ?></b></span>
                        <a href="logout.php" class="btn btn-sm btn-outline-danger px-3 py-1">Çıkış Yap</a>
                    <?php else: ?>
                        <a href="login.php" class="btn btn-sm btn-custom-premium px-3 py-1 text-white" style="font-size: 0.9rem;">MÜŞTERİ GİRİŞİ</a>
                    <?php endif; ?>
                </div>
            </div>
        </div>
    </nav>

    <header class="hero-section">
        <video autoplay loop muted playsinline class="hero-video">
            <source src="assets/araba-video.mp4" type="video/mp4">
            Tarayıcınız video oynatmayı desteklemiyor.
        </video>

        <div class="hero-overlay"></div>

        <div class="hero-content text-center">
            <div class="container">
                <h1 class="hero-title fw-bold text-uppercase">YOLCULUĞUN <span style="color: var(--brand-red);">EN LÜKS</span> HALİ</h1>
                <p class="lead text-muted mx-auto" style="max-width: 600px; font-size: 1rem;">S580 Maybach'tan Audi S8L'e, gücü ve zarafeti hissedenler için sınırları kaldırdık.</p>
                <div class="gold-divider mx-auto my-3"></div>
                <a href="#vehicles" class="btn btn-custom-premium btn-lg text-white mt-3 text-uppercase">FİLOYU KEŞFET</a>
            </div>
        </div>
    </header>

    <section id="vehicles" class="container my-5 py-5">
        <div class="text-center mb-5">
            <h2 class="fw-bold uppercase" style="letter-spacing: 2px; font-size: 2.2rem;">PREMIUM <span style="color: var(--brand-red);">FİLOMUZ</span></h2>
            <p class="text-muted" style="font-size: 0.95rem;">Sizin için seçilmiş 10 özel canavar.</p>
        </div>

        <div class="row">
            <?php if (count($vehicles) > 0): ?>
                <?php foreach ($vehicles as $vehicle): ?>
                    <div class="col-lg-4 col-md-6 mb-4">
                        <div class="car-card h-100">
                            <img src="<?php echo !empty($vehicle['image_url']) ? $vehicle['image_url'] : 'https://via.placeholder.com/600x400/16161a/ffffff?text=Atmaca+Premium'; ?>" class="img-fluid" alt="<?php echo htmlspecialchars($vehicle['model']); ?>">
                            <div class="p-4">
                                <div class="d-flex justify-content-between align-items-center mb-1">
                                    <h4 class="mb-0 fw-bold" style="font-size: 1.25rem;"><?php echo htmlspecialchars($vehicle['brand']); ?></h4>
                                    <span class="car-badge"><?php echo htmlspecialchars($vehicle['engine_power']); ?></span>
                                </div>
                                <p class="text-muted mb-3" style="font-size: 0.9rem;"><?php echo htmlspecialchars($vehicle['model']); ?> (<?php echo $vehicle['year']; ?>)</p>
                                <div style="height: 1px; background-color: rgba(255,215,0,0.2); margin-bottom: 15px;"></div>
                                <div class="d-flex justify-content-between align-items-center">
                                    <div>
                                        <small class="text-muted d-block" style="font-size: 0.75rem;">Günlük Fiyat</small>
                                        <span class="car-price"><?php echo number_format($vehicle['daily_price'], 0, ',', '.'); ?> ₺</span>
                                    </div>
                                    <a href="arac-detay.php?id=<?php echo $vehicle['id']; ?>" class="btn btn-custom-premium btn-sm text-white" style="padding: 6px 18px; font-size: 0.8rem;">Kirala</a>
                                </div>
                            </div>
                        </div>
                    </div>
                <?php endforeach; ?>
            <?php else: ?>
                <div class="col-12 text-center">
                    <p class="text-muted">Şu an filomuzda müsait araç bulunmuyor.</p>
                </div>
            <?php endif; ?>
        </div>
    </section>

    <!-- KAPSAMLI KURUMSAL FOOTER ALANI -->
    <footer style="background-color: #0c0c0e; border-top: 1px solid rgba(255, 215, 0, 0.15); color: #b0b0b5; padding: 60px 0 20px 0; font-family: sans-serif;">
        <div class="container">
            <div class="row">
                
                <!-- 1. SÜTUN: KURUMSAL VE TARİHÇE -->
                <div class="col-lg-4 mb-4" id="corporate">
                    <h5 class="fw-bold mb-3" style="color: #fff; border-left: 3px solid var(--brand-red); padding-left: 10px;">ATMACA <span style="color: var(--brand-red);">RENT A CAR</span></h5>
                    <p style="font-size: 0.9rem; line-height: 1.6; text-align: justify;">
                        2018 yılında premium araç kiralama sektörüne yön vermek amacıyla kurulan Atmaca Rent a Car, kurulduğu günden bu yana lüks, konfor ve yüksek prestiji bir arada sunmaktadır. Filomuzdaki son model Maybach, Porsche ve AMG serisi araçlarımızla, iş dünyasından özel davetlere kadar hayatın en lüks anlarında kusursuz bir yolculuk deneyimi sağlamak için tutkuyla çalışıyoruz.
                    </p>
                </div>

                <!-- 2. SÜTUN: KİRALAMA POLİTİKALARI -->
                <div class="col-lg-4 mb-4 px-lg-5">
                    <h5 class="fw-bold mb-3" style="color: #fff; border-left: 3px solid var(--brand-gold); padding-left: 10px;">KİRALAMA POLİTİKALARI</h5>
                    <ul class="list-unstyled" style="font-size: 0.88rem; line-height: 2;">
                        <li><i class="fa-solid fa-circle-check text-success mr-2"></i> <b>Yaş Sınırı:</b> Premium araçlar için en az 25 yaş.</li>
                        <li><i class="fa-solid fa-circle-check text-success mr-2"></i> <b>Ehliyet:</b> En az 3 yıllık geçerli sürücü belgesi.</li>
                        <li><i class="fa-solid fa-circle-check text-success mr-2"></i> <b>Depozito:</b> Kiralama esnasında kredi kartı provizyonu.</li>
                        <li><i class="fa-solid fa-circle-check text-success mr-2"></i> <b>Sigorta:</b> Tüm araçlarımız tam kasko güvencesindedir.</li>
                        <li><i class="fa-solid fa-circle-check text-success mr-2"></i> <b>Kilometre:</b> Günlük 300 km sınır, esnek paketler.</li>
                    </ul>
                </div>

                <!-- 3. SÜTUN: İLETİŞİM BİLGİLERİ -->
                <div class="col-lg-4 mb-4" id="contact">
                    <h5 class="fw-bold mb-3" style="color: #fff; border-left: 3px solid var(--brand-red); padding-left: 10px;">İLETİŞİM MERKEZİ</h5>
                    <ul class="list-unstyled" style="font-size: 0.9rem; line-height: 1.8;">
                        <li class="mb-2">
                            <i class="fa-solid fa-location-dot mr-2" style="color: var(--brand-gold);"></i> 
                            <b>Adres:</b> Menekşe Mahallesi, Premium Plaza No:44, Dİvriği / Sivas
                        </li>
                        <li class="mb-2">
                            <i class="fa-solid fa-phone mr-2" style="color: var(--brand-gold);"></i> 
                            <b>Telefon:</b> +90 (212) 555 44 33
                        </li>
                        <li class="mb-2">
                            <i class="fa-solid fa-envelope mr-2" style="color: var(--brand-gold);"></i> 
                            <b>E-Posta:</b> info@atmaca.com
                        </li>
                     
                    </ul>
                </div>

            </div>

            <!-- EN ALT TELİF HAKKI ÇİZGİSİ -->
            <div style="height: 1px; background-color: rgba(255,255,255,0.05); margin: 30px 0 20px 0;"></div>
            <div class="row" style="font-size: 0.8rem;">
                <div class="col-md-6 text-center text-md-left">
                    &copy; 2026 Atmaca Rent a Car. Tüm Hakları Saklıdır.
                </div>
                <div class="col-md-6 text-center text-md-right text-muted mt-2 mt-md-0">
                    Yolculuğun En Lüks Hali
                </div>
            </div>
        </div>
    </footer>

    <script src="https://cdn.jsdelivr.net/npm/jquery@3.5.1/dist/jquery.slim.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/popper.js@1.16.1/dist/umd/popper.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@4.6.2/dist/js/bootstrap.min.js"></script>
</body>
</html>