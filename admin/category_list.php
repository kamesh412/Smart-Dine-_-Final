<?php
session_start();
if(!isset($_SESSION['admin'])){
    header("Location: login.php");
    exit;
}
include("../config/db.php");

$res = mysqli_query($conn,"SELECT * FROM category ORDER BY id DESC");
?>

<?php include("layout/header.php"); ?>
<?php include("layout/sidebar.php"); ?>

<div class="main">
<div class="content">

<h4>📁 Category List</h4>

<a href="add_category.php" class="btn btn-success mb-3">
➕ Add Category
</a>

<table class="table table-bordered bg-white">
<thead class="table-dark">
<tr>
<th>ID</th>
<th>Category Name</th>
<th width="200">Action</th>
</tr>
</thead>
<tbody>
<?php $i = 1; ?>
<?php while($row = mysqli_fetch_assoc($res)) { ?>
<tr>
    <td><?= $i++ ?></td>   <!-- ✅ SERIAL NUMBER -->
    <td><?= htmlspecialchars($row['category_name']) ?></td>
    <td>
        <a href="edit_category.php?id=<?= $row['id'] ?>"
           class="btn btn-warning btn-sm">Edit</a>

        <a href="delete_category.php?id=<?= $row['id'] ?>"
           onclick="return confirm('Delete this category?')"
           class="btn btn-danger btn-sm">Delete</a>
    </td>
</tr>
<?php } ?>
</tbody>

</table>

</div>
</div>

<?php include("layout/footer.php"); ?>
