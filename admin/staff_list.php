<?php
session_start();
if (!isset($_SESSION['admin'])) {
    header("Location: dashboard.php");
    exit;
}
include("../config/db.php");

$res = mysqli_query($conn, "SELECT * FROM staff ORDER BY id DESC");

include("layout/header.php");
include("layout/sidebar.php");
?>

<div class="main">

<div class="topbar d-flex justify-content-between align-items-center">
    <h5 class="mb-0">Staff Management</h5>
</div>

<div class="content">

<div class="d-flex justify-content-between mb-3">
    <h4>👥 Staff List</h4>
    <a href="add_staff.php" class="btn btn-success">+ Add Staff</a>
</div>

<div class="card shadow-sm">
<div class="card-body">

<table class="table table-bordered align-middle">
<thead class="table-dark">
<tr>
    <th>#</th>
    <th>Name</th>
    <th>Phone</th>
    <th>Role</th>
    <th>Address</th>
    <th width="140">Action</th>
</tr>
</thead>
<tbody>

<?php while($row = mysqli_fetch_assoc($res)): ?>
<tr>
    <td><?= $row['id'] ?></td>
    <td><?= $row['name'] ?></td>
    <td><?= $row['phone'] ?></td>
    <td><?= $row['role'] ?></td>
    <td><?= $row['address'] ?></td>
    <td>
        <a href="edit_staff.php?id=<?= $row['id'] ?>" class="btn btn-warning btn-sm">Edit</a>
        <a href="delete_staff.php?id=<?= $row['id'] ?>"
           onclick="return confirm('Delete staff?')"
           class="btn btn-danger btn-sm">Delete</a>
    </td>
</tr>
<?php endwhile; ?>

</tbody>
</table>

</div>
</div>

</div>
</div>

<?php include("layout/footer.php"); ?>
