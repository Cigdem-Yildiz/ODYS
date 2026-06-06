<?php
session_start();

if (!isset($_SESSION['user_id'])) {
    header("Location: index.php");
    exit;
}

require_once 'db_connection.php';

$userId = $_SESSION['user_id'];

$sql = "SELECT user_name, email FROM users WHERE id = :id";
$stmt = $conn->prepare($sql);
$stmt->bindParam(':id', $userId);
$stmt->execute();
$user = $stmt->fetch(PDO::FETCH_ASSOC);

if (!$user) {
    header("Location: logout.php");
    exit;
}
?>

<!DOCTYPE html>
<html lang="tr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Hesap Bilgileri - Motif Sepeti</title>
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
            <a href="home.php" class="btn btn-outline-light btn-sm">Ana Sayfaya Dön</a>
        </div>
    </nav>

    <div class="container mt-5">
        <div class="row justify-content-center">
            <div class="col-md-6">
                
                <div class="card shadow-sm border-0">
                    <div class="card-header bg-white border-bottom pb-3 pt-3">
                        <h4 class="mb-0 text-center text-secondary">Hesap Bilgilerim</h4>
                    </div>
                    
                    <div class="card-body p-4">
                        
                        <div class="mb-4">
                            <label class="text-muted small fw-bold">Kullanıcı Adı</label>
                            <p class="fs-5 border-bottom pb-2"><?= htmlspecialchars($user['user_name']) ?></p>
                        </div>
                        
                        <div class="mb-5">
                            <label class="text-muted small fw-bold">E-posta Adresi</label>
                            <p class="fs-5 border-bottom pb-2"><?= htmlspecialchars($user['email']) ?></p>
                        </div>

                        <div class="alert alert-danger text-center">
                            <form action="delete_account.php" method="POST" onsubmit="return confirm('Hesabınızı ve tüm verilerinizi kalıcı olarak silmek istediğinize emin misiniz? Bu işlem geri döndürülemez!');">
                                <button type="submit" class="btn btn-danger w-100">Hesabımı ve Tüm Verilerimi Sil</button>
                            </form>

                            <p class="small mb-3">Hesabınızı sildiğinizde platforma yüklediğiniz tüm motifler ve satın alma geçmişiniz kalıcı olarak silinecektir. Bu işlem geri alınamaz.</p>
                        </div>

                    </div>
                </div>

            </div>
        </div>
    </div>

</body>
</html>