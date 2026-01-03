<?php
session_start();
include("../config/db.php");

$table = $_POST['table'];
$amount = $_POST['amount'];

/* Mark all table orders as PAID */
mysqli_query($conn,"
    UPDATE orders 
    SET status='Paid' 
    WHERE table_no='$table' 
    AND status!='Paid'
");

/* Clear cart */
unset($_SESSION['cart']);

header("Location: payment_success.php?amount=$amount");
exit;
