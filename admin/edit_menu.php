<?php
session_start();
if (!isset($_SESSION['admin'])) {
    header("Location: login.php");
    exit;
}

include("../config/db.php");

$id = $_GET['id'] ?? 0;

$menu = mysqli_fetch_assoc(
    mysqli_query($conn, "SELECT * FROM menu WHERE id=$id")
);

$categories = mysqli_query($conn, "SELECT * FROM category");

include("layout/header.php");
include("layout/sidebar.php");
?>

<div class="main">

    <div class="topbar d-flex justify-content-between align-items-center">
        <h5 class="mb-0">Edit Menu Item</h5>
        <a href="menu_list.php" class="btn btn-secondary btn-sm">Back</a>
    </div>

    <div class="content">

        <form action="update_menu.php" method="POST" style="max-width:600px;">
            <input type="hidden" name="id" value="<?= $menu['id'] ?>">

            <div class="mb-3">
                <label class="form-label">Food Name</label>
                <input type="text"
                       name="food_name"
                       class="form-control"
                       value="<?= $menu['food_name'] ?>"
                       required>
            </div>

            <div class="mb-3">
                <label class="form-label">Category</label>
                <select name="category_id" class="form-select">
                    <?php while($c = mysqli_fetch_assoc($categories)) { ?>
                        <option value="<?= $c['id'] ?>"
                            <?= $menu['category_id']==$c['id'] ? 'selected' : '' ?>>
                            <?= $c['category_name'] ?>
                        </option>
                    <?php } ?>
                </select>
            </div>

            <div class="mb-3">
                <label class="form-label">Price (₹)</label>
                <input type="number"
                       name="price"
                       class="form-control"
                       value="<?= $menu['price'] ?>"
                       required>
            </div>

            <button class="btn btn-success">
                <i class="fas fa-save"></i> Update Menu
            </button>

            <a href="menu_list.php" class="btn btn-outline-secondary ms-2">
                Cancel
            </a>
        </form>

    </div>
</div>

<?php include("layout/footer.php"); ?>
