<?php
session_start();
include("../includes/db.php");

if (!isset($_GET['pro_id'])) {
  header("Location: products.php");
  exit;
}

$pro_id = $_GET['pro_id'];
$product_query = "select * from product where pro_id = $pro_id limit 1";
$product_result = mysqli_query($conn, $product_query);

if (!$product_result || mysqli_num_rows($product_result) == 0) {
  die(" Product not found.");
}

$product = mysqli_fetch_assoc($product_result);
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title><?= htmlspecialchars($product['pro_name']); ?> - Product Details</title>
  <link rel="stylesheet" href="../Assets/css/bootstrap.min.css">
  <link rel="stylesheet" href="../Assets/css/product.details.css">
</head>
<body>

<?php include("../includes/header.php"); ?>

<div class="container">
  <div class="product-container">
    <div class="product-img">
      <img src="/admin/public/uploads/<?= ($product['pro_image']); ?>" 
           alt="<?= ($product['pro_name']); ?>">
    </div>

    <div class="product-info">
      <h2><?= ($product['pro_name']); ?></h2>
      <p><b>Description:</b><br><?= (($product['pro_desc'])); ?></p>

      <div class="price-section">
        <p><b>Brand:</b> <?= ($product['brand']); ?></p>
        <p><b>MRP:</b> <span class="mrp">₹<?= number_format($product['mrp'], 2); ?></span></p>
        <p><b>Selling Price:</b> <span class="selling-price">₹<?= number_format($product['selling_price'], 2); ?></span></p>
        <p><b>Discount:</b> <span class="discount"><?= ($product['discount']); ?>%</span></p>
      </div>

      <form action="add_to_cart.php" method="POST">
        <input type="hidden" name="pro_id" value="<?= $product['pro_id']; ?>">
        <input type="hidden" name="quantity" value="1">
        <button type="submit" class="btn-cart">🛒 Add to Cart</button>
      </form>
    </div>
  </div>
</div>

</body>
</html>
