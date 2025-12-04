<?php
   session_start();
   include("../includes/db.php");
   
   if (!isset($_SESSION['user_id'])) {
       echo "<script>alert('Please login first!'); window.location.href='login.php';</script>";
       exit;
   }
   
   $user_id = $_SESSION['user_id'];
   
   if (isset($_POST['ajax_update'])) {
       $cart_id = (int)$_POST['cart_id'];
       $qty     = (int)$_POST['quantity'];
   
       mysqli_query($conn, "update cart set quantity=$qty where cart_id=$cart_id and user_id=$user_id");
   
       $get = mysqli_fetch_assoc(mysqli_query($conn,
           "select quantity, price from cart where cart_id=$cart_id and user_id=$user_id"
       ));
       $item_total = $get['quantity'] * $get['price'];
   
       $grand = mysqli_fetch_assoc(mysqli_query($conn,
           "select sum(quantity * price) as total from cart where user_id=$user_id"
       ));
   
       echo json_encode([
           "item_total"  => number_format($item_total, 2),
           "grand_total" => number_format($grand['total'], 2)
       ]);
       exit;
   }
   
   $result = mysqli_query($conn, "
       select c.*, p.pro_name, p.pro_image 
       from cart c 
       join product p on c.pro_id = p.pro_id
       where c.user_id=$user_id
   ");
   ?>
<!DOCTYPE html>
<html>
   <head>
      <title>Cart</title>
      <link rel="stylesheet" href="../Assets/css/bootstrap.min.css">
      <link rel="stylesheet" href="../Assets/css/cart.css">
   </head>
   <body>
      <div class="cart-container container mt-4">
         <h3 class="text-center mb-4"> My Cart</h3>
         <?php if (mysqli_num_rows($result) > 0): ?>
         <table class="table table-bordered text-center align-middle">
            <thead class="table-primary">
               <tr>
                  <th>Image</th>
                  <th>Product</th>
                  <th>Price</th>
                  <th>Qty</th>
                  <th>Total</th>
               </tr>
            </thead>
            <tbody>
               <?php
                  $grand_total = 0;
                  while ($row = mysqli_fetch_assoc($result)):
                      $total = $row['price'] * $row['quantity'];
                      $grand_total += $total;
                  ?>
               <tr>
                  <td><img src="/admin/public/uploads/<?= $row['pro_image']; ?>" width="60"></td>
                  <td>
                     <a href="product-details.php?id=<?= $row['pro_id']; ?>" 
                        class="text-decoration-none fw-bold" style="color:#007bff;">
                     <?= $row['pro_name']; ?>
                     </a>
                  </td>
                  <td>₹<?= number_format($row['price'], 2); ?></td>
                  <td>
                     <button class="btn btn-sm btn-outline-primary"
                        onclick="updateQty(<?= $row['cart_id']; ?>, -1)">−</button>
                     <input type="text" id="qty_<?= $row['cart_id']; ?>" 
                        value="<?= $row['quantity']; ?>" 
                        readonly class="text-center" style="width:40px; border:none;">
                     <button class="btn btn-sm btn-outline-primary"
                        onclick="updateQty(<?= $row['cart_id']; ?>, 1)">+</button>
                  </td>
                  <td id="total_<?= $row['cart_id']; ?>">₹<?= number_format($total, 2); ?></td>
               </tr>
               <?php endwhile; ?>
            </tbody>
         </table>
         <div class="text-end pe-2">
            <h4>Total: ₹<span id="grandTotal"><?= number_format($grand_total, 2); ?></span></h4>
            <a href="view-product.php" class="float-start">Add item</a>
            <a href="checkout.php" class="btn btn-success mt-2"> Add To Cart</a>
         </div>
         <?php else: ?>
         <div class="text-center fs-5 mt-5">Your cart is empty </div>
         <?php endif; ?>
      </div>
      <script>
         function updateQty(cartId, change) {
             let input = document.getElementById("qty_" + cartId);
             let qty = parseInt(input.value) + change;
             if (qty < 1) qty = 1;
             input.value = qty;
         
             fetch("cart.php", {
                 method: "POST",
                 headers: { "Content-Type": "application/x-www-form-urlencoded" },
                 body: `ajax_update=1&cart_id=${cartId}&quantity=${qty}`
             })
             .then(res => res.json())
             .then(data => {
                 document.getElementById("total_" + cartId).innerHTML = "₹" + data.item_total;
                 document.getElementById("grandTotal").innerHTML = data.grand_total;
             });
         }
      </script>
   </body>
</html>