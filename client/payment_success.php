<!DOCTYPE html>
<html>
<head>
<title>Payment Success</title>
<link rel="stylesheet" href="style.css">
</head>
<body>

<div class="success-page">
    <h2>✅ Payment Successful</h2>
    <p>Amount Paid: ₹ <?= $_GET['amount'] ?></p>
    <p>Thank you for dining with Smartdine 🍽</p>

    <a href="index.php" class="order-btn">Go Home</a>
</div>

</body>
</html>
