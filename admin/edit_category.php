<?php
session_start();
if(!isset($_SESSION['admin'])){
    header("Location: login.php");
    exit;
}
include("../config/db.php");

$id = intval($_GET['id']);
$cat = mysqli_fetch_assoc(
    mysqli_query($conn,"SELECT * FROM category WHERE id=$id")
);
?>

<?php include("layout/header.php"); ?>
<?php include("layout/sidebar.php"); ?>

<div class="main">
<div class="content">

<h4>✏️ Edit Category</h4>

<form action="update_category.php" method="POST" class="card p-4 w-50">
<input type="hidden" name="id" value="<?= $cat['id'] ?>">

<div class="mb-3">
<label>Category Name</label>
<input type="text" name="category_name"
 class="form-control"
 value="<?= htmlspecialchars($cat['category_name']) ?>"
 required>
</div>

<button class="btn btn-success">Update</button>
<a href="category_list.php" class="btn btn-secondary">Back</a>

</form>

</div>
</div>

<?php include("layout/footer.php"); ?>
