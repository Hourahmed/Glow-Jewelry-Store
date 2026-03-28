<?php
session_start();

// مسح الكارت بعد التأكيد
unset($_SESSION['cart']);
?>

<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<title>Order Confirmed</title>
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body>
<div class="container mt-5 text-center">
<h2>Thank you! Your order has been received ✅</h2>
<a href="index.php" class="btn btn-primary mt-3">Back to Shop</a>
</div>
</body>
</html>