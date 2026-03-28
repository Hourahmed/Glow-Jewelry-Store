<?php
session_start();
include 'db.php';

if(!isset($_SESSION['cart']) || !is_array($_SESSION['cart'])){
    $_SESSION['cart'] = [];
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<title>Cart - Glow Jewelry</title>
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
<style>
body { font-family: Arial,sans-serif; background:#f5f5f5; color:#333; }
.container { max-width: 1000px; }
.table-custom {
    background: #fff; border-radius: 10px; overflow:hidden;
    box-shadow: 0 5px 20px rgba(0,0,0,0.08);
}
.table-custom th { background:#343a40; color:#fff; text-align:center; }
.table-custom td { vertical-align:middle; text-align:center; }
.table-custom img { height:60px; object-fit:cover; border-radius:5px; transition: transform 0.3s; }
.table-custom img:hover { transform: scale(1.1); }
.btn-dark { background:#343a40; border:none; }
.btn-dark:hover { background:#23272b; }
.btn-success { background:#28a745; border:none; }
.btn-success:hover { background:#218838; }
.cart-actions { margin-top:20px; }
h2 { margin-bottom:30px; text-align:center; font-weight:700; color:#343a40; }


.fade-out {
    transition: opacity 0.5s ease, transform 0.5s ease;
    opacity: 0;
    transform: translateX(-50px);
}
</style>
</head>
<body>
<?php include "navbar.php"?>
<div class="container mt-5">
<h2>Your Shopping Cart</h2>

<?php if(count($_SESSION['cart']) > 0): ?>
<table class="table table-bordered table-custom" id="cart-table">
<thead>
<tr>
<th>Image</th>
<th>Product</th>
<th>Price</th>
<th>Quantity</th>
<th>Total</th>
<th>Remove</th>
</tr>
</thead>
<tbody>
<?php
$total = 0;
foreach($_SESSION['cart'] as $id => $item):
    if(is_array($item) && isset($item['price']) && isset($item['quantity'])):
        $item_total = $item['price'] * $item['quantity'];
        $total += $item_total;
?>
<tr data-id="<?php echo $id; ?>">
<td><img src="images/<?php echo htmlspecialchars($item['image']); ?>"></td>
<td><?php echo htmlspecialchars($item['name']); ?></td>
<td class="price"><?php echo $item['price']; ?></td>
<td>
<input type="number" class="form-control quantity" value="<?php echo $item['quantity']; ?>" min="1" style="width:70px; margin:auto;">
</td>
<td class="item-total"><?php echo $item_total; ?></td>
<td><button class="btn btn-sm btn-danger remove-btn">Remove</button></td>
</tr>
<?php 
    endif;
endforeach; 
?>
<tr>
<td colspan="4" class="text-end"><strong>Total</strong></td>
<td colspan="2" id="cart-total"><strong><?php echo $total; ?> EGP</strong></td>
</tr>
</tbody>
</table>

<div class="d-flex justify-content-between cart-actions">
<a href="checkout.php" class="btn btn-success">Proceed to Checkout</a>
<a href="index.php" class="btn btn-dark">Back to Shop</a>
</div>

<?php else: ?>
<p class="text-center">Your cart is empty.</p>
<div class="text-center mt-3">
<a href="index.php" class="btn btn-primary">Back to Shop</a>
</div>
<?php endif; ?>

</div>

<script>

document.querySelectorAll('.quantity').forEach(input => {
    input.addEventListener('change', function(){
        const row = this.closest('tr');
        const id = row.dataset.id;
        const qty = parseInt(this.value);

        fetch('update_cart.php', {
            method: 'POST',
            headers: {'Content-Type':'application/x-www-form-urlencoded'},
            body: `id=${id}&quantity=${qty}`
        })
        .then(response => response.json())
        .then(data => {
            row.querySelector('.item-total').textContent = data.item_total;
            document.getElementById('cart-total').textContent = data.total + ' EGP';
            
            row.classList.add('fade-out');
            setTimeout(()=>row.classList.remove('fade-out'),500);
        });
    });
});


document.querySelectorAll('.remove-btn').forEach(btn => {
    btn.addEventListener('click', function(){
        if(!confirm('Are you sure?')) return;
        const row = this.closest('tr');
        const id = row.dataset.id;

        fetch('remove_cart.php', {
            method: 'POST',
            headers: {'Content-Type':'application/x-www-form-urlencoded'},
            body: `id=${id}`
        })
        .then(() => {
            row.classList.add('fade-out');
            setTimeout(()=>row.remove(),500);
        });
    });
});
</script>
<?php include "includes/footer.php"?>
<script src="js/script.js"></script>
</body>
</html>