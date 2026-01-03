<?php
include("../config/db.php");

$category = $_POST['category_name'];

$query = "INSERT INTO category (category_name) VALUES ('$category')";
mysqli_query($conn, $query);

header("Location: add_category.php");
?>
