<?php
include("../config/db.php");

$id = $_POST['order_id'];
$status = $_POST['status'];

mysqli_query($conn,
    "UPDATE orders SET status='$status' WHERE id=$id"
);

header("Location: orders.php");
exit;
