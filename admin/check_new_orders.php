<?php
include("../config/db.php");

$q = mysqli_query($conn,"
SELECT id FROM orders 
WHERE status='Pending' 
AND created_at >= NOW() - INTERVAL 10 SECOND
");

echo (mysqli_num_rows($q)>0) ? "1" : "0";
