<?php
include("../config/db.php");

$category_id = $_POST['category_id'];
$food_name   = $_POST['food_name'];
$price       = $_POST['price'];

$image_name = $_FILES['image']['name'];
$tmp = $_FILES['image']['tmp_name'];

if ($image_name != "") {
    move_uploaded_file($tmp, "../uploads/" . $image_name);
}

$query = "INSERT INTO menu (category_id, food_name, price, image)
          VALUES ('$category_id', '$food_name', '$price', '$image_name')";

mysqli_query($conn, $query);

header("Location: add_menu.php");
?>
