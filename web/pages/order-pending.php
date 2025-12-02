<?php
include("../includes/db.php");

$order_id = $_GET['order_id'] ?? 0;


$query = mysqli_query($conn, "select * from orders where order_id = $order_id limit 1");
$order = mysqli_fetch_assoc($query);
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <title>Order Pending</title>
  <link rel="stylesheet" href="../Assets/css/bootstrap.min.css">
    <link rel="stylesheet" href="../Assets/css/orderpending.css">
</head>
<body>
  <div class="pending-box">
    <h3>🕒 Order Pending Confirmation</h3>
    <p>Thank you, <strong><?= htmlspecialchars($order['fullname']); ?></strong>!</p>
    <p>Your order <strong>#<?= $order_id; ?></strong> has been placed successfully.</p>
    <p>It’s currently <span class="text-warning fw-bold">Pending</span> and awaiting admin confirmation.</p>
    <p>You will see your Thank You message once the order is confirmed ✅.</p>
    <a href="index.php" class="btn btn-primary mt-3">Back to Home</a>
  </div>
</body>
</html>
