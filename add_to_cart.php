<?php
session_start();
include 'db.php';

if(isset($_GET['id'])){
    $id = intval($_GET['id']); 

    
    $res = $conn->query("SELECT * FROM products WHERE id=$id");
    if($res && $res->num_rows > 0){
        $product = $res->fetch_assoc();

        
        if(!isset($_SESSION['cart']) || !is_array($_SESSION['cart'])){
            $_SESSION['cart'] = [];
        }

        
        if(isset($_SESSION['cart'][$id])){
            $_SESSION['cart'][$id]['quantity'] += 1;
        } else {
            $_SESSION['cart'][$id] = [
                'name' => $product['name'],
                'price' => $product['price'],
                'image' => $product['image'],
                'quantity' => 1
            ];
        }
    }
}

header("Location: cart.php");
exit();

