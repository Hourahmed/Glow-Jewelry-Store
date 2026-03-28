<?php
session_start();
include 'db.php';
?>

<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<title>Products - Glow Jewelry</title>
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">

<style>
body {
  background-color: #f8f9fa;
}

.card {
  border: none;
  border-radius: 15px;
  overflow: hidden;
  transition: 0.3s;
}

.card:hover {
  transform: translateY(-5px);
}

.card img {
  height: 250px;
  object-fit: cover;
}
</style>
</head>

<body>

<?php include 'navbar.php'; ?>

<div class="container mt-5">
  <h2 class="text-center mb-4">All Products</h2>
  <div class="row">

  <?php
  $result = $conn->query("SELECT * FROM products");

  while($row = $result->fetch_assoc()):
  ?>

    <div class="col-md-4 mb-4">
      <div class="card shadow-sm">
        <img src="images/<?php echo $row['image']; ?>">

        <div class="card-body text-center">
          <h5><?php echo $row['name']; ?></h5>
          <p><?php echo $row['price']; ?> EGP</p>

          <a href="product.php?id=<?php echo $row['id']; ?>" class="btn btn-dark btn-sm">
            View
          </a>
        </div>
      </div>
    </div>

  <?php endwhile; ?>

  </div>
</div>
<?php include "includes/footer.php"?>
<script src="js/script.js"></script>
</body>
</html>