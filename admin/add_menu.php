<?php
session_start();
if (!isset($_SESSION['admin'])) {
    header("Location: login.php");
    exit;
}

include("../config/db.php");
$categories = mysqli_query($conn, "SELECT * FROM category");

include("layout/header.php");
include("layout/sidebar.php");
?>

<div class="main">

    <div class="topbar d-flex justify-content-between align-items-center">
        <h5 class="mb-0">Add Menu Item</h5>
        <a href="dashboard.php" class="btn btn-secondary btn-sm">Back</a>
    </div>

    <div class="content">

        <form action="save_menu.php" method="POST" enctype="multipart/form-data" class="mt-3" style="max-width:600px;">

            <div class="mb-3">
                <label class="form-label">Category</label>
                <select name="category_id" class="form-select" required>
                    <option value="">-- Select Category --</option>
                    <?php while($row = mysqli_fetch_assoc($categories)) { ?>
                        <option value="<?= $row['id'] ?>">
                            <?= $row['category_name'] ?>
                        </option>
                    <?php } ?>
                </select>
            </div>

            <div class="mb-3">
                <label class="form-label">Food Name</label>
                <input type="text" name="food_name" class="form-control" required>
            </div>

            <div class="mb-3">
                <label class="form-label">Price (₹)</label>
                <input type="number" name="price" class="form-control" required>
            </div>

            <div class="mb-3">
                <label class="form-label">Food Image</label>
                <input type="file" name="image" class="form-control">
            </div>

            <button class="btn btn-success">Save Menu</button>
            <a href="menu_list.php" class="btn btn-outline-secondary">Menu List</a>

        </form>

    </div>
</div>

<?php include("layout/footer.php"); ?>
