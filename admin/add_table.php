<?php
session_start();
if (!isset($_SESSION['admin'])) {
    header("Location: login.php");
    exit;
}
include("../config/db.php");

include("layout/header.php");
include("layout/sidebar.php");
?>

<div class="main">

    <div class="topbar d-flex justify-content-between align-items-center">
        <h5 class="mb-0">Add Table & Generate QR</h5>
        <a href="dashboard.php" class="btn btn-secondary btn-sm">Back</a>
    </div>

    <div class="content">

        <form action="generate_qr.php" method="POST" style="max-width:420px;">

            <div class="mb-3">
                <label class="form-label">Table Number</label>
                <input type="number" name="table_no" class="form-control" required>
            </div>

            <button class="btn btn-success">
                <i class="fas fa-qrcode"></i> Generate QR
            </button>

            <a href="dashboard.php" class="btn btn-outline-secondary ms-2">
                Cancel
            </a>

        </form>

    </div>
</div>

<?php include("layout/footer.php"); ?>
