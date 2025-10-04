<?php
session_start();
$total = 0;
foreach ($_SESSION['cart'] as $item) {
    $total += $item['price'] * $item['quantity'];
}
?>

<!DOCTYPE html>
<html lang="th">
<head>
<meta charset="UTF-8">
<title>ชำระเงิน</title>
<style>
    body {
        font-family: Arial, sans-serif;
        background: linear-gradient(to right, #003dad, #8981ff, #da72fa);
        margin: 0;
        padding: 0;
    }
    .checkout-container {
        max-width: 600px;
        margin: 40px auto;
        background: #fff;
        padding: 30px;
        border-radius: 12px;
        box-shadow: 0 4px 12px rgba(0,0,0,0.1);
    }
    h2 {
        text-align: center;
        margin-bottom: 20px;
        color: #333;
    }
    p.total {
        text-align: center;
        font-size: 20px;
        font-weight: bold;
        color: #d9534f;
    }
    label {
        display: block;
        margin-bottom: 8px;
        font-weight: bold;
        color: #555;
    }
    input[type="text"], textarea, select {
        width: 100%;
        padding: 10px;
        margin-bottom: 20px;
        border: 1px solid #ccc;
        border-radius: 8px;
        font-size: 16px;
    }
    textarea {
        resize: vertical;
        min-height: 100px;
    }
    button {
        width: 100%;
        padding: 14px;
        background: #28a745;
        border: none;
        border-radius: 8px;
        font-size: 18px;
        color: #fff;
        cursor: pointer;
        transition: 0.3s;
    }
    button:hover {
        background: #218838;
    }
</style>
</head>
<body>

<div class="checkout-container">
    <h2>💳 ชำระเงิน</h2>
    <p class="total">ยอดรวม: ฿<?= number_format($total) ?></p>

    <form method="post" action="process_order.php">
        <label>ชื่อ-นามสกุล</label>
        <input type="text" name="fullname" required>

        <label>ที่อยู่จัดส่ง</label>
        <textarea name="address" required></textarea>

        <label>วิธีการชำระเงิน</label>
        <select name="payment" required>
            <option value="cod">🚚 เก็บเงินปลายทาง</option>
            <option value="bank">🏦 โอนผ่านธนาคาร</option>
        </select>

        <button type="submit">✅ ยืนยันคำสั่งซื้อ</button>
    </form>
</div>

</body>
</html>
