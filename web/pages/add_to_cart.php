<?php
session_start();
include("../includes/db.php");

if (!isset($_SESSION['user_id'])) {
    echo "<script>alert('Please login first!'); window.location.href='login.php';</script>";
    exit;
}

$user_id = $_SESSION['user_id'];
$pro_id  = (int)$_POST['pro_id'];
$qty     = (int)$_POST['quantity'];

$check = mysqli_query($conn, "select * from cart where user_id=$user_id and pro_id=$pro_id");

if (mysqli_num_rows($check) > 0) {
    mysqli_query($conn, "update cart set quantity = quantity + $qty where user_id=$user_id and pro_id=$pro_id");
} else {
    $p = mysqli_fetch_assoc(mysqli_query($conn, "select selling_price from product where pro_id=$pro_id"));
    $price = $p['selling_price'];

    mysqli_query($conn, "insert into cart(user_id, pro_id, quantity, price) values($user_id, $pro_id, $qty, $price)");
}

header("Location: cart.php");
exit;
?>
