<?php
include 'db.php';

if (!isset($_GET['id'])) {
    die("ไม่พบสินค้าที่ต้องการดูรายละเอียด");
}

$id = (int) $_GET['id'];

$stmt = $pdo->prepare("SELECT * FROM products WHERE id = ?");
$stmt->execute([$id]);
$product = $stmt->fetch(PDO::FETCH_ASSOC);

if (!$product) {
    die("ไม่พบสินค้าที่เลือก");
}
?>
<!DOCTYPE html>
<html lang="th">

<head>
    <meta charset="UTF-8">
    <title><?php echo $product['name']; ?> - รายละเอียดสินค้า</title>
    <link rel="stylesheet" href="style.css">
    <style>
        body {
            font-family: Arial, sans-serif;
            background: #fff;
            margin: 0;
            padding: 0;
        }

        .container {
            max-width: 1100px;
            margin: 40px auto;
            display: flex;
            gap: 40px;
            align-items: flex-start;
        }

        .product-img {
            flex: 1;
        }

        .product-img img {
            width: 100%;
            border-radius: 10px;
        }

        .product-info {
            flex: 1;
        }

        .product-info h2 {
            font-size: 28px;
            margin-bottom: 10px;
        }

        .product-info .price {
            font-size: 22px;
            font-weight: bold;
            color: #c00;
            margin-bottom: 20px;
        }

        .btn-cart {
            background: #111;
            color: #fff;
            padding: 12px 20px;
            border: none;
            border-radius: 5px;
            cursor: pointer;
            font-size: 16px;
            margin: 15px 0;
            display: block;
        }

        .btn-cart:hover {
            background: #444;
        }

        .btn-back {
            background: #fff;
            border: 1px solid #555;
            padding: 10px;
            border-radius: 5px;
            width: 100%;
            cursor: pointer;
            text-align: center;
        }

        .btn-back:hover {
            background: #f9f9f9;
        }

        .product-info h2 {
            color: #ffff;
        }
    </style>
</head>

<body>
    <?php require 'col.php'; ?>

    <div class="container">
        <!-- รูปสินค้า -->
        <div class="product-img">
            <img src="images/<?php echo $product['image']; ?>" alt="<?php echo $product['name']; ?>">
        </div>

        <!-- ข้อมูลสินค้า -->
        <div class="product-info">
            <h2><?php echo $product['name']; ?></h2>
            <p class="price">฿<?php echo number_format($product['price']); ?></p>

            <a href="add_to_cart.php?id=<?php echo $product['id']; ?>" class="btn-cart">เพิ่มไปยังตะกร้า</a>
            <button class="btn-back" onclick="window.location.href='index.php'">ค้นหาตัวเลือกอื่น</button>
        </div>
    </div>

</body>

</html>