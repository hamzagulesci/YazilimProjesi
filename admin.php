<?php
session_start();
require_once 'db.php';

// --- GİRİŞ KONTROLÜ ---
if (!isset($_SESSION['admin_giris'])) {
    if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['giris'])) {
        $adi   = $conn->real_escape_string(trim($_POST['kullanici_adi']));
        $sifre = md5($_POST['sifre']);
        $q = $conn->query("SELECT id FROM kullanicilar WHERE kullanici_adi='$adi' AND sifre='$sifre' AND rol='admin'");
        if ($q->num_rows > 0) {
            $_SESSION['admin_giris'] = true;
            header('Location: admin.php');
            exit;
        }
        $hata = 'Kullanıcı adı veya şifre hatalı!';
    }
    // GİRİŞ FORMU GÖSTERİ
    ?>
    <!DOCTYPE html>
    <html lang="tr">
    <head>
        <meta charset="UTF-8">
        <title>Admin Giriş</title>
        <link rel="stylesheet" href="style.css">
    </head>
    <body>
    <div class="login-box">
        <h2>🔐 Admin Giriş</h2>
        <?php if (isset($hata)): ?>
            <div class="alert alert-danger"><?= $hata ?></div>
        <?php endif; ?>
        <form method="post">
            <div class="form-group">
                <label>Kullanıcı Adı</label>
                <input type="text" name="kullanici_adi" placeholder="admin" required>
            </div>
            <div class="form-group">
                <label>Şifre</label>
                <input type="password" name="sifre" placeholder="••••••••" required>
            </div>
            <button type="submit" name="giris" class="btn">Giriş Yap</button>
        </form>
        <p style="text-align:center;margin-top:14px"><a href="index.php" style="color:#e94560">← Ana Sayfaya Dön</a></p>
    </div>
    </body>
    </html>
    <?php
    exit;
}

// --- ÇIKIŞ ---
if (isset($_GET['cikis'])) {
    session_destroy();
    header('Location: admin.php');
    exit;
}

// --- KİTAP SİL ---
if (isset($_GET['sil'])) {
    $sid = (int)$_GET['sil'];
    $conn->query("DELETE FROM kitaplar WHERE id=$sid");
    header('Location: admin.php?silindi=1');
    exit;
}

