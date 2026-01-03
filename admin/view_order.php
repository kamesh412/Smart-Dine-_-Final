<?php
session_start();
if (!isset($_SESSION['admin'])) {
    header("Location: login.php");
    exit;
}
include("../config/db.php");

$id = $_GET['id'] ?? 0;

$order = mysqli_fetch_assoc(
    mysqli_query($conn, "SELECT * FROM orders WHERE id=$id")
);

$items = json_decode($order['items'], true);

include("layout/header.php");
include("layout/sidebar.php");
?>

<div class="main">

    <div class="topbar d-flex justify-content-between align-items-center">
        <h5 class="mb-0">
            Order #<?= $order['id'] ?> (Table <?= $order['table_no'] ?>)
        </h5>
        <a href="orders.php" class="btn btn-secondary btn-sm">Back</a>
    </div>

    <div class="content">

        <table class="table table-bordered">
            <thead class="table-dark">
                <tr>
                    <th>Food Item</th>
                    <th>Qty</th>
                    <th>Price (₹)</th>
                    <th>Total (₹)</th>
                </tr>
            </thead>
            <tbody>
                <?php foreach($items as $item){ ?>
                <tr>
                    <td><?= $item['name'] ?></td>
                    <td><?= $item['qty'] ?></td>
                    <td><?= $item['price'] ?></td>
                    <td><?= $item['price'] * $item['qty'] ?></td>
                </tr>
                <?php } ?>
            </tbody>
        </table>

        <h5 class="mt-3">Grand Total: ₹ <?= $order['total'] ?></h5>

        <form action="update_order_status.php" method="POST" class="mt-4" style="max-width:300px;">
            <input type="hidden" name="order_id" value="<?= $order['id'] ?>">

            <label class="form-label">Update Order Status</label>
            <select name="status" class="form-select">
                <option <?= $order['status']=="Pending"?"selected":"" ?>>Pending</option>
                <option <?= $order['status']=="Preparing"?"selected":"" ?>>Preparing</option>
                <option <?= $order['status']=="Ready"?"selected":"" ?>>Ready</option>
                <option <?= $order['status']=="Served"?"selected":"" ?>>Served</option>
            </select>

            <button class="btn btn-success mt-3">
                <i class="fas fa-sync"></i> Update Status
            </button>
        </form>

    </div>
</div>

<?php include("layout/footer.php"); ?>
