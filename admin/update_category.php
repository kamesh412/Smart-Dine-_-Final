<?php
session_start();
if(!isset($_SESSION['admin'])){
    header("Location: login.php");
    exit;
}
include("../config/db.php");

$id   = intval($_POST['id']);
$name = mysqli_real_escape_string($conn,$_POST['category_name']);

mysqli_query($conn,
 "UPDATE category SET category_name='$name' WHERE id=$id"
);

header("Location: category_list.php");
