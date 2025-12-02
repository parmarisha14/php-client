<?php
include("../includes/db.php");

$order_id = $_GET['order_id'] ?? 0;

$query = mysqli_query($conn, "select * from orders where order_id = $order_id limit 1");
$order = mysqli_fetch_assoc($query);

if (!$order) {
    die("Invalid order ID");
}

if ($order['status'] != 'Confirmed') {
    header("Location: order_pending.php?order_id=$order_id");
    exit;
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <title>Thank You</title>
  <link rel="stylesheet" href="../Assets/css/bootstrap.min.css">
  <link rel="stylesheet" href="../Assets/css/thankyou.css">
</head>
<body>
  <div class="thankyou-box">
    <h3>🎉 Thank You!</h3>
    <p>Your order <strong>#<?= $order_id; ?></strong> has been confirmed by admin.</p>
    <p>We’re preparing your delivery 🚚</p>
    <a href="index.php" class="btn btn-success mt-3">Continue Shopping</a>
  </div>
</body>
</html>
