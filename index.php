<?php
session_start();
if (isset($_SESSION['user_id'])) {
    header("Location: home.php");
    exit;
}

$errorMessage = "";

if ($_SERVER["REQUEST_METHOD"] == "POST" && isset($_POST['email'])) {
    require_once 'db_connection.php';

    $email = trim($_POST["email"]);
    $password = $_POST["password"];

    if (!empty($email) && !empty($password)) {
        try {
            $sql = "SELECT id, user_name, password_hash FROM users WHERE email = :email";
            $stmt = $conn->prepare($sql);
            $stmt->bindParam(':email', $email);
            $stmt->execute();
            
            $user = $stmt->fetch(PDO::FETCH_ASSOC);

            if ($user && password_verify($password, $user['password_hash'])) {
                
                $_SESSION['user_id'] = $user['id'];
                $_SESSION['user_name'] = $user['user_name'];
                
                header("Location: home.php");
                exit; 
            } else {
                $errorMessage = "<div class='alert alert-danger'>E-posta veya şifre hatalı.</div>";
            }
        } catch (PDOException $e) {
            $errorMessage = "<div class='alert alert-danger'>Giriş işlemi sırasında bir hata oluştu.</div>";
        }
    } else {
        $errorMessage = "<div class='alert alert-warning'>Lütfen e-posta ve şifrenizi girin.</div>";
    }
}
?>

<!DOCTYPE html>
<html lang="tr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Motif Sepeti - Giriş</title>
    
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    
    <style>
        .background {
            background-image: url('img/giris.jpg'); 
            background-size: cover;
            background-position: center;
        }

        .bg-right {
            background-color: #fdf8ef;
        }
    </style>
</head>
<body>

    <div class="container-fluid vh-100 p-0">
        <div class="row h-100 g-0">
            
            <div class="col-md-6 background d-none d-md-block"></div>

            <div class="col-md-6 d-flex align-items-center justify-content-center bg-right">
                
                <div class="card shadow-lg p-4" style="width: 100%; max-width: 400px;">
                    <div class="card-body">
                        <h2 class="text-center mb-4">Giriş Yap</h2>
                        <?= $errorMessage ?>
                        
                        <form action="index.php" method="POST">
                            <div class="mb-3">
                                <label for="email" class="form-label">E-posta Adresi</label>
                                <input type="email" class="form-control" id="email" name="email" required>
                            </div>
                            <div class="mb-4">
                                <label for="password" class="form-label">Şifre</label>
                                <input type="password" class="form-control" id="password" name="password" required>
                            </div>
                            
                            <div class="d-grid mb-3">
                                <button type="submit" class="btn btn-dark btn-lg">Giriş Yap</button>
                            </div>
                        </form>
                        
                        <hr class="my-4">
                        
                        <div class="text-center">
                            <p class="text-muted mb-2">Henüz hesabın yok mu?</p>
                            <a href="register.php" class="btn btn-outline-secondary w-100">Yeni Hesap Oluştur</a>
                        </div>
                    </div>
                </div>

            </div>
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>