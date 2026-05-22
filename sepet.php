<?php
session_start();
require_once 'db.php';

// Sil
if (isset($_GET['sil'])) {
    $kid = (int)$_GET['sil'];
    unset($_SESSION['sepet'][$kid]);
    header('Location: sepet.php');
    exit;
}

// Sepeti boşalt
if (isset($_GET['bosalt'])) {
    unset($_SESSION['sepet']);
    header('Location: sepet.php');
    exit;
}

$sepet   = $_SESSION['sepet'] ?? [];
$toplam  = 0;
$urunler = [];

if (!empty($sepet)) {
    $idler = implode(',', array_map('intval', array_keys($sepet)));
    $res   = $conn->query("SELECT * FROM kitaplar WHERE id IN ($idler)");
    while ($k = $res->fetch_assoc()) {
        $k['adet']    = $sepet[$k['id']];
        $k['ara_top'] = $k['fiyat'] * $k['adet'];
        $toplam       += $k['ara_top'];
        $urunler[]    = $k;
    }
}
?>
<!DOCTYPE html>
<html lang="tr">
<head>
    <meta charset="UTF-8">
    <title>Sepetim — KitapSepeti</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>

<header class="navbar">
    <a class="logo" href="index.php">📚 KitapSepeti</a>
    <nav>
        <a href="index.php">Ana Sayfa</a>
        <a href="admin.php">Yönetim</a>
        <a href="sepet.php">🛒 Sepet</a>
    </nav>
</header>

<div class="container" style="max-width:800px;padding-top:40px">
    <h2 style="margin-bottom:20px;color:#1a1a2e">🛒 Sepetim</h2>

    <?php if (empty($urunler)): ?>
        <div class="alert alert-danger">Sepetiniz boş. <a href="index.php">Alışverişe başla →</a></div>
    <?php else: ?>
        <table>
            <thead>
                <tr><th>Kitap</th><th>Yazar</th><th>Birim Fiyat</th><th>Adet</th><th>Ara Toplam</th><th></th></tr>
            </thead>
            <tbody>
                <?php foreach ($urunler as $u): ?>
                    <tr>
                        <td><?= htmlspecialchars($u['baslik']) ?></td>
                        <td><?= htmlspecialchars($u['yazar']) ?></td>
                        <td><?= number_format($u['fiyat'], 2) ?> ₺</td>
                        <td><?= $u['adet'] ?></td>
                        <td><?= number_format($u['ara_top'], 2) ?> ₺</td>
                        <td>
                            <a href="sepet.php?sil=<?= $u['id'] ?>"
                               style="color:#e94560;font-size:13px;text-decoration:none">Kaldır</a>
                        </td>
                    </tr>
                <?php endforeach; ?>
            </tbody>
        </table>

        <div style="text-align:right;margin-top:20px">
            <p style="font-size:20px;font-weight:bold;margin-bottom:16px">
                Toplam: <span style="color:#e94560"><?= number_format($toplam, 2) ?> ₺</span>
            </p>
            <a href="sepet.php?bosalt=1" class="btn btn-red" style="display:inline-block;width:auto;padding:10px 20px;margin-right:10px">Sepeti Boşalt</a>
            <a href="index.php" class="btn btn-green" style="display:inline-block;width:auto;padding:10px 20px">Alışverişe Devam Et</a>
        </div>
    <?php endif; ?>
</div>

<footer style="margin-top:60px">
    <p>&copy; <?= date('Y') ?> KitapSepeti</p>
</footer>

</body>
</html>
