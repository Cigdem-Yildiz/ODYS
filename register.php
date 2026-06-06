<?php
if (isset($_SESSION['user_id'])) {
    header("Location: home.php");
    exit;
}
$message = "";

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    require_once 'db_connection.php';

    $userName = trim($_POST["user_name"]);
    $email = trim($_POST["email"]);
    $password = $_POST["password"];

    if (!empty($userName) && !empty($email) && !empty($password)) {
        
        $passwordHash = password_hash($password, PASSWORD_DEFAULT);

        try {
            $sql = "INSERT INTO users (user_name, email, password_hash) VALUES (:user_name, :email, :password_hash)";
            $stmt = $conn->prepare($sql);
            
            $stmt->bindParam(':user_name', $userName);
            $stmt->bindParam(':email', $email);
            $stmt->bindParam(':password_hash', $passwordHash);
            
            if ($stmt->execute()) {
                $message = "<div class='alert alert-success'>Kayıt işlemi başarılı! Giriş yapabilirsiniz.</div>";
            }
        } catch (PDOException $e) {
            if ($e->getCode() == 23000) {
                $message = "<div class='alert alert-danger'>Hata: Bu e-posta adresi veya kullanıcı adı zaten kullanılıyor.</div>";
            } else {
                $message = "<div class='alert alert-danger'>Kayıt sırasında beklenmeyen bir hata oluştu.</div>";
            }
        }
    } else {
        $message = "<div class='alert alert-warning'>Lütfen tüm alanları eksiksiz doldurun.</div>";
    }
}
?>

<!DOCTYPE html>
<html lang="tr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Yeni Hesap Oluştur - Motif Sepeti</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <style>
        .bg-beige {
            background-color: #fdf8ef; 
        }
    </style>
</head>
<body class="bg-beige d-flex align-items-center justify-content-center vh-100">

    <div class="card shadow-lg p-4" style="width: 100%; max-width: 400px;">
        <div class="card-body">
            <h2 class="text-center mb-4">Hesap Oluştur</h2>
            
            <?= $message ?>

            <form action="register.php" method="POST">
                <div class="mb-3">
                    <label for="userName" class="form-label">Kullanıcı Adı</label>
                    <input type="text" class="form-control" id="userName" name="user_name" required>
                </div>
                <div class="mb-3">
                    <label for="email" class="form-label">E-posta Adresi</label>
                    <input type="email" class="form-control" id="email" name="email" required>
                </div>
                <div class="mb-4">
                    <label for="password" class="form-label">Şifre</label>
                    <input type="password" class="form-control" id="password" name="password" required>
                </div>
                
                <div class="d-grid mb-3">
                    <button type="submit" class="btn btn-dark btn-lg">Kayıt Ol</button>
                </div>
            </form>
            
            <hr class="my-4">
            
            <div class="text-center">
                <p class="text-muted mb-2">Çoktan bir hesabın var mı?</p>
                <a href="index.php" class="btn btn-outline-secondary w-100">Giriş Yap</a>
            </div>
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>