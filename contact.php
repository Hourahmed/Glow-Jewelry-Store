<?php
session_start();
include 'db.php';

$success = "";
$error = "";

if($_SERVER["REQUEST_METHOD"] == "POST"){

  $name = trim($_POST['name']);
  $email = trim($_POST['email']);
  $message = trim($_POST['message']);

 
  if(empty($name) || empty($email) || empty($message)){
    $error = "All fields are required!";
  } elseif(!filter_var($email, FILTER_VALIDATE_EMAIL)){
    $error = "Invalid email format!";
  } else {

    
    $stmt = $conn->prepare("INSERT INTO messages (name, email, message) VALUES (?, ?, ?)");
    $stmt->bind_param("sss", $name, $email, $message);

    if($stmt->execute()){
      $success = "Message sent successfully!";
    } else {
      $error = "Something went wrong!";
    }

    $stmt->close();
  }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Contact Us - Glow Jewelry</title>
<link rel="stylesheet" href="css/style.css">
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">

<style>

  
body {
  background-color: #f8f9fa;
}

.form-box {
  background: white;
  padding: 30px;
  border-radius: 15px;
  box-shadow: 0 5px 20px rgba(0,0,0,0.1);
  color: black;
}

h2 {
  font-weight: bold;
}
</style>
</head>

<body>

<?php include 'navbar.php'; ?>

<div class="container mt-5">
  <h2 class="text-center mb-4">Contact Us</h2>

  <div class="row justify-content-center">
    <div class="col-md-6">

      <div class="form-box">

        
        <?php if($success): ?>
          <div class="alert alert-success"><?php echo $success; ?></div>
        <?php endif; ?>

       
        <?php if($error): ?>
          <div class="alert alert-danger"><?php echo $error; ?></div>
        <?php endif; ?>

        <form method="POST" class="">

          <div class="mb-3">
            <label class="form-label">Name</label>
            <input type="text" name="name" class="form-control " placeholder="Enter your name">
          </div>

          <div class="mb-3">
            <label class="form-label">Email</label>
            <input type="email" name="email" class="form-control" placeholder="Enter your email">
          </div>

          <div class="mb-3">
            <label class="form-label">Message</label>
            <textarea name="message" class="form-control" rows="4" placeholder="Write your message"></textarea>
          </div>

          <button type="submit" class="btn btn-dark w-100">
            Send Message
          </button>

        </form>

      </div>

    </div>
  </div>
</div>
<?php include "includes/footer.php"?>
<script src="js/script.js"></script>
</body>
</html>