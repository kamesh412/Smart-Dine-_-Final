<?php
session_start();
if (!isset($_SESSION['admin'])) {
    header("Location: dashboard.php");
    exit;
}

include("../config/db.php");

$id      = intval($_POST['id']);
$name    = mysqli_real_escape_string($conn, $_POST['name']);
$phone   = mysqli_real_escape_string($conn, $_POST['phone']);
$role    = mysqli_real_escape_string($conn, $_POST['role']);
$address = mysqli_real_escape_string($conn, $_POST['address']);

mysqli_query($conn, "
    UPDATE staff SET
    name='$name',
    phone='$phone',
    role='$role',
    address='$address'
    WHERE id=$id
");

header("Location: staff_list.php");
exit;
