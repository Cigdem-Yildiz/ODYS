<?php
session_start();

if (!isset($_SESSION['user_id'])) {
    header("Location: index.php");
    exit;
}

require_once 'db_connection.php';

$userId = $_SESSION['user_id'];
$message = "";

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $patternId = $_POST['pattern_id'];
    $crochetName = trim($_POST['crochet_name']);
    $summary = trim($_POST['summary']);
    $instructions = trim($_POST['instructions']);
    $price = trim($_POST['price']);
    $picUrl = trim($_POST['pic_url']);

    if (!empty($crochetName) && !empty($summary) && !empty($instructions) && !empty($price) && !empty($picUrl)) {
        try {
            $sql = "UPDATE pattern SET crochet_name = :crochet_name, summary = :summary, instructions = :instructions, price = :price, pic_url = :pic_url 
                    WHERE id = :id AND creator_id = :creator_id";
            $stmt = $conn->prepare($sql);
            
            $stmt->bindParam(':crochet_name', $crochetName);
            $stmt->bindParam(':summary', $summary);
            $stmt->bindParam(':instructions', $instructions);
            $stmt->bindParam(':price', $price);
            $stmt->bindParam(':pic_url', $picUrl);
            $stmt->bindParam(':id', $patternId);
            $stmt->bindParam(':creator_id', $userId);

            if ($stmt->execute()) {
                $message = "<div class='alert alert-success mt-3'>Motif başarıyla güncellendi! <a href='home.php' class='alert-link'>Ana sayfaya dön</a></div>";
            }
        } catch (PDOException $e) {
            $message = "<div class='alert alert-danger mt-3'>Güncelleme sırasında bir hata oluştu.</div>";
        }
    } else {
        $message = "<div class='alert alert-warning mt-3'>Lütfen tüm alanları doldurun.</div>";
    }
}

$patternIdForFetch = isset($_GET['id']) ? $_GET['id'] : (isset($_POST['pattern_id']) ? $_POST['pattern_id'] : null);

if (!$patternIdForFetch) {
    header("Location: home.php");
    exit;
}

$fetchSql = "SELECT * FROM pattern WHERE id = :id AND creator_id = :creator_id";
$fetchStmt = $conn->prepare($fetchSql);
$fetchStmt->bindParam(':id', $patternIdForFetch);
$fetchStmt->bindParam(':creator_id', $userId);
$fetchStmt->execute();

$patternData = $fetchStmt->fetch(PDO::FETCH_ASSOC);

if (!$patternData) {
    header("Location: home.php");
    exit;
}
?>

<!DOCTYPE html>
<html lang="tr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Motifi Düzenle - Motif Sepeti</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <style>
        body { background-color: #fcfaf8; }
        .btn-pastel { background-color: #7b9ba6; color: white; border: none; transition: all 0.3s ease; }
        .btn-pastel:hover { background-color: #64828c; color: white; }
    </style>
</head>
<body>

    <nav class="navbar navbar-dark bg-dark">
        <div class="container">
            <span class="navbar-brand mb-0 h1">Motif Sepeti</span>
            <a href="home.php" class="btn btn-outline-light btn-sm">Geri Dön</a>
        </div>
    </nav>

    <div class="container mt-5 mb-5">
        <div class="row justify-content-center">
            <div class="col-md-8">
                
                <div class="card shadow-sm">
                    <div class="card-header bg-white">
                        <h3 class="mb-0 pt-2 pb-2 text-center">Motifi Düzenle</h3>
                    </div>
                    
                    <div class="card-body p-4">
                        
                        <?= $message ?>

                        <form action="edit_pattern.php" method="POST">
                            
                            <input type="hidden" name="pattern_id" value="<?= htmlspecialchars($patternData['id']) ?>">
                            
                            <div class="mb-3">
                                <label class="form-label fw-bold">Motif Adı</label>
                                <input type="text" class="form-control" name="crochet_name" value="<?= htmlspecialchars($patternData['crochet_name']) ?>" required>
                            </div>
                            
                            <div class="mb-3">
                                <label class="form-label fw-bold">Açıklama</label>
                                <textarea class="form-control" name="summary" rows="5" required><?= htmlspecialchars($patternData['summary']) ?></textarea>
                            </div>

                            <div class="mb-3">
                                <label class="form-label fw-bold">Yapılış Aşamaları (Gizli İçerik)</label>
                                <textarea class="form-control" name="instructions" rows="6" required><?= htmlspecialchars($patternData['instructions']) ?></textarea>
                            </div>
                            
                            <div class="row">
                                <div class="col-md-6 mb-3">
                                    <label class="form-label fw-bold">Fiyat (TL)</label>
                                    <input type="number" step="0.01" class="form-control" name="price" value="<?= htmlspecialchars($patternData['price']) ?>" required>
                                </div>
                                
                                <div class="col-md-6 mb-3">
                                    <label class="form-label fw-bold">Görsel Bağlantısı (URL)</label>
                                    <input type="url" class="form-control" name="pic_url" value="<?= htmlspecialchars($patternData['pic_url']) ?>" required>
                                </div>
                            </div>
                            
                            <div class="d-grid mt-4">
                                <button type="submit" class="btn btn-pastel btn-lg">Değişiklikleri Kaydet</button>
                            </div>

                        </form>
                    </div>
                </div>

            </div>
        </div>
    </div>

</body>
</html>