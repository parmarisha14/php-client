<?php
   session_start();
   include("../includes/db.php");
   
   if(!isset($_SESSION['user_id'])){
       echo "<script>alert('please login first!'); window.location.href='login.php';</script>";
       exit;
   }
   
   $user_id = $_SESSION['user_id'];
   
   $cart_q = mysqli_query($conn, "select c.*, p.pro_name, p.pro_image, p.selling_price from cart c join product p on c.pro_id=p.pro_id where c.user_id=$user_id");
   
   $grand_total = 0;
   while($i = mysqli_fetch_assoc($cart_q)){
       $grand_total += $i['quantity'] * $i['selling_price'];
   }
   mysqli_data_seek($cart_q, 0);
   
   $user_q = mysqli_query($conn, "select * from ec_register where id=$user_id limit 1");
   $user = mysqli_fetch_assoc($user_q) ?: ['fullName'=>'','email'=>'','mobile'=>'','address'=>''];
   
   if(isset($_POST['place_order'])){
       $name = $_POST['fullname'];
       $email = $_POST['email'];
       $phone = $_POST['mobile'];
       $address = $_POST['address'];
       $pay = $_POST['payment_method'];
       $date = date("Y-m-d H:i:s");
   
       $o = "insert into orders (user_id, fullname, email, phone, address, payment_method, total_amount, order_date, status)
             values ($user_id,'$name','$email','$phone','$address','$pay','$grand_total','$date','pending')";
   
       if(mysqli_query($conn, $o)){
           $oid = mysqli_insert_id($conn);
           mysqli_data_seek($cart_q, 0);
   
           while($p = mysqli_fetch_assoc($cart_q)){
               $pro = $p['pro_id'];
               $qty = $p['quantity'];
               $price = $p['selling_price'];
               $total = $qty * $price;
               mysqli_query($conn, "insert into order_items (order_id, pro_id, quantity, price, total) values ($oid,$pro,$qty,$price,$total)");
           }
   
           mysqli_query($conn, "delete from cart where user_id=$user_id");
           header("location: order-pending.php?order_id=$oid");
           exit;
       } else {
           echo "<script>alert('order failed');</script>";
       }
   }
   ?>
<!DOCTYPE html>
<html>
   <head>
      <title>Checkout</title>
      <link rel="stylesheet" href="../Assets/css/bootstrap.min.css">
      <link rel="stylesheet" href="../Assets/css/checkout.css">
   </head>
   <body>
      <div class="checkout-container container py-5">
         <h3 class="text-center mb-4">Checkout</h3>
         <?php if(mysqli_num_rows($cart_q) > 0): ?>
         <h5>Order Summary</h5>
         <table class="table table-bordered text-center">
            <thead class="table-light">
               <tr>
                  <th>Image</th>
                  <th>Product</th>
                  <th>Qty</th>
                  <th>Price</th>
                  <th>Total</th>
               </tr>
            </thead>
            <tbody>
               <?php
                  mysqli_data_seek($cart_q, 0);
                  while($r = mysqli_fetch_assoc($cart_q)):
                  $tot = $r['quantity'] * $r['selling_price'];
                  ?>
               <tr>
                  <td><img src="/admin/public/uploads/<?= $r['pro_image']; ?>" width="80"></td>
                  <td><?= $r['pro_name']; ?></td>
                  <td><?= $r['quantity']; ?></td>
                  <td>₹<?= $r['selling_price']; ?></td>
                  <td>₹<?= $tot; ?></td>
               </tr>
               <?php endwhile; ?>
            </tbody>
         </table>
         <div class="text-end mb-3">
            <h5>Total Amount: <span class="text-success">₹<?= $grand_total; ?></span></h5>
         </div>
         <h5>Billing Details</h5>
         <form method="POST">
            <div class="row">
               <div class="col-md-6 mb-3">
                  <label>Full Name</label>
                  <input type="text" name="fullname" class="form-control" required value="<?= $user['fullName']; ?>">
               </div>
               <div class="col-md-6 mb-3">
                  <label>Email</label>
                  <input type="email" name="email" class="form-control" required value="<?= $user['email']; ?>">
               </div>
            </div>
            <div class="row">
               <div class="col-md-6 mb-3">
                  <label>Mobile</label>
                  <input type="text" name="mobile" class="form-control" required value="<?= $user['mobile']; ?>">
               </div>
               <div class="col-md-6 mb-3">
                  <label>Payment Method</label>
                  <select name="payment_method" class="form-control" required>
                     <option value="">Select Payment Method</option>
                     <option value="cod">Cash on Delivery</option>
                     <option value="upi">UPI</option>
                     <option value="card">Card</option>
                  </select>
               </div>
            </div>
            <div class="mb-3">
               <label>Delivery Address</label>
               <textarea name="address" class="form-control" rows="3" required><?= $user['address']; ?></textarea>
            </div>
            <div class="text-end">
               <button type="submit" name="place_order" class="btn btn-success">Place Order</button>
            </div>
         </form>
         <?php else: ?>
         <div class="text-center text-muted fs-5">Your cart is empty</div>
         <?php endif; ?>
      </div>
   </body>
</html>