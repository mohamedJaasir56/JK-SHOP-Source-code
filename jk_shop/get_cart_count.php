<?php
require 'config.php';

header('Content-Type: application/json');

$cart_count = 0;
if (isset($_SESSION['cart'])) {
    foreach ($_SESSION['cart'] as $item) {
        $cart_count += $item['quantity'];
    }
}

echo json_encode([
    'success' => true,
    'cart_count' => $cart_count
]);
?>