<?php
session_start();
include 'db.php';
?>

<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Glow Jewelry</title>
<link rel="stylesheet" href="css/style.css">
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
<link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css" rel="stylesheet">


<style>
body {
    background-color: #f9f9f9;
    color: #333;
    transition: 0.3s;
}

body.dark-mode {
    background-color: #121212;
    color: #fff;
}

body.dark-mode .card {
    background-color: #1e1e1e;
   color: wheat;
}

body.dark-mode .navbar {
    background-color: #000 !important;
}

body.dark-mode .footer {
    background-color: #000;
}

body {
  font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
  background-color: #f8f9fa;
}

.navbar {
  box-shadow: 0 4px 10px rgba(0,0,0,0.1);
}

.navbar-brand {
  font-size: 1.5rem;
  letter-spacing: 1px;
}

.hero {
  background: linear-gradient(rgba(0,0,0,0.5), rgba(0,0,0,0.5)), url('images/hero.jpg') center/cover no-repeat;
  height: 420px;
  display: flex;
  flex-direction: column;
  align-items: center;
  justify-content: center;
  color: white;
  text-align: center;
}

.hero h1 {
  font-weight: bold;
}

.card {
  border: none;
  border-radius: 15px;
  overflow: hidden;
  transition: all 0.3s ease;
  box-shadow: 0 4px 10px rgba(0,0,0,0.05);
}

.card:hover {
  transform: translateY(-8px);
  box-shadow: 0 10px 25px rgba(0,0,0,0.15);
}

.card img {
  height: 250px;
  object-fit: cover;
}

.price {
  font-size: 1.1rem;
  font-weight: 600;

}

.btn-cart {
  border-radius: 30px;
  padding: 6px 16px;
}

.footer {
  background-color: #111;
  color: #ccc;
  padding: 30px 0;
  text-align: center;
  margin-top: 60px;
}

.footer a {
  color: #fff;
  margin: 0 10px;
  text-decoration: none;
}

.footer a:hover {
  color: gold;
}
</style>
</head>

<body>


<?php
include "navbar.php"?>


<div class="hero mb-5">
  <h1 class="display-5">Shine Bright with Elegance</h1>
  <p class="lead">Discover jewelry that defines your style</p>
</div>

<div class="container">
  <h2 class="mb-4 text-center">Featured Products</h2>
  <div class="row">

    <?php
    $result = $conn->query("SELECT * FROM products");
    while($row = $result->fetch_assoc()):
    ?>

    <div class="col-md-4 mb-4">
      <div class="card">
        <img src="images/<?php echo $row['image']; ?>" class="card-img-top">

        <div class="card-body text-center">
          <h5 class="fw-semibold"><?php echo $row['name']; ?></h5>

          <p class="price "><?php echo $row['price']; ?> EGP</p>

          <a href="product.php?id=<?php echo $row['id']; ?>" class="btn btn-dark btn-sm rounded-pill px-3">
            View Product
          </a>
        </div>
      </div>
    </div>

    <?php endwhile; ?>

  </div>
</div>
<script>window.addEventListener('load', () => { document.body.classList.add('loaded'); });
</script>
<!-- Footer -->
<?php include "includes/footer.php"?>

<script src="js/script.js"></script>
</body>
</html>
