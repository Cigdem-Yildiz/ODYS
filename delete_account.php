<?php
session_start();

if (!isset($_SESSION['user_id']) || $_SERVER['REQUEST_METHOD'] != 'POST') {
    header("Location: index.php");
    exit;
}

require_once 'db_connection.php';

$userId = $_SESSION['user_id'];

try {
    $stmt = $conn->prepare("DELETE FROM users WHERE id = :id");
    $stmt->bindParam(':id', $userId);
    $stmt->execute();
    
    session_unset();
    session_destroy();
    
} catch (PDOException $e) {
}

header("Location: index.php");
exit;
?>