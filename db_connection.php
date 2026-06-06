<?php

$host = "localhost";
$dbName = "VERITABANI_ADI"; 
$dbUser = "KULLANICI_ADI";
$dbPassword = "SIFRE";

try {
    $conn = new PDO("mysql:host=$host;dbname=$dbName;charset=utf8mb4", $dbUser, $dbPassword);
    
    $conn->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);

} catch(PDOException $e) {
    die("Database connection failed: " . $e->getMessage());
}
?>