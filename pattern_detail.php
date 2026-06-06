<?php
session_start();

if (!isset($_SESSION['user_id'])) {
    header("Location: index.php");
    exit;
}

require_once 'db_connection.php';

$userId = $_SESSION['user_id'];

if (!isset($_GET['id']) || empty($_GET['id'])) {
    header("Location: home.php");
    exit;
}

$patternId = $_GET['id'];

$sql = "SELECT p.*, u.user_name AS creator_name 
        FROM pattern p 
        INNER JOIN users u ON p.creator_id = u.id 
        WHERE p.id = :id";
$stmt = $conn->prepare($sql);
$stmt->bindParam(':id', $patternId);
$stmt->execute();
$pattern = $stmt->fetch(PDO::FETCH_ASSOC);

if (!$pattern) {
    header("Location: home.php");
    exit;
}

$checkPurchase = $conn->prepare("SELECT id FROM purchases WHERE user_id = :user_id AND pattern_id = :pattern_id");
$checkPurchase->bindParam(':user_id', $userId);
$checkPurchase->bindParam(':pattern_id', $patternId);
$checkPurchase->execute();
$isPurchased = $checkPurchase->rowCount() > 0;

$isCreator = ($pattern['creator_id'] == $userId);
?>

<!DOCTYPE html>
<html lang="tr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?= htmlspecialchars($pattern['crochet_name']) ?> - Motif Sepeti</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <style>
        body { background-color: #fcfaf8; }
        .btn-pastel { background-color: #7b9ba6; color: white; border: none; transition: all 0.3s ease; }
        .btn-pastel:hover { background-color: #64828c; color: white; }
        .detail-img { width: 100%; max-height: 500px; object-fit: cover; border-radius: 8px; }
    </style>
</head>
<body>

    <nav class="navbar navbar-dark bg-dark">
        <div class="container">
            <span class="navbar-brand mb-0 h1">Motif Sepeti</span>
            <a href="home.php" class="btn btn-outline-light btn-sm">Ana Sayfaya Dön</a>
        </div>
    </nav>

    <div class="container mt-5 mb-5">
        <div class="row bg-white shadow-sm p-4 rounded align-items-center">
            
            <div class="col-md-6 mb-4 mb-md-0">
                <img src="<?= htmlspecialchars($pattern['pic_url']) ?>" alt="Motif Görseli" class="detail-img shadow-sm">
            </div>
            
            <div class="col-md-6 ps-md-5">
                
                <h1 class="fw-bold mb-3"><?= htmlspecialchars($pattern['crochet_name']) ?></h1>
                
                <p class="text-muted mb-4">
                    Tasarımcı: <span class="badge bg-secondary"><?= htmlspecialchars($pattern['creator_name']) ?></span>
                </p>
                
                <h2 class="text-success fw-bold mb-4"><?= htmlspecialchars($pattern['price']) ?> TL</h2>
                
                <h5 class="fw-bold border-bottom pb-2">Açıklama</h5>
                <p class="mb-5" style="line-height: 1.8;">
                    <?= nl2br(htmlspecialchars($pattern['summary'])) ?>
                </p>

                <?php if ($isCreator): ?>
                    <div class="alert alert-info text-center">
                        Bu motifi siz yüklediniz.
                    </div>
                    <div class="d-grid">
                        <a href="edit_pattern.php?id=<?= $pattern['id'] ?>" class="btn btn-secondary btn-lg">Motifi Düzenle</a>
                    </div>
                    
                <?php elseif ($isPurchased): ?>
                    <div class="alert alert-success text-center">
                        <strong>✓ Bu motif kütüphanenizde bulunuyor.</strong>
                    </div>

                <?php else: ?>
                    <form action="buy_pattern.php" method="POST">
                        <input type="hidden" name="pattern_id" value="<?= $pattern['id'] ?>">
                        <div class="d-grid">
                            <button type="submit" class="btn btn-pastel btn-lg fw-bold">Şimdi Satın Al</button>
                        </div>
                    </form>
                <?php endif; ?>

            </div>
        </div>
        <?php if ($isCreator || $isPurchased): ?>
            <div class="col-12 mt-5">
                <div class="card border-success">
                    <div class="card-header bg-success text-white fw-bold">
                        Yapılış Aşamaları ve Tarif
                    </div>
                    <div class="card-body bg-light">
                        <?php if (!empty($pattern['instructions'])): ?>
                            <p style="line-height: 1.8; white-space: pre-wrap; font-size: 1.1rem;"><?= htmlspecialchars($pattern['instructions']) ?></p>
                        <?php else: ?>
                            <p class="text-muted fst-italic">Bu desen için henüz detaylı yapım aşaması girilmemiş.</p>
                        <?php endif; ?>
                    </div>
                </div>
            </div>
        <?php endif; ?>
    </div>
    <?php if (isset($_GET['success']) && $_GET['success'] == 1): ?>
        <script>
            alert("Motif başarıyla satın alındı ve kütüphanenize eklendi.");
        </script>
    <?php endif; ?>

</body>
</html>