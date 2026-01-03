<?php
session_start();
include("../config/db.php");

$table = $_GET['table'] ?? 1;

/* Unpaid orders only */
$q = mysqli_query($conn,"
    SELECT * FROM orders 
    WHERE table_no='$table' 
    AND status!='Paid'
    ORDER BY id DESC
");

$totalBill = 0;
$orders = [];
while($row = mysqli_fetch_assoc($q)){
    $orders[] = $row;
    $totalBill += $row['total'];
}
?>

<!DOCTYPE html>
<html>
<head>
<title>Pay Bill</title>
<link rel="stylesheet" href="style.css">
</head>
<body>

<div class="bill-page">

<h2>🧾 Your Bill</h2>
<p>Table No: <?= $table ?></p>

<?php if(empty($orders)): ?>
    <div class="empty-cart">
        <h3>No pending bill</h3>
        <p>All orders are paid ✔</p>
        <a href="index.php" class="order-btn">Go Home</a>
    </div>

<?php else: ?>

<?php foreach($orders as $o): ?>
<div class="bill-card">
    <strong>Order #<?= $o['id'] ?></strong>
    <span>₹ <?= number_format($o['total'],2) ?></span>
</div>
<?php endforeach; ?>

<hr>

<h3>Total Amount: ₹ <?= number_format($totalBill,2) ?></h3>

<form action="process_payment.php" method="POST">
    <input type="hidden" name="table" value="<?= $table ?>">
    <input type="hidden" name="amount" value="<?= $totalBill ?>">

    <button class="place-btn">Pay Now</button>
</form>

<?php endif; ?>

</div>

<?php include("layout/footer.php"); ?>

</body>
</html>
