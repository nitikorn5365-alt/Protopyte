<?php
session_start();
$total = 0;
?>

<!DOCTYPE html>
<html lang="th">

<head>
    <meta charset="UTF-8">
    <title>ตะกร้าสินค้า</title>
    <link rel="stylesheet" href="style.css">
   <style>
    .container {
        font-family: Arial, sans-serif;
        margin: 0 auto;
        padding: 20px;
        max-width: 1200px;
        
    }

     .container h2 {
        color: #fff;
     }

     .container h3 {
        color: #fff;
     }

    .cart-grid {
        display: grid;
        grid-template-columns: repeat(auto-fill, minmax(250px, 1fr));
        gap: 20px;
    }
    .cart-card {
        background: #fff;
        border-radius: 10px;
        box-shadow: 0 4px 6px rgba(0,0,0,0.1);
        padding: 15px;
        text-align: center;
    }
    .cart-card img {
        width: 100%;
        max-height: 200px;
        object-fit: contain;
        border-radius: 8px;
        margin-bottom: 10px;
    }
    .cart-card h3 {
        font-size: 18px;
        margin: 10px 0;
    }
    .price {
        color: #c00;
        font-weight: bold;
        margin: 8px 0;
    }
    .btn-remove {
        background: #e63946;
        color: #fff;
        padding: 8px 15px;
        border-radius: 5px;
        text-decoration: none;
        display: inline-block;
        margin-top: 10px;
        transition: 0.2s;
    }
    .btn-remove:hover {
        background: #c1121f;
    }
    .summary {
        margin-top: 30px;
        text-align: center;
    }
    .btn-checkout {
        background: #28a745;
        color: #fff;
        padding: 12px 25px;
        border-radius: 8px;
        text-decoration: none;
        font-size: 16px;
        transition: 0.2s;
    }
    .btn-checkout:hover {
        background: #218838;
    }
</style>
</head>

<body>
    <?php require 'col.php'; ?>

    <div class="container">
        <h2>🛒 ตะกร้าสินค้าของคุณ</h2>
        <?php if (!empty($_SESSION['cart'])): ?>
            <div class="cart-grid">
                <?php foreach ($_SESSION['cart'] as $item):
                    $sum = $item['price'] * $item['quantity'];
                    $total += $sum;
                ?>
                    <div class="cart-card">
                        <img src="images/<?= $item['image'] ?>" alt="<?= $item['name'] ?>">
                        <h3><?= $item['name'] ?></h3>
                        <p class="price">฿<?= number_format($item['price']) ?> x <?= $item['quantity'] ?></p>
                        <p><strong>รวม: ฿<?= number_format($sum) ?></strong></p>
                        <a href="remove_from_cart.php?id=<?= $item['id'] ?>" class="btn-remove">ลบสินค้า</a>
                    </div>
                <?php endforeach; ?>
            </div>

            <div class="summary">
                <h3>💰 ราคารวมทั้งหมด: ฿<?= number_format($total) ?></h3>
                <a href="checkout.php" class="btn-checkout">ชำระเงิน</a>
            </div>

        <?php else: ?>
            <p style="text-align:center;">ยังไม่มีสินค้าในตะกร้า</p>
        <?php endif; ?>
    </div>
</body>
</html>
