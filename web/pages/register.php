<?php
   include("../includes/db.php");
   $msg = "";
   
   
   if (isset($_POST['fullname'], $_POST['mobile'], $_POST['email'], $_POST['password'], $_POST['confirmPassword'])) {
       $fullName = $_POST['fullname'];
       $mobile   = $_POST['mobile'];
       $email    = $_POST['email'];
       $password = $_POST['password'];     
       $confirm  = $_POST['confirmPassword'];
   
       if ($password !== $confirm) {
           $msg = "❌ Passwords do not match!";
       } else {
           
           $sql = "insert into ec_register (fullName, mobile, email, password) 
                   VALUES ('$fullName', '$mobile', '$email', '$password')";
   
           if ($conn->query($sql) === TRUE) {
               $msg = "✅ Registered successfully! You can now login.";
               
           } 
            header("Location: login.php");
           exit;
       }
   }
   
   $conn->close();
   ?>
<!doctype html>
<html lang="en">
   <head>
      <title>Register | Water Supply</title>
      <meta charset="utf-8"/>
      <meta name="viewport" content="width=device-width, initial-scale=1, shrink-to-fit=no"/>
      <link rel="stylesheet" href="../Assets/css/bootstrap.min.css">
      <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons/font/bootstrap-icons.css" rel="stylesheet">
      <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;600;700&display=swap" rel="stylesheet">
      <link rel="stylesheet" href="../Assets/css/register.css">
   </head>
   <body>
      <header>
         <?php include("../includes/header.php"); ?>
      </header>
      <main>
         <div class="register-container">
            <div class="left-side">
               <h1>Create Account</h1>
               <p>We're so excited to have you join us!</p>
            </div>
            
            <div class="divider"></div>
           
            <div class="right-side">
               <div class="signup-card">
                  <h3>Your Account</h3>
                  <p class="text-small">You are creating an account on BlueBeetle</p>
                  <form  method="POST">
                    
                     <div class="input-group">
                        <i class="bi bi-person input-icon"></i>
                        <input type="text" name="fullname" placeholder="Full Name" required>
                     </div>
                     
                     <div class="input-group">
                        <i class="bi bi-telephone input-icon"></i>
                        <input type="tel" name="mobile" placeholder="Mobile Number" pattern="[0-9]{10}" maxlength="10" required>
                     </div>
                     
                     <div class="input-group">
                        <i class="bi bi-envelope input-icon"></i>
                        <input type="email" name="email" placeholder="Email Address" required>
                     </div>
                     
                     <div class="input-group">
                        <i class="bi bi-lock input-icon"></i>
                        <input type="password" id="password" name="password" placeholder="Password" required>
                     </div>
                     
                     <div class="input-group">
                        <i class="bi bi-lock input-icon"></i>
                        <input type="password" id="confirmPassword" name="confirmPassword" placeholder="Confirm Password" required>
                     </div>
                     
                     <button type="submit" class="btn-signup">Sign Up</button>
                  </form>
                  <div class="login-text">
                     Existing user? <a href="login.php">Access your account</a>
                  </div>
               </div>
            </div>
         </div>
      </main>
   </body>
</html>