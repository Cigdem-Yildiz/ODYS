<?php
session_start();

if (!isset($_SESSION['user_id'])) {
    header("Location: index.php");
    exit;
}

require_once 'db_connection.php';

if (isset($_GET['id']) && !empty($_GET['id'])) {
    
    $patternId = $_GET['id'];
    $userId = $_SESSION['user_id'];

    try {
        $sql = "DELETE FROM pattern WHERE id = :id AND creator_id = :creator_id";
        $stmt = $conn->prepare($sql);
        
        $stmt->bindParam(':id', $patternId);
        $stmt->bindParam(':creator_id', $userId);
        
        $stmt->execute();
        
    } catch (PDOException $e) {
    }
}

header("Location: home.php");
exit;
?>