<?php
session_start();
if (!isset($_SESSION['admin'])) {
    header("Location: login.php");
}
include("../config/db.php");

$id = $_POST['id'];
$name = $_POST['food_name'];
$cat = $_POST['category_id'];
$price = $_POST['price'];

mysqli_query($conn, "
    UPDATE menu SET
    food_name='$name',
    category_id='$cat',
    price='$price'
    WHERE id=$id
");

header("Location: menu_list.php");
exit;
