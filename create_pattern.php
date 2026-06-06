<?php
session_start();

if (!isset($_SESSION['user_id'])) {
    header("Location: index.php");
    exit;
}

$message = "";

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    require_once 'db_connection.php';

    $crochetName = trim($_POST['crochet_name']);
    $summary = trim($_POST['summary']);
    $instructions = trim($_POST['instructions']);
    $price = trim($_POST['price']);
    $picUrl = trim($_POST['pic_url']);
    
    $createrId = $_SESSION['user_id']; 

    if (!empty($crochetName) && !empty($summary) && !empty($instructions) && !empty($price) && !empty($picUrl)) {
        try {
            $sql = "INSERT INTO pattern (crochet_name, summary, instructions, price, pic_url, creator_id) 
                    VALUES (:crochet_name, :summary, :instructions, :price, :pic_url, :creator_id)";

            $stmt = $conn->prepare($sql);

            $stmt->bindParam(':crochet_name', $crochetName);
            $stmt->bindParam(':summary', $summary);
            $stmt->bindParam(':instructions', $instructions);
            $stmt->bindParam(':price', $price);
            $stmt->bindParam(':pic_url', $picUrl);
            $stmt->bindParam(':creator_id', $createrId);

            if ($stmt->execute()) {
                $message = "<div class='alert alert-success mt-3'>Motif başarıyla eklendi. <a href='home.php' class='alert-link'>Ana sayfaya dönmek için tıklayın.</a></div>";
            }
        } catch (PDOException $e) {
            $message = "<div class='alert alert-danger mt-3'>Bir hata oluştu: " . $e->getMessage() . "</div>";
        }
    } else {
        $message = "<div class='alert alert-warning mt-3'>Lütfen tüm alanları eksiksiz doldurun.</div>";
    }
}
?>

<!DOCTYPE html>
<html lang="tr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Yeni Motif Yükle - Motif Sepeti</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    
    <style>
        body { 
            background-color: #fcfaf8; 
        }
        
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
    </style>
</head>
<body>

    <nav class="navbar navbar-dark bg-dark">
        <div class="container">
            <span class="navbar-brand mb-0 h1">Motif Sepeti</span>
            <a href="home.php" class="btn btn-outline-light btn-sm">Geri Dön</a>
        </div>
    </nav>

    <div class="container mt-5">
        <div class="row justify-content-center">
            <div class="col-md-8">
                
                <div class="card shadow-sm">
                    <div class="card-header bg-white">
                        <h3 class="mb-0 pt-2 pb-2 text-center">Yeni Motif Yükle</h3>
                    </div>
                    
                    <div class="card-body p-4">
                        
                        <?= $message ?>

                        <form action="create_pattern.php" method="POST">
                            
                            <div class="mb-3">
                                <label for="crochetName" class="form-label fw-bold">Motif Adı</label>
                                <input type="text" class="form-control" id="crochetName" name="crochet_name" placeholder="Örn: Amigurumi Tavşan Yapımı" required>
                            </div>
                            
                            <div class="mb-3">
                                <label for="summary" class="form-label fw-bold">Açıklama</label>
                                <textarea class="form-control" id="summary" name="summary" rows="4" placeholder="Kullanılan ip, tığ numarası ve motif hakkında detaylar..." required></textarea>
                            </div>

                            <div class="mb-3">
                                <label for="instructions" class="form-label fw-bold">Yapılış Aşamaları</label>
                                <textarea class="form-control" id="instructions" name="instructions" rows="6" placeholder="Satın alanların göreceği ilmek ilmek yapılış tarifi..." required></textarea>
                            </div>
                            
                            <div class="row">
                                <div class="col-md-6 mb-3">
                                    <label for="price" class="form-label fw-bold">Fiyat (TL)</label>
                                    <input type="number" step="0.01" class="form-control" id="price" name="price" placeholder="Örn: 150.00" required>
                                </div>
                                
                                <div class="col-md-6 mb-3">
                                    <label for="picUrl" class="form-label fw-bold">Görsel Bağlantısı (URL)</label>
                                    <input type="url" class="form-control" id="picUrl" name="pic_url" placeholder="https://..." required>
                                </div>
                            </div>
                            
                            <div class="d-grid mt-4">
                                <button type="submit" class="btn btn-pastel btn-lg">Motifi Platforma Ekle</button>
                            </div>

                        </form>
                    </div>
                </div>

            </div>
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>