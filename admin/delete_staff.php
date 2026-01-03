<?php
session_start();
if (!isset($_SESSION['admin'])) {
    header("Location: dashboard.php");
    exit;
}

include("../config/db.php");

$id = intval($_GET['id']);
mysqli_query($conn, "DELETE FROM staff WHERE id=$id");

header("Location: staff_list.php");
exit;
