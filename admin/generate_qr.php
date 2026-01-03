<?php
include("../config/db.php");
include("../phpqrcode/qrlib.php");

$table_no = $_POST['table_no'];

// client menu URL with table number
$qrData = "http://localhost:8080/qr-restaurant/client/menu.php?table=" . $table_no;


// QR image path
$qrFile = "../qr/table_" . $table_no . ".png";

// generate QR
QRcode::png($qrData, $qrFile, QR_ECLEVEL_L, 5);

// save in database
$query = "INSERT INTO tables (table_no, qr_code)
          VALUES ('$table_no', '$qrFile')";
mysqli_query($conn, $query);

echo "<script>
alert('QR Code Generated Successfully');
window.location='add_table.php';
</script>";
?>
