<?php
session_start();
if (isset($_GET['id'])) {
    $product_id_to_remove = intval($_GET['id']);
    if (isset($_SESSION['cart'][$product_id_to_remove])) {
        unset($_SESSION['cart'][$product_id_to_remove]);
     
        if ($_SESSION['cart'][$product_id_to_remove]['quantity'] > 1) {
            $_SESSION['cart'][$product_id_to_remove]['quantity']--;
        } else {

            unset($_SESSION['cart'][$product_id_to_remove]);
        }

        header('Location: cart.php');
        exit;
    }
}
header('Location: cart.php');
exit;
?>