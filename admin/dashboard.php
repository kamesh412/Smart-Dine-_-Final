<?php
session_start();
// if(!isset($_SESSION['admin'])){
//     header("Location: login.php");
// }
?>
<?php
include("../config/db.php");

$totalOrders = mysqli_num_rows(mysqli_query($conn,"SELECT id FROM orders"));
$pendingOrders = mysqli_num_rows(mysqli_query($conn,"SELECT id FROM orders WHERE status='Pending'"));
$servedOrders = mysqli_num_rows(mysqli_query($conn,"SELECT id FROM orders WHERE status='Served'"));
$totalStaff = mysqli_num_rows(
    mysqli_query($conn,"SELECT id FROM staff")
);

$revenueQ = mysqli_query($conn,"SELECT SUM(total) as revenue FROM orders WHERE status='Served'");
$revenue = mysqli_fetch_assoc($revenueQ)['revenue'] ?? 0;
?>

<?php include("layout/header.php"); ?>
<?php include("layout/sidebar.php"); ?>

<div class="main">

  <div class="topbar d-flex justify-content-between align-items-center">
    <h5 class="mb-0">Dashboard</h5>

    <div>
        <?php if(isset($_SESSION['admin'])): ?>
            <span class="me-3">
                <i class="fas fa-user-circle"></i> Admin
            </span>
            <a href="logout.php" class="btn btn-outline-danger btn-sm">
                Logout
            </a>
        <?php else: ?>
            <a href="login.php" class="btn btn-outline-primary btn-sm me-2">
                Login
            </a>
            <a href="register.php" class="btn btn-outline-success btn-sm">
                Register
            </a>
        <?php endif; ?>
    </div>
</div>


    <div class="content">
        <h4>Dashboard Overview</h4>
        <p class="text-muted">Welcome back, Admin</p>

       <div class="row g-4 mt-2">

    <div class="col-md-3">
        <div class="stat-card">
            <div>
                <span>Total Orders</span>
                <h3><?= $totalOrders ?></h3>
            </div>
            <div class="stat-icon bg-blue">
                <i class="fas fa-receipt"></i>
            </div>
        </div>
    </div>

    <div class="col-md-3">
        <div class="stat-card">
            <div>
                <span>Served Orders</span>
                <h3><?= $servedOrders ?></h3>
            </div>
            <div class="stat-icon bg-green">
                <i class="fas fa-check"></i>
            </div>
        </div>
    </div>

    <div class="col-md-3">
        <div class="stat-card">
            <div>
                <span>Pending Orders</span>
                <h3><?= $pendingOrders ?></h3>
            </div>
            <div class="stat-icon bg-orange">
                <i class="fas fa-clock"></i>
            </div>
        </div>
    </div>

    <div class="col-md-3">
        <div class="stat-card">
            <div>
                <span>Total Revenue</span>
                <h3>₹<?= $revenue ?></h3>
            </div>
            <div class="stat-icon bg-purple">
                <i class="fas fa-wallet"></i>
            </div>
        </div>
    </div>
<div class="col-md-3">
    <div class="stat-card">
        <div>
            <span>Total Staff</span>
            <h3><?= $totalStaff ?></h3>
        </div>
        <div class="stat-icon bg-dark">
            <i class="fas fa-users"></i>
        </div>
    </div>
</div>

</div>

    </div>

</div>

<?php include("layout/footer.php"); ?>

<script>
setInterval(()=>{
 fetch("check_new_orders.php")
 .then(res=>res.text())
 .then(data=>{
   if(data=="1"){
     alert("🔔 New Order Received!");
   }
 })
},5000);
</script>
