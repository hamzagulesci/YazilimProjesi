<?php
require_once 'db.php';
session_start();

// Sepete ekle
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['kitap_id'])) {
    $kid = (int)$_POST['kitap_id'];
    if (!isset($_SESSION['sepet'])) $_SESSION['sepet'] = [];
    $_SESSION['sepet'][$kid] = ($_SESSION['sepet'][$kid] ?? 0) + 1;
    header('Location: index.php?eklendi=1');
    exit;
}

// Kategori filtresi
$kategori = isset($_GET['kategori']) ? $conn->real_escape_string($_GET['kategori']) : '';
$where = $kategori ? "WHERE kategori = '$kategori'" : '';

$kitaplar = $conn->query("SELECT * FROM kitaplar $where ORDER BY id DESC");

$kategoriler = $conn->query("SELECT DISTINCT kategori FROM kitaplar WHERE kategori IS NOT NULL ORDER BY kategori");

$sepetAdet = isset($_SESSION['sepet']) ? array_sum($_SESSION['sepet']) : 0;
?>
<!DOCTYPE html>
<html lang="tr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>KitapSepeti — Ana Sayfa</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>

<!-- NAVBAR -->
<header class="navbar">
    <a class="logo" href="index.php">📚 KitapSepeti</a>
    <nav>
        <a href="index.php">Ana Sayfa</a>
        <a href="admin.php">Yönetim</a>
        <a href="sepet.php">
            🛒 Sepet
            <?php if ($sepetAdet > 0): ?>
                <span class="sepet-badge"><?= $sepetAdet ?></span>
            <?php endif; ?>
        </a>
    </nav>
</header>

<!-- HERO -->
<section class="hero">
    <h1>Kitap Dünyanıza Hoş Geldiniz</h1>
    <p>Binlerce kitap, uygun fiyatlar — hepsi bir tıkla!</p>
</section>

<div class="container">

    <?php if (isset($_GET['eklendi'])): ?>
        <div class="alert alert-success" style="margin-top:20px">Kitap sepete eklendi!</div>
    <?php endif; ?>

    <!-- KATEGORİ FİLTRE -->
    <div style="text-align:center;margin-top:30px">
        <a href="index.php" style="margin:4px;padding:6px 16px;background:<?= $kategori==='' ? '#e94560' : '#ccc' ?>;color:white;border-radius:20px;text-decoration:none;font-size:13px">Tümü</a>
        <?php while ($kat = $kategoriler->fetch_assoc()): ?>
            <a href="index.php?kategori=<?= urlencode($kat['kategori']) ?>"
               style="margin:4px;padding:6px 16px;background:<?= $kategori===$kat['kategori'] ? '#e94560' : '#ccc' ?>;color:white;border-radius:20px;text-decoration:none;font-size:13px">
                <?= htmlspecialchars($kat['kategori']) ?>
            </a>
        <?php endwhile; ?>
    </div>

    <h2 class="section-title">
        <?= $kategori ? htmlspecialchars($kategori) . ' Kitapları' : 'Tüm Kitaplar' ?>
    </h2>

    <div class="kitap-grid">
        <?php if ($kitaplar->num_rows === 0): ?>
            <p style="grid-column:1/-1;text-align:center;color:#777">Bu kategoride kitap bulunamadı.</p>
        <?php endif; ?>

        <?php while ($kitap = $kitaplar->fetch_assoc()): ?>
            <div class="kitap-kart">
                <img src="resimler/<?= htmlspecialchars($kitap['resim']) ?>"
                     alt="<?= htmlspecialchars($kitap['baslik']) ?>"
                     onerror="this.src='https://via.placeholder.com/220x200?text=Kitap'">
                <div class="kart-icerik">
                    <?php if ($kitap['kategori']): ?>
                        <span class="kategori-badge"><?= htmlspecialchars($kitap['kategori']) ?></span>
                    <?php endif; ?>
                    <div class="baslik"><?= htmlspecialchars($kitap['baslik']) ?></div>
                    <div class="yazar"><?= htmlspecialchars($kitap['yazar']) ?></div>
                    <div class="fiyat"><?= number_format($kitap['fiyat'], 2) ?> ₺</div>
                    <?php if ($kitap['stok'] > 0): ?>
                        <form method="post" action="index.php">
                            <input type="hidden" name="kitap_id" value="<?= $kitap['id'] ?>">
                            <button type="submit" class="btn">🛒 Sepete Ekle</button>
                        </form>
                    <?php else: ?>
                        <button class="btn" disabled style="background:#aaa;cursor:not-allowed">Stokta Yok</button>
                    <?php endif; ?>
                </div>
            </div>
        <?php endwhile; ?>
    </div>
</div>

<!-- FOOTER -->
<footer>
    <p>&copy; <?= date('Y') ?> KitapSepeti — Tüm hakları saklıdır.</p>
</footer>

</body>
</html>
