<!DOCTYPE html>
<html>
<head>
<title>Smartdine</title>
<meta name="viewport" content="width=device-width, initial-scale=1">

<link rel="stylesheet" href="style.css">
</head>

<body class="welcome-bg">

<div class="welcome-box">
    <img src="smartdine-logo.png" class="welcome-logo" style="width:140px;height:auto;">

    <h2>Smartdine</h2>

    <a href="menu.php?table=<?= $_GET['table'] ?? 1 ?>" class="order-btn">
        Order Now →
    </a>
</div>

</body>
</html>
