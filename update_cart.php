<?php
session_start();
$id = intval($_POST['id']);
$qty = intval($_POST['quantity']);

if(isset($_SESSION['cart'][$id])){
    $_SESSION['cart'][$id]['quantity'] = $qty;
}


$total = 0;
foreach($_SESSION['cart'] as $item){
    $total += $item['price'] * $item['quantity'];
}

$item_total = $_SESSION['cart'][$id]['price'] * $_SESSION['cart'][$id]['quantity'];

echo json_encode([
    'item_total' => $item_total . ' EGP',
    'total' => $total
]);
?>