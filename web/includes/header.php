<?php

if (session_status() === PHP_SESSION_NONE) {
    session_start();
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>NatureDrop - Water Supply</title>
  <link rel="stylesheet" href="../Assets/css/style.css">
  <link rel="stylesheet" href="../Assets/css/bootstrap.min.css">
  <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons/font/bootstrap-icons.css">
</head>
<body>

<nav class="navbar navbar-expand-lg navbar-custom sticky-top">
  <div class="container">
    
    <a class="navbar-brand d-flex align-items-center" href="index.php">
      <img src="../Assets/images/logo.png" alt="Logo">
      <span class="logo-text fw-bold" style="color:#F1F1F1;">NatureDrop</span>
    </a>

    <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav">
      <span class="navbar-toggler-icon"></span>
    </button>

    <div class="collapse navbar-collapse justify-content-center" id="navbarNav">
      <ul class="navbar-nav">
        <li class="nav-item"><a class="nav-link active" href="index.php">Home</a></li>
        <li class="nav-item"><a class="nav-link" href="about.php">About</a></li>
        <li class="nav-item"><a class="nav-link" href="view-product.php">Cart</a></li>
        <li class="nav-item"><a class="nav-link" href="contact.php">Contact Us</a></li>
        <li class="nav-item"><a class="nav-link" href="blog.php">Blogs</a></li>
      </ul>
    </div>

    <div class="d-flex align-items-center">

    

      <?php if (isset($_SESSION['user_id'])): ?>
          
        <div class="dropdown ms-2">
          <a class="icon-btn  d-flex align-items-center" href="#" id="userDropdown" role="button" data-bs-toggle="dropdown" >
            <i class="bi bi-person-circle"></i>
            <span class="ms-3">Hi,<?php echo $_SESSION['user_name']; ?></span>
          </a>
          <ul class="dropdown-menu dropdown-menu-end" >
            <li><a class="dropdown-item" href="profile.php">My Profile</a></li>
             <li><a class="dropdown-item" href="checkout.php">My Order</a></li>
             <li><a class="dropdown-item" href="cart.php">My Cart</a></li>
            <li><a class="dropdown-item" href="logout.php">Logout</a></li>
           
          </ul>
        </div>
      <?php else: ?>
       <div class="dropdown ms-2">
          <a class="icon-btn  d-flex align-items-center" href="#" id=" " role="button" >
            <i class="bi bi-person-circle"></i>
           
          </a>
         
        </div>
        <a href="login.php" class="btn btn-primary btn-sm btn-login ms-2">Log In / Sign Up</a>
      <?php endif; ?>

    </div>
  </div>
</nav>

</body>
</html>
