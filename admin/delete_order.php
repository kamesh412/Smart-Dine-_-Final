<?php
session_start();

if (!isset($_SESSION['admin'])) {
    header("Location: login.php");
    exit;
}

include("../config/db.php");

$id = $_GET['id'] ?? 0;

if ($id > 0) {
    // pehle order_items delete (agar table hai)
    mysqli_query($conn, "DELETE FROM order_items WHERE order_id=$id");

    // phir orders delete
    mysqli_query($conn, "DELETE FROM orders WHERE id=$id");
}

header("Location: orders.php");
exit;
