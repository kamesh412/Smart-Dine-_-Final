<?php
session_start();
if (!isset($_SESSION['admin'])) {
    header("Location: dashboard.php");
    exit;
}

include("../config/db.php");

$id = intval($_GET['id']);
$staff = mysqli_fetch_assoc(
    mysqli_query($conn, "SELECT * FROM staff WHERE id=$id")
);

include("layout/header.php");
include("layout/sidebar.php");
?>

<div class="main">

    <div class="topbar d-flex justify-content-between align-items-center">
        <h5 class="mb-0">Edit Staff</h5>
    </div>

    <div class="content">

        <div class="card shadow-sm p-4" style="max-width:600px;">
            <h4 class="mb-3">👤 Edit Staff Details</h4>

            <form action="update_staff.php" method="POST">
                <input type="hidden" name="id" value="<?= $staff['id'] ?>">

                <div class="mb-3">
                    <label>Staff Name</label>
                    <input type="text" name="name" class="form-control"
                           value="<?= htmlspecialchars($staff['name']) ?>" required>
                </div>

                <div class="mb-3">
                    <label>Phone</label>
                    <input type="text" name="phone" class="form-control"
                           value="<?= $staff['phone'] ?>" required>
                </div>

                <div class="mb-3">
                    <label>Role</label>
                    <select name="role" class="form-control">
                        <option <?= $staff['role']=="Waiter"?"selected":"" ?>>Waiter</option>
                        <option <?= $staff['role']=="Chef"?"selected":"" ?>>Chef</option>
                        <option <?= $staff['role']=="Manager"?"selected":"" ?>>Manager</option>
                    </select>
                </div>

                <div class="mb-3">
                    <label>Full Address</label>
                    <textarea name="address" class="form-control" rows="3"><?= htmlspecialchars($staff['address']) ?></textarea>
                </div>

                <button class="btn btn-success">Update Staff</button>
                <a href="staff_list.php" class="btn btn-secondary">Back</a>
            </form>
        </div>

    </div>
</div>

<?php include("layout/footer.php"); ?>
