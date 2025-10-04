<?php include 'db.php'; ?>
<!DOCTYPE html>
<html lang="th">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>ร้านขายของสะสม NFT + ของจริง</title>
    <link rel="stylesheet" href="style.css">
</head>

<body>
    <?php require 'col.php'; ?>
    <p></p>
    <p></p>
    <p></p>

    <div class="content-wrapper">
        <img src="images/pag.png" alt="ปกหน้า" class="images1">

        <div class="container">
            <h2 class="section-title">✨ แนะนำสินค้า ✨</h2>

            <div class="product-grid">
                <?php
                $stmt = $pdo->query("SELECT * FROM products ORDER BY created_at DESC");
                while ($row = $stmt->fetch(PDO::FETCH_ASSOC)) {
                    echo "<div class='product-card'>";
                    echo "<img src='images/{$row['image']}' alt='{$row['name']}'>";
                    echo "<h3>{$row['name']}</h3>";
                    echo "<p class='price'>฿" . number_format($row['price']) . "</p>";
                    echo "<div class='button-group'>";
                    echo "<button type='button' class='btn btn-primary' onclick=\"location.href='add_to_cart.php?id={$row['id']}'\">เพิ่มไปรถเข็น</button>";
                    echo "<button type='button' class='btn btn-primary' onclick=\"location.href='product_detail.php?id={$row['id']}'\">รายละเอียด</button>";
                    echo "</div>";
                    echo "</div>";
                }
                ?>
            </div>

        </div>
        <p></p>
    </div>


</body>

</html>