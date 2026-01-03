<?php
session_start();
if (!isset($_SESSION['admin'])) {
    header("Location: dashboard.php");
    exit;
}

include("layout/header.php");
include("layout/sidebar.php");
?>

<div class="main">
<div class="topbar"><h5>Add Staff</h5></div>

<div class="content">

<form action="save_staff.php" method="POST" class="card p-4 shadow-sm">
    <div class="mb-3">
        <label>Name</label>
        <input name="name" class="form-control" required>
    </div>

    <div class="mb-3">
        <label>Phone</label>
        <input name="phone" class="form-control" required>
    </div>

    <div class="mb-3">
        <label>Role</label>
        <select name="role" class="form-control">
            <option>Waiter</option>
            <option>Chef</option>
            <option>Manager</option>
        </select>
    </div>

    <div class="mb-3">
        <label>Address</label>
        <textarea name="address" class="form-control"></textarea>
    </div>

    <button class="btn btn-success">Save Staff</button>
    <a href="staff_list.php" class="btn btn-secondary">Back</a>
</form>

</div>
</div>

<?php include("layout/footer.php"); ?>
