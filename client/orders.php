<?php
include "../config/db.php";
?>
<!DOCTYPE html>
<html>
<head>
<meta charset="UTF-8">
<title>My Orders | Smartdine</title>
<link rel="stylesheet" href="style.css">
</head>
<body>

<!-- HEADER -->
<div class="menu-header">
    <img src="smartdine-logo.png" class="menu-logo">
    <span class="menu-title">Smartdine</span>
</div>

<!-- ORDERS LIST -->
<div class="orders-page">

<?php
$res = $conn->query("SELECT * FROM orders ORDER BY id DESC");

if ($res->num_rows == 0) {
    echo '<div class="empty-orders">
            <h2>No Orders Yet</h2>
            <p>Your placed orders will appear here.</p>
          </div>';
}

while ($row = $res->fetch_assoc()):
?>
    <div class="order-card">
        <div class="order-top">
            <strong>Order #<?= $row['id'] ?></strong>
            <span class="order-status"><?= htmlspecialchars($row['status']) ?></span>
        </div>

        <div class="order-info">
            <div>Table No: <?= $row['table_no'] ?></div>
            <div>Total: ₹ <?= number_format($row['total'],2) ?></div>
        </div>

        <div class="order-time">
            <?= date("d M Y, h:i A", strtotime($row['created_at'])) ?>
        </div>
    </div>
<?php endwhile; ?>

</div>

<!-- BOTTOM NAV -->
<div class="bottom-nav">
    <a href="index.php" class="nav-item">
        <div class="nav-icon home"></div>
        <span>Home</span>
    </a>

    <a href="menu.php" class="nav-item">
        <div class="nav-icon menu"></div>
        <span>Menu</span>
    </a>

    <a href="orders.php" class="nav-item active">
        <div class="nav-icon orders"></div>
        <span>Orders</span>
    </a>

    <a href="#" class="nav-item">
        <div class="nav-icon bill"></div>
        <span>Pay Bill</span>
    </a>
</div>

</body>
</html>
<?php include "layout/footer.php"; ?>
