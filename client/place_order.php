<?php
session_start();
include "../config/db.php";

/* safety check */
if (!isset($_SESSION['cart']) || empty($_SESSION['cart'])) {
    header("Location: menu.php");
    exit;
}

$table_no = $_GET['table'] ?? 1;
$items    = json_encode($_SESSION['cart']);
$total    = $_POST['total'] ?? 0;

/* insert order */
$stmt = $conn->prepare(
    "INSERT INTO orders (table_no, items, total) VALUES (?, ?, ?)"
);
$stmt->bind_param("isd", $table_no, $items, $total);
$stmt->execute();

/* clear cart */
unset($_SESSION['cart']);

/* 🔥 DIRECTLY GO TO ORDERS PAGE */
header("Location: orders.php");
exit;
