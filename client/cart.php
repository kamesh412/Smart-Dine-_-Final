<?php
session_start();
$cart = $_SESSION['cart'] ?? [];
$total = 0;
?>
<!DOCTYPE html>
<html>
<head>
<meta charset="UTF-8">
<title>Your Order Summary</title>
<link rel="stylesheet" href="style.css">
</head>
<body>

<div class="cart-page">

    <h2 class="cart-title">Your Order Summary</h2>

    <?php if(empty($cart)): ?>
        <!-- EMPTY CART UI -->
        <div class="empty-cart">
            <img src="empty-cart.png" alt="Empty Cart">
            <h3>Cart is empty</h3>
            <p>Add items from the menu to place your order.</p>
            <a href="menu.php" class="order-btn">Go to Menu</a>
        </div>

    <?php else: ?>

        <?php foreach($cart as $id=>$c):
            $itemTotal = $c['price'] * $c['qty'];
            $total += $itemTotal;
        ?>
        <div class="cart-item">
            <div>
                <span class="veg"></span>
                <strong><?= htmlspecialchars($c['name']) ?></strong>
                <div class="price">₹ <?= number_format($itemTotal,2) ?></div>
            </div>

            <div class="qty-box">
                <button onclick="updateQty('<?= $id ?>','dec')">−</button>
                <span><?= $c['qty'] ?></span>
                <button onclick="updateQty('<?= $id ?>','inc')">+</button>
            </div>
        </div>
        <?php endforeach; ?>

        <input class="order-note" type="text"
               placeholder="Enter a note for the entire order">

    <?php endif; ?>

</div>

<?php if(!empty($cart)): ?>
<!-- BOTTOM BAR -->
<div class="cart-bottom">
    <div>
        <strong>₹ <?= number_format($total,2) ?></strong><br>
        <small>SUBTOTAL</small>
    </div>

    <form action="place_order.php" method="POST">
        <input type="hidden" name="total" value="<?= $total ?>">
        <button type="submit" class="place-btn">Place Order</button>
    </form>
</div>
<?php endif; ?>

<script>
function updateQty(id,type){
    fetch('update_qty.php',{
        method:'POST',
        headers:{'Content-Type':'application/x-www-form-urlencoded'},
        body:`id=${id}&type=${type}`
    }).then(()=>location.reload());
}
</script>

</body>
</html>
