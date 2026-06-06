<?php
session_start();
require_once 'db_connection.php';

if ($_SERVER['REQUEST_METHOD'] == 'POST' && isset($_SESSION['user_id']) && isset($_POST['pattern_id'])) {
    
    $userId = $_SESSION['user_id'];
    $patternId = $_POST['pattern_id'];

    try {
        $check = $conn->prepare("SELECT id FROM purchases WHERE user_id = :user_id AND pattern_id = :pattern_id");
        $check->bindParam(':user_id', $userId);
        $check->bindParam(':pattern_id', $patternId);
        $check->execute();
        
        if ($check->rowCount() == 0) {
            $insert = $conn->prepare("INSERT INTO purchases (user_id, pattern_id) VALUES (:user_id, :pattern_id)");
            $insert->bindParam(':user_id', $userId);
            $insert->bindParam(':pattern_id', $patternId);
            $insert->execute();
        }
    } catch (PDOException $e) {
    }
    
    header("Location: pattern_detail.php?id=" . $patternId . "&success=1");
    exit;

} else {
    header("Location: home.php");
    exit;
}
?>