<?php
session_start();
include 'db.php';
?>

<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>About Us - Glow Jewelry</title>

<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/lightbox2/2.11.4/css/lightbox.min.css" />

<style>
body { background-color: #f8f9fa; font-family: Arial, sans-serif; }

.hero-about {
  background: url('images/about-hero.jpg') center/cover no-repeat;
  height: 350px;
  display: flex;
  align-items: center;
  justify-content: center;
  color: white;
  text-shadow: 2px 2px 5px rgba(0,0,0,0.7);
}

section { padding: 50px 0; }

.card-custom {
  border: none;
  border-radius: 15px;
  overflow: hidden;
  box-shadow: 0 5px 20px rgba(0,0,0,0.1);
  transition: transform 0.3s;
}

.card-custom:hover { transform: translateY(-5px); }

.product-img {
  width: 100%;
  height: 200px;
  object-fit: cover;
  border-radius: 15px;
}
</style>
</head>

<body>

<?php include 'navbar.php'; ?>

<!-- Hero -->
<div class="hero-about mb-1">
  <h1 class="display-4 text-center text ">About Glow Jewelry</h1>
</div>

<!-- Our Story -->
<section class="container">
  <div class="row align-items-center">
    <div class="col-md-6">
      <img src="images/about1.jpg" class="img-fluid rounded" alt="Our Story">
    </div>
    <div class="col-md-6">
      <h2>Our Story</h2>
      <p>Glow Jewelry was founded with a vision to create timeless pieces that shine with elegance. We focus on quality, craftsmanship, and designs that celebrate individuality. Our mission is to make every customer feel special with jewelry that tells their story.</p>
    </div>
  </div>
</section>

<!-- Jewelry Gallery -->
<section class="container mt-5">
  <h2 class="text-center mb-4">Our Jewelry Collection</h2>
  <div class="row">
    <?php
    $result = $conn->query("SELECT * FROM products");
    while($row = $result->fetch_assoc()):
    ?>
      <div class="col-md-3 mb-4">
        <div class="card card-custom p-2 text-center">
          <a href="images/<?php echo $row['image']; ?>" data-lightbox="jewelry" data-title="<?php echo $row['name']; ?> - <?php echo $row['price']; ?> EGP">
            <img src="images/<?php echo $row['image']; ?>" class="product-img" alt="<?php echo $row['name']; ?>">
          </a>
          <h5 class="mt-2"><?php echo $row['name']; ?></h5>
          <p class=""><?php echo $row['price']; ?> EGP</p>
        </div>
      </div>
    <?php endwhile; ?>
  </div>
</section>
<?php include "includes/footer.php"?>

<script src="https://cdnjs.cloudflare.com/ajax/libs/lightbox2/2.11.4/js/lightbox.min.js"></script>
<script src="js/script.js"></script>
</body>
</html>