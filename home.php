<?php
session_start();

if (!isset($_SESSION['user_id'])) {
    header("Location: index.php");
    exit;
}

$userId = $_SESSION['user_id'];
$userName = htmlspecialchars($_SESSION['user_name']); 

require_once 'db_connection.php';

$stmtMarket = $conn->prepare("SELECT * FROM pattern WHERE creator_id != :user_id ORDER BY creation_date DESC");
$stmtMarket->bindParam(':user_id', $userId);
$stmtMarket->execute();
$marketPatterns = $stmtMarket->fetchAll(PDO::FETCH_ASSOC);

$stmtMyPatterns = $conn->prepare("SELECT * FROM pattern WHERE creator_id = :user_id ORDER BY creation_date DESC");
$stmtMyPatterns->bindParam(':user_id', $userId);
$stmtMyPatterns->execute();
$myPatterns = $stmtMyPatterns->fetchAll(PDO::FETCH_ASSOC);

$stmtPurchased = $conn->prepare("
    SELECT p.* FROM pattern p 
    INNER JOIN purchases pu ON p.id = pu.pattern_id 
    WHERE pu.user_id = :user_id 
    ORDER BY pu.purchase_date DESC
");
$stmtPurchased->bindParam(':user_id', $userId);
$stmtPurchased->execute();
$purchasedPatterns = $stmtPurchased->fetchAll(PDO::FETCH_ASSOC);

?>

<!DOCTYPE html>
<html lang="tr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Ana Sayfa - Motif Sepeti</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    
    <style>
        body { background-color: #fcfaf8; }
        
        .pattern-card {
            position: relative;
            overflow: hidden;
            border-radius: 8px;
            min-height: 250px; 
            background-color: #e2e8f0; 
        }
        .pattern-img {
            width: 100%;
            height: 250px;
            object-fit: cover;
            transition: transform 0.3s ease;
            display: block; 
        }
        .pattern-overlay {
            position: absolute;
            top: 0; left: 0; width: 100%; height: 100%;
            background: rgba(0, 0, 0, 0.7); 
            color: white;
            display: flex;
            flex-direction: column;
            justify-content: center;
            align-items: center;
            opacity: 0; 
            transition: opacity 0.3s ease;
            padding: 15px;
            text-align: center;
        }
        .pattern-card:hover .pattern-img { transform: scale(1.05); }
        .pattern-card:hover .pattern-overlay { opacity: 1; }

        .btn-pastel {
            background-color: #7b9ba6;
            color: white;
            border: none;
            transition: all 0.3s ease;
        }
        .btn-pastel:hover {
            background-color: #64828c; 
            color: white;
        }

        .nav-pills .nav-link.active, .nav-pills .show>.nav-link {
            background-color: #7b9ba6 !important;
            color: white !important;
        }
        .nav-pills .nav-link {
            color: #7b9ba6; 
            font-weight: 500;
        }
        .nav-pills .nav-link:hover {
            color: #64828c;
        }
    </style>
</head>
<body>

    <nav class="navbar navbar-expand-lg navbar-dark bg-dark">
        <div class="container">
            <a class="navbar-brand" href="home.php">Motif Sepeti</a>
            
            <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav">
                <span class="navbar-toggler-icon"></span>
            </button>
            
            <div class="collapse navbar-collapse justify-content-end" id="navbarNav">
                <ul class="navbar-nav">
                    <li class="nav-item dropdown">
                        <a class="nav-link dropdown-toggle active" href="#" id="profileDropdown" role="button" data-bs-toggle="dropdown">
                            Merhaba, <?= $userName ?> </a>
                        <ul class="dropdown-menu dropdown-menu-end">
                            <li><a class="dropdown-item" href="profile.php">Hesap Bilgileri</a></li>
                            <li><hr class="dropdown-divider"></li>
                            <li><a class="dropdown-item text-danger" href="logout.php">Çıkış Yap</a></li>
                        </ul>
                    </li>
                </ul>
            </div>
        </div>
    </nav>

    <div class="container mt-5">
        
        <ul class="nav nav-pills mb-4 justify-content-center" id="patternTab" role="tablist">
            <li class="nav-item" role="presentation">
                <button class="nav-link active" id="market-tab" data-bs-toggle="tab" data-bs-target="#market" type="button" role="tab">Satın Alınabilecek Motifler</button>
            </li>
            <li class="nav-item" role="presentation">
                <button class="nav-link" id="my-patterns-tab" data-bs-toggle="tab" data-bs-target="#my-patterns" type="button" role="tab">Motiflerim</button>
            </li>
        </ul>

        <div class="tab-content" id="patternTabContent">
            
            <div class="tab-pane fade show active" id="market" role="tabpanel">
                <h3 class="mb-4 text-center">Keşfet & Satın Al</h3>
                <div class="row g-4">
                    <?php if (count($marketPatterns) > 0): ?>
                        <?php foreach ($marketPatterns as $pattern): ?>
                            <div class="col-md-4">
                                <div class="pattern-card shadow-sm">
                                    <img src="<?= htmlspecialchars($pattern['pic_url']) ?>" alt="Örgü Motifi" class="pattern-img" onerror="this.style.display='none';">
                                    
                                    <div class="pattern-overlay">
                                        <h5 class="fw-bold"><?= htmlspecialchars($pattern['crochet_name']) ?></h5>
                                        <span class="badge bg-success fs-6 mb-2"><?= number_format($pattern['price'], 2, ',', '.') ?> TL</span>
                                        
                                        <a href="pattern_detail.php?id=<?= $pattern['id'] ?>" class="btn btn-sm btn-light mt-2">Detayları Gör</a>
                                    </div>
                                </div>
                            </div>
                        <?php endforeach; ?>
                    <?php else: ?>
                        <div class="col-12 text-center text-muted mt-5">
                            <p>Şu an pazaryerinde satın alınabilecek bir motif bulunmuyor.</p>
                        </div>
                    <?php endif; ?>
                </div>
            </div>

            <div class="tab-pane fade" id="my-patterns" role="tabpanel">
                
                <div class="d-flex justify-content-between align-items-center mb-3 mt-2">
                    <h4 class="text-secondary border-bottom pb-2 w-100">Yüklediğim Motifler 
                        <a href="create_pattern.php" class="btn btn-pastel btn-sm float-end">+ Yeni Motif Yükle</a>
                    </h4>
                </div>
                
                <div class="row g-4 mb-5">
                    <?php if (count($myPatterns) > 0): ?>
                        <?php foreach ($myPatterns as $pattern): ?>
                            <div class="col-md-4">
                                <div class="pattern-card shadow-sm">
                                    <img src="<?= htmlspecialchars($pattern['pic_url']) ?>" alt="Örgü Motifi" class="pattern-img" onerror="this.style.display='none';">
                                    <div class="pattern-overlay">
                                        <h5 class="fw-bold"><?= htmlspecialchars($pattern['crochet_name']) ?></h5>
                                        <span class="badge bg-success fs-6 mb-2"><?= number_format($pattern['price'], 2, ',', '.') ?> TL</span>
                                        <div class="d-flex flex-wrap justify-content-center gap-2 mt-2">
                                            <a href="pattern_detail.php?id=<?= $pattern['id'] ?>" class="btn btn-sm btn-info text-white">Detaylar</a>
                                            <a href="edit_pattern.php?id=<?= $pattern['id'] ?>" class="btn btn-sm btn-light">Düzenle</a>
                                            <a href="delete_pattern.php?id=<?= $pattern['id'] ?>" class="btn btn-sm btn-danger" onclick="return confirm('Bu motifi silmek istediğinize emin misiniz?');">Sil</a>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        <?php endforeach; ?>
                    <?php else: ?>
                        <div class="col-12 text-center text-muted">
                            <p>Henüz yüklediğiniz bir motif bulunmuyor.</p>
                        </div>
                    <?php endif; ?>
                </div>

                <div class="d-flex justify-content-between align-items-center mb-3">
                    <h4 class="text-secondary border-bottom pb-2 w-100">Satın Aldığım Motifler</h4>
                </div>

                <div class="row g-4">
                    <?php if (count($purchasedPatterns) > 0): ?>
                        <?php foreach ($purchasedPatterns as $pattern): ?>
                            <div class="col-md-4">
                                <div class="pattern-card shadow-sm border border-success">
                                    <img src="<?= htmlspecialchars($pattern['pic_url']) ?>" alt="Örgü Motifi" class="pattern-img" onerror="this.style.display='none';">
                                    <div class="pattern-overlay">
                                        <h5 class="fw-bold"><?= htmlspecialchars($pattern['crochet_name']) ?></h5>
                                        <span class="badge bg-light text-dark fs-6 mb-2">Satın Alındı</span>
                                        <a href="pattern_detail.php?id=<?= $pattern['id'] ?>" class="btn btn-sm btn-info text-white mt-2">Detaylar</a>
                                    </div>
                                </div>
                            </div>
                        <?php endforeach; ?>
                    <?php else: ?>
                        <div class="col-12 text-center text-muted">
                            <p>Henüz satın aldığınız bir motif bulunmuyor.</p>
                        </div>
                    <?php endif; ?>
                </div>

            </div>

        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>