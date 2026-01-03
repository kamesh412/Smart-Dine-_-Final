<?php
session_start();
if (!isset($_SESSION['admin'])) {
    header("Location: login.php");
}
include("layout/header.php");
include("layout/sidebar.php");
?>

<div style="margin-left:240px; padding:20px;">
    <h3>Add Food Category</h3>

    <form action="save_category.php" method="POST">
        <div class="mb-3">
            <label>Category Name</label>
            <input type="text" name="category_name" class="form-control" required>
        </div>

        <button class="btn btn-success">Save</button>
    </form>
</div>

<?php include("layout/footer.php"); ?>
