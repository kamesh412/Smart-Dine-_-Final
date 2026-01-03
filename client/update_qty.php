<?php
session_start();

if (!isset($_SESSION['cart'])) {
    exit;
}

$id   = $_POST['id'] ?? null;
$type = $_POST['type'] ?? null;

if (!$id || !isset($_SESSION['cart'][$id])) {
    exit;
}

if ($type === 'inc') {
    $_SESSION['cart'][$id]['qty']++;
}

if ($type === 'dec') {
    $_SESSION['cart'][$id]['qty']--;
    if ($_SESSION['cart'][$id]['qty'] <= 0) {
        unset($_SESSION['cart'][$id]); // remove item if qty 0
    }
}

echo json_encode([
    'success' => true
]);
