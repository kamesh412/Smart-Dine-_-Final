<?php if(isset($_SESSION['admin'])): ?>

<div class="sidebar p-3 bg-light">


<div class="sidebar">
    <div class="logo">Smartdine</div>
    <hr>

    <a href="dashboard.php" class="active">
        <i class="fas fa-chart-line"></i>
        <span>Dashboard</span>
    </a>

    <a href="orders.php">
        <i class="fas fa-receipt"></i>
        <span>Orders</span>
    </a>

    <a href="add_category.php">
        <i class="fas fa-folder-plus"></i>
        <span>Add Category</span>
    </a>
<a href="category_list.php">📁 Category List</a>
    <a href="add_menu.php">
        <i class="fas fa-hamburger"></i>
        <span>Add Menu</span>
    </a>

    <a href="menu_list.php">
        <i class="fas fa-list"></i>
        <span>Menu List</span>
    </a>

    <a href="add_table.php">
        <i class="fas fa-qrcode"></i>
        <span>Tables / QR</span>
    <a href="staff_list.php">
  <i class="fas fa-users"></i>
  <span>Staff</span>
</a>



    <a href="logout.php" class="text-danger">
        <i class="fas fa-sign-out-alt"></i>
        <span>Logout</span>
    </a>
    
</div>

</div>

<?php endif; ?>
