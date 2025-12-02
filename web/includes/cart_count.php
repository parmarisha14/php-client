<?php
session_start();
include("../includes/db.php");

if (!isset($_SESSION['user_id'])) {
    echo 0;
    exit;
}

$user_id = $_SESSION['user_id'];

$res = mysqli_query($conn, 
    "select sum(quantity) as total from cart where user_id=$user_id"
);

$data = mysqli_fetch_assoc($res);

echo $data['total'] ?? 0;
?>
