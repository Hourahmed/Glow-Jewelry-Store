<?php
session_start();
include 'db.php';
?>

<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<title>Checkout - Glow Jewelry</title>
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body>

<div class="container mt-5">
<h2>Checkout</h2>
<p>Please fill your details to confirm your order.</p>

<form method="post" action="confirm.php">
  <div class="mb-3">
    <label>Name</label>
    <input type="text" name="name" class="form-control" required>
  </div>
  <div class="mb-3">
    <label>Address</label>
    <input type="text" name="address" class="form-control" required>
  </div>
  <div class="mb-3">
    <label>Phone</label>
    <input type="text" name="phone" class="form-control" required>
  </div>
  <button type="submit" class="btn btn-success">Confirm Order</button>
</form>

<a href="cart.php" class="btn btn-secondary mt-3">Back to Cart</a>
</div>
<script src="js/script.js"></script>
</body>
</html>