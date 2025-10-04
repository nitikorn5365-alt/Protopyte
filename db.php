<?php
$DB_HOST = 'localhost';
$DB_NAME = 's6614421024';
$DB_USER = 's6614421024';
$DB_PASS = 'it66st'; 

try {
    $pdo = new PDO("mysql:host=$DB_HOST;dbname=$DB_NAME;charset=utf8mb4", $DB_USER, $DB_PASS, [
        PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION
    ]);
} catch (Exception $e) {
    die('DB Connection failed: ' . $e->getMessage());
}
?>