// --- KİTAP EKLE ---
$mesaj = '';
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['ekle'])) {
    $baslik   = $conn->real_escape_string(trim($_POST['baslik']));
    $yazar    = $conn->real_escape_string(trim($_POST['yazar']));
    $fiyat    = (float)$_POST['fiyat'];
    $stok     = (int)$_POST['stok'];
    $kategori = $conn->real_escape_string(trim($_POST['kategori']));
    $aciklama = $conn->real_escape_string(trim($_POST['aciklama']));
    $resim    = $conn->real_escape_string(trim($_POST['resim']));

    if ($baslik && $yazar && $fiyat > 0) {
        $conn->query("INSERT INTO kitaplar (baslik,yazar,fiyat,stok,kategori,aciklama,resim)
                      VALUES ('$baslik','$yazar',$fiyat,$stok,'$kategori','$aciklama','$resim')");
        $mesaj = '<div class="alert alert-success">Kitap başarıyla eklendi!</div>';
    } else {
        $mesaj = '<div class="alert alert-danger">Lütfen zorunlu alanları doldurun.</div>';
    }
}

$kitaplar  = $conn->query("SELECT * FROM kitaplar ORDER BY id DESC");
$siparisler = $conn->query("
    SELECT s.id, k.baslik, u.kullanici_adi, s.adet, s.toplam_fiyat, s.tarih
    FROM siparisler s
    JOIN kitaplar k    ON s.kitap_id    = k.id
    JOIN kullanicilar u ON s.kullanici_id = u.id
    ORDER BY s.tarih DESC
");
?>
<!DOCTYPE html>
<html lang="tr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Admin Paneli — KitapSepeti</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>

<header class="navbar">
    <a class="logo" href="index.php">📚 KitapSepeti</a>
    <nav>
        <a href="index.php">Ana Sayfa</a>
        <a href="admin.php?cikis=1" style="color:#e94560">Çıkış</a>
    </nav>
</header>

<div class="admin-wrap">

    <?php if (isset($_GET['silindi'])): ?>
        <div class="alert alert-success">Kitap silindi.</div>
    <?php endif; ?>
    <?= $mesaj ?>

    <!-- KİTAP EKLEME FORMU -->
    <h2>Yeni Kitap Ekle</h2>
    <div class="form-box">
        <form method="post">
            <div style="display:grid;grid-template-columns:1fr 1fr;gap:16px">
                <div class="form-group">
                    <label>Başlık *</label>
                    <input type="text" name="baslik" required placeholder="Kitap adı">
                </div>
                <div class="form-group">
                    <label>Yazar *</label>
                    <input type="text" name="yazar" required placeholder="Yazar adı">
                </div>
                <div class="form-group">
                    <label>Fiyat (₺) *</label>
                    <input type="number" name="fiyat" step="0.01" min="0" required placeholder="0.00">
                </div>
                <div class="form-group">
                    <label>Stok</label>
                    <input type="number" name="stok" value="0" min="0">
                </div>
                <div class="form-group">
                    <label>Kategori</label>
                    <input type="text" name="kategori" placeholder="Roman, Çocuk, Tarihi...">
                </div>
                <div class="form-group">
                    <label>Resim dosya adı</label>
                    <input type="text" name="resim" placeholder="kitap.jpg">
                </div>
            </div>
            <div class="form-group">
                <label>Açıklama</label>
                <textarea name="aciklama" rows="3" placeholder="Kısa açıklama..."></textarea>
            </div>
            <button type="submit" name="ekle" class="btn btn-green">+ Kitap Ekle</button>
        </form>
    </div>

    <!-- KİTAP LİSTESİ -->
    <h2>Mevcut Kitaplar</h2>
    <table>
        <thead>
            <tr>
                <th>#</th><th>Başlık</th><th>Yazar</th><th>Fiyat</th><th>Stok</th><th>Kategori</th><th>İşlem</th>
            </tr>
        </thead>
        <tbody>
            <?php if ($kitaplar->num_rows === 0): ?>
                <tr><td colspan="7" style="text-align:center;color:#777">Henüz kitap yok.</td></tr>
            <?php endif; ?>
            <?php while ($k = $kitaplar->fetch_assoc()): ?>
                <tr>
                    <td><?= $k['id'] ?></td>
                    <td><?= htmlspecialchars($k['baslik']) ?></td>
                    <td><?= htmlspecialchars($k['yazar']) ?></td>
                    <td><?= number_format($k['fiyat'], 2) ?> ₺</td>
                    <td><?= $k['stok'] ?></td>
                    <td><?= htmlspecialchars($k['kategori']) ?></td>
                    <td>
                        <a href="admin.php?sil=<?= $k['id'] ?>"
                           class="btn btn-red"
                           style="width:auto;padding:5px 12px;display:inline-block"
                           onclick="return confirm('Bu kitabı silmek istiyor musunuz?')">Sil</a>
                    </td>
                </tr>
            <?php endwhile; ?>
        </tbody>
    </table>

    <!-- SİPARİŞ LİSTESİ -->
    <h2 style="margin-top:40px">Siparişler</h2>
    <table>
        <thead>
            <tr>
                <th>#</th><th>Kitap</th><th>Müşteri</th><th>Adet</th><th>Toplam</th><th>Tarih</th>
            </tr>
        </thead>
        <tbody>
            <?php if ($siparisler->num_rows === 0): ?>
                <tr><td colspan="6" style="text-align:center;color:#777">Henüz sipariş yok.</td></tr>
            <?php endif; ?>
            <?php while ($s = $siparisler->fetch_assoc()): ?>
                <tr>
                    <td><?= $s['id'] ?></td>
                    <td><?= htmlspecialchars($s['baslik']) ?></td>
                    <td><?= htmlspecialchars($s['kullanici_adi']) ?></td>
                    <td><?= $s['adet'] ?></td>
                    <td><?= number_format($s['toplam_fiyat'], 2) ?> ₺</td>
                    <td><?= $s['tarih'] ?></td>
                </tr>
            <?php endwhile; ?>
        </tbody>
    </table>

</div>

<footer>
    <p>&copy; <?= date('Y') ?> KitapSepeti Admin Paneli</p>
</footer>

</body>
</html>
