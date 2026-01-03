<?php
session_start();
if(!isset($_SESSION['admin'])){
    header("Location: login.php");
    exit;
}
include("../config/db.php");

$id = intval($_GET['id']);

/* 🔥 FIRST delete menu items under category */
mysqli_query($conn,"DELETE FROM menu WHERE category_id=$id");

/* 🔥 THEN delete category */
mysqli_query($conn,"DELETE FROM category WHERE id=$id");

header("Location: category_list.php");
