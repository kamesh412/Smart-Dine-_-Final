<?php
session_start();
if (!isset($_SESSION['admin'])) {
    header("Location: dashboard.php");
    exit;
}

include("../config/db.php");

$name    = mysqli_real_escape_string($conn, $_POST['name']);
$phone   = mysqli_real_escape_string($conn, $_POST['phone']);
$role    = mysqli_real_escape_string($conn, $_POST['role']);
$address = mysqli_real_escape_string($conn, $_POST['address']);

$query = "
INSERT INTO staff (name, phone, role, address)
VALUES ('$name', '$phone', '$role', '$address')
";

mysqli_query($conn, $query);

header("Location: staff_list.php");
exit;
