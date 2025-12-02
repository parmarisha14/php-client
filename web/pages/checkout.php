<?php
session_start();
include("../includes/db.php");

if(!isset($_SESSION['user_id'])){
    echo "<script>alert('Please login first!'); window.location.href='login.php';</script>";
    exit;
}

$user_id = $_SESSION['user_id'];

// Fetch Cart Items
$cart_result = mysqli_query($conn, "
    SELECT c.*, p.pro_name, p.pro_image, p.selling_price
    FROM cart c
    JOIN product p ON c.pro_id=p.pro_id
    WHERE c.user_id=$user_id
");

$grand_total = 0;
while($row=mysqli_fetch_assoc($cart_result)){
    $grand_total += $row['quantity']*$row['selling_price'];
}
mysqli_data_seek($cart_result,0);

// Fetch User Info
$user_data = mysqli_fetch_assoc(mysqli_query($conn, "SELECT * FROM ec_register WHERE id=$user_id LIMIT 1"));

// Place Order
if(isset($_POST['place_order'])){
    $fullname  = $_POST['fullname'];
    $email     = $_POST['email'];
    $phone     = $_POST['phone'];
    $address   = $_POST['address'];
    $payment   = $_POST['payment_method'];
    $order_date = date("Y-m-d H:i:s");

    $insert = "INSERT INTO orders (user_id, fullname, email, phone, address, payment_method, total_amount, order_date, status)
               VALUES ('$user_id','$fullname','$email','$phone','$address','$payment','$grand_total','$order_date','Pending')";

    if(mysqli_query($conn,$insert)){
        $order_id = mysqli_insert_id($conn);
        mysqli_data_seek($cart_result,0);
        while($item=mysqli_fetch_assoc($cart_result)){
            $pro_id = $item['pro_id'];
            $qty = $item['quantity'];
            $price = $item['selling_price'];
            $total = $qty*$price;
            mysqli_query($conn,"INSERT INTO order_items (order_id, pro_id, quantity, price, total) VALUES ($order_id,$pro_id,$qty,$price,$total)");
        }
        mysqli_query($conn,"DELETE FROM cart WHERE user_id=$user_id");
        header("Location: order-pending.php?order_id=$order_id");
        exit;
    } else {
        echo "<script>alert('❌ Order failed! Please try again.');</script>";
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
<h3 class="text-center mb-4">🧾 Checkout</h3>

<?php if(mysqli_num_rows($cart_result) > 0): ?>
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
<?php mysqli_data_seek($cart_result,0); while($row=mysqli_fetch_assoc($cart_result)):
    $total=$row['quantity']*$row['selling_price'];
?>
<tr>
<td><img src="/admin/public/uploads/<?= $row['pro_image'];?>" width="80" style="border-radius:6px;"></td>
<td><?= $row['pro_name'];?></td>
<td><?= $row['quantity'];?></td>
<td>₹<?= number_format($row['selling_price'],2);?></td>
<td>₹<?= number_format($total,2);?></td>
</tr>
<?php endwhile; ?>
</tbody>
</table>

<div class="text-end mb-3">
<h5>Total Amount: <span class="text-success">₹<?= number_format($grand_total,2);?></span></h5>
</div>

<h5>Billing Details</h5>
<form method="POST">
<div class="row">
<div class="col-md-6 mb-3">
<label>Full Name</label>
<input type="text" name="fullname" class="form-control" required value="<?= $user_data['fullName'] ?? '';?>">
</div>
<div class="col-md-6 mb-3">
<label>Email</label>
<input type="email" name="email" class="form-control" required value="<?= $user_data['email'] ?? '';?>">
</div>
</div>

<div class="row">
<div class="col-md-6 mb-3">
<label>Phone</label>
<input type="text" name="phone" class="form-control" required value="<?= $user_data['phone'] ?? '';?>">
</div>
<div class="col-md-6 mb-3">
<label>Payment Method</label>
<select name="payment_method" class="form-control" required>
<option value="">Select Payment Method</option>
<option value="COD">Cash on Delivery</option>
<option value="UPI">UPI</option>
<option value="Card">Card</option>
</select>
</div>
</div>

<div class="mb-3">
<label>Delivery Address</label>
<textarea name="address" class="form-control" rows="3" required><?= $user_data['address'] ?? '';?></textarea>
</div>

<div class="text-end">
<button type="submit" name="place_order" class="btn btn-success">Place Order</button>
</div>
</form>

<?php else: ?>
<div class="text-center text-muted fs-5">Your cart is empty 🛒</div>
<?php endif; ?>
</div>
</body>
</html>
