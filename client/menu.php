<?php
session_start();
include("../config/db.php");

$table = $_GET['table'] ?? 1;

/* FETCH CATEGORIES (ADMIN + CLIENT SAME) */
$catRes = mysqli_query($conn,"SELECT * FROM category ORDER BY category_name");

/* FETCH MENU ITEMS */
$itemRes = mysqli_query($conn,"
    SELECT m.*
    FROM menu m
    ORDER BY m.id DESC
");
?>
<!DOCTYPE html>
<html>
<head>
<title>Smartdine</title>
<meta name="viewport" content="width=device-width, initial-scale=1">
<link rel="stylesheet" href="style.css">

<style>
body{
    padding-bottom:90px;
}
.cart-bar{
    position:fixed;
    bottom:0;
    left:0;
    width:100%;
    background:#ffe8dc;
    border-top:1px solid #ff6b2c;
    padding:12px 16px;
    display:flex;
    justify-content:space-between;
    align-items:center;
    z-index:9999;
}
.view-cart-btn{
    background:#ff6b2c;
    color:#fff;
    padding:8px 14px;
    border-radius:8px;
    text-decoration:none;
    font-weight:600;
}
</style>
</head>

<body>

<!-- HEADER -->
<div class="menu-header">
    <img src="smartdine-logo.png" class="menu-logo">
    <span class="menu-title">Smartdine</span>
    <button id="openGroupOrder" class="pill">👥 Group Order</button>
</div>

<!-- SEARCH -->
<div class="search-wrap">
    <input type="text" placeholder="Search item">
</div>

<!-- CATEGORIES -->
<div class="icon-category-wrap">
<?php 
$first = true;
while($cat = mysqli_fetch_assoc($catRes)) { ?>
    <div class="icon-cat <?= $first?'active':'' ?>"
         data-cat="<?= $cat['id'] ?>">
        <div class="icon-box">🍽</div>
        <small><?= htmlspecialchars($cat['category_name']) ?></small>
    </div>
<?php $first=false; } ?>
</div>

<!-- ITEMS -->
<div class="items">
<?php while($it = mysqli_fetch_assoc($itemRes)) { ?>
<div class="item" data-cat="<?= $it['category_id'] ?>">
    <div>
        <span class="veg"></span>
        <div class="name"><?= htmlspecialchars($it['food_name']) ?></div>
        <div class="price">₹ <?= number_format($it['price'],2) ?></div>
    </div>
    <button class="add-btn"
        data-id="<?= $it['id'] ?>"
        data-name="<?= htmlspecialchars($it['food_name']) ?>"
        data-price="<?= $it['price'] ?>">
        + Add
    </button>
</div>
<?php } ?>
</div>

<!-- CART BAR -->
<div id="cartBar" class="cart-bar" style="display:none">
    <span id="cartCount">0 Items in cart</span>
    <a href="cart.php?table=<?= $table ?>" class="view-cart-btn">
        View Cart
    </a>
</div>

<!-- GROUP ORDER -->
<div id="groupOrderOverlay" class="group-overlay">
    <div class="group-popup">
        <div class="close-btn" id="closeGroupOrder">×</div>
        <h2>Order together with friends</h2>
        <p>One bill, easy ordering</p>
        <button class="group-btn">Invite & Create Group</button>
    </div>
</div>

<!-- JS -->
<script>
/* ADD TO CART */
document.querySelectorAll(".add-btn").forEach(btn=>{
    btn.onclick=function(){
        fetch("add_to_cart.php",{
            method:"POST",
            headers:{'Content-Type':'application/x-www-form-urlencoded'},
            body:`id=${this.dataset.id}&name=${encodeURIComponent(this.dataset.name)}&price=${this.dataset.price}`
        })
        .then(res=>res.json())
        .then(data=>{
            document.getElementById("cartBar").style.display="flex";
            document.getElementById("cartCount").innerText =
                data.totalQty+" Items in cart";
        });
    }
});

/* CATEGORY FILTER */
document.querySelectorAll(".icon-cat").forEach(cat=>{
    cat.onclick=()=>{
        document.querySelectorAll(".icon-cat")
          .forEach(c=>c.classList.remove("active"));
        cat.classList.add("active");

        let selected = cat.dataset.cat;
        document.querySelectorAll(".item").forEach(i=>{
            i.style.display =
              i.dataset.cat === selected ? "flex" : "none";
        });
    }
});

/* DEFAULT CATEGORY */
let firstCat =
 document.querySelector(".icon-cat.active").dataset.cat;

document.querySelectorAll(".item").forEach(i=>{
    i.style.display =
      i.dataset.cat === firstCat ? "flex" : "none";
});

/* GROUP ORDER */
openGroupOrder.onclick=()=>groupOrderOverlay.style.display="flex";
closeGroupOrder.onclick=()=>groupOrderOverlay.style.display="none";
groupOrderOverlay.onclick=e=>{
    if(e.target===groupOrderOverlay)
        groupOrderOverlay.style.display="none";
}
</script>

<?php include("layout/footer.php"); ?>
</body>
</html>
