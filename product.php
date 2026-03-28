<?php
session_start();
include 'db.php';

$id = $_GET['id'];
$result = $conn->query("SELECT * FROM products WHERE id=$id");
$product = $result->fetch_assoc();
?>
<?php include "navbar.php"?>
<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<title><?php echo $product['name']; ?> - Glow Jewelry</title>
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
<style>
body { font-family: Arial, sans-serif; background-color: #f9f9f9; }
.card-img-top { max-height: 400px; object-fit: cover; }
</style>
</head>
<body>

<div class="container mt-5">
  <div class="row">
    <div class="col-md-6">
      <img src="images/<?php echo $product['image']; ?>" class="card-img-top">
    </div>
    <div class="col-md-6">
      <h2><?php echo $product['name']; ?></h2>
      <h4 class="text-muted"><?php echo $product['price']; ?> EGP</h4>
      <p>Lorem ipsum dolor sit amet, consectetur adipiscing elit. High-quality jewelry for every occasion.</p>
      <a href="add_to_cart.php?id=<?php echo $product['id']; ?>" class="btn btn-dark">Add to Cart</a>
      <a href="index.php" class="btn btn-secondary">Back to Shop</a>
    </div>
  </div>
</div>
<?php include "includes/footer.php"?>
<script src="js/script.js"></script>
</body>
</html>