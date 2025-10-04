<?php
session_start();
include 'db.php';

if (isset($_GET['id'])) {
    $id = intval($_GET['id']);
    $stmt = $pdo->prepare("SELECT * FROM products WHERE id = ?");
    $stmt->execute([$id]);
    $product = $stmt->fetch(PDO::FETCH_ASSOC);

    if ($product) {
        // ถ้ายังไม่มีตะกร้า -> สร้างใหม่
        if (!isset($_SESSION['cart'])) {
            $_SESSION['cart'] = [];
        }

        // ถ้าสินค้ามีอยู่แล้ว -> บวกจำนวน
        if (isset($_SESSION['cart'][$id])) {
            $_SESSION['cart'][$id]['quantity']++;
        } else {
            // ถ้ายังไม่มี -> เพิ่มใหม่
            $_SESSION['cart'][$id] = [
                'id' => $product['id'],
                'name' => $product['name'],
                'price' => $product['price'],
                'image' => $product['image'],
                'quantity' => 1
            ];
        }
    }
}
header("Location: cart.php"); // ไปหน้าตะกร้า
exit;
