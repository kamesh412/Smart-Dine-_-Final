<?php
session_start();
if (!isset($_SESSION['admin'])) {
    header("Location: login.php");
    exit;
}
include("../config/db.php");

$menus = mysqli_query($conn, "
    SELECT m.*, c.category_name 
    FROM menu m 
    JOIN category c ON m.category_id = c.id
    ORDER BY m.id DESC
");

include("layout/header.php");
include("layout/sidebar.php");
?>

<div class="main">

    <div class="topbar d-flex justify-content-between align-items-center">
        <h5 class="mb-0">Menu List</h5>
        <a href="add_menu.php" class="btn btn-success btn-sm">
            <i class="fas fa-plus"></i> Add Menu
        </a>
    </div>

    <div class="content">

        <table class="table table-bordered table-striped">
            <thead class="table-dark">
                <tr>
                    <th>ID</th>
                    <th>Food Name</th>
                    <th>Category</th>
                    <th>Price (₹)</th>
                    <th>Action</th>
                </tr>
            </thead>
           <tbody>
<?php $i = 1; ?>
<?php while($row = mysqli_fetch_assoc($menus)) { ?>
<tr>
    <td><?= $i++ ?></td>   <!-- ✅ SERIAL NUMBER -->
    <td><?= htmlspecialchars($row['food_name']) ?></td>
    <td><?= htmlspecialchars($row['category_name']) ?></td>
    <td>₹ <?= number_format($row['price'],2) ?></td>
    <td>
        <a href="edit_menu.php?id=<?= $row['id'] ?>"
           class="btn btn-warning btn-sm">Edit</a>

        <a href="delete_menu.php?id=<?= $row['id'] ?>"
           onclick="return confirm('Delete this item?')"
           class="btn btn-danger btn-sm">Delete</a>
    </td>
</tr>
<?php } ?>
</tbody>

        </table>

    </div>
</div>

<?php include("layout/footer.php"); ?>
