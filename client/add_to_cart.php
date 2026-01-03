<?php
session_start();

header('Content-Type: application/json');

$id    = $_POST['id'];
$name  = $_POST['name'];
$price = floatval($_POST['price']);

if (!isset($_SESSION['cart'])) {
    $_SESSION['cart'] = [];
}

/* ADD / UPDATE ITEM */
if (isset($_SESSION['cart'][$id])) {
    $_SESSION['cart'][$id]['qty'] += 1;
} else {
    $_SESSION['cart'][$id] = [
        'id'    => $id,
        'name'  => $name,
        'price' => $price,
        'qty'   => 1
    ];
}

/* CALCULATE TOTAL QTY & SUBTOTAL */
$totalQty = 0;
$subtotal = 0;

foreach ($_SESSION['cart'] as $item) {
    $totalQty += $item['qty'];
    $subtotal += $item['price'] * $item['qty'];
}

/* RESPONSE */
echo json_encode([
    'success'   => true,
    'totalQty' => $totalQty,
    'subtotal' => number_format($subtotal, 2),
    'cart'     => $_SESSION['cart']
]);
