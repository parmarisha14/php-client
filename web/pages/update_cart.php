<?php
session_start();
include("../includes/db.php");

if (!isset($_SESSION['user_id'])) {
    exit("User not logged in");
}

$user_id = $_SESSION['user_id'];
$cart_id = (int)$_POST['cart_id'];
$quantity = (int)$_POST['quantity'];

if ($quantity <= 0) {
    mysqli_query($conn, "delete from cart where cart_id='$cart_id' and user_id='$user_id'");
} else {
    mysqli_query($conn, "update cart set quantity='$quantity' where cart_id='$cart_id' and user_id='$user_id'");
}

echo "success";
?>
