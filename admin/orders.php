<?php
session_start();
if (!isset($_SESSION['admin'])) {
    header("Location: login.php");
    exit;
}
include("../config/db.php");

$orders = mysqli_query($conn, "SELECT * FROM orders ORDER BY id DESC");

include("layout/header.php");
include("layout/sidebar.php");
?>

<div class="main">

    <div class="topbar d-flex justify-content-between align-items-center">
        <h5 class="mb-0">Order Management</h5>
        <a href="dashboard.php" class="btn btn-secondary btn-sm">Back</a>
    </div>

    <div class="content">

        <table class="table table-bordered table-striped">
            <thead class="table-dark">
                <tr>
                    <th>Order ID</th>
                    <th>Table No</th>
                    <th>Total (₹)</th>
                    <th>Status</th>
                    <th>Time</th>
                    <th>Action</th>
                </tr>
            </thead>
            <tbody>
            <?php while($row = mysqli_fetch_assoc($orders)) { ?>
                <tr>
                    <td>#<?= $row['id'] ?></td>
                    <td><?= $row['table_no'] ?></td>
                    <td>₹<?= $row['total'] ?></td>
                    <td>
                        <span class="badge bg-info"><?= $row['status'] ?></span>
                    </td>
                    <td><?= $row['created_at'] ?></td>
                    <td>
                        <a href="view_order.php?id=<?= $row['id'] ?>"
                           class="btn btn-primary btn-sm">View</a>

                        <a href="delete_order.php?id=<?= $row['id'] ?>"
                           onclick="return confirm('Delete this order?')"
                           class="btn btn-danger btn-sm">Delete</a>
                    </td>
                </tr>
            <?php } ?>
            </tbody>
        </table>

    </div>
</div>

<?php include("layout/footer.php"); ?>
