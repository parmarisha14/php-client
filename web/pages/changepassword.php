<?php
   session_start();
   include("../includes/db.php");
   
   if (!isset($_SESSION['user_id'])) {
       header("Location: login.php");
       exit();
   }
   
   $error = "";
   
   if ($_SERVER["REQUEST_METHOD"] === "POST") {
       $current_password = $_POST['current_password'];
       $new_password = $_POST['new_password'];
       $confirm_password = $_POST['confirm_password'];
       $user_id = $_SESSION['user_id'];
   
       
       $query = "select password from ec_register where id = '$user_id'";
       $result = mysqli_query($conn, $query);
       $user = mysqli_fetch_assoc($result);
   
       if ($user) {
         
           if ($current_password === $user['password']) {
               if ($new_password === $confirm_password) {
                   $update_query = "update ec_register set password = '$new_password' where id = '$user_id'";
                   if (mysqli_query($conn, $update_query)) {
                     
                       header("Location: profile.php");
                       exit();
                   } else {
                       $error = "Something went wrong. Please try again.";
                   }
               } else {
                   $error = "New passwords do not match!";
               }
           } else {
               $error = "Current password is incorrect!";
           }
       } else {
           $error = "User not found!";
       }
   }
   ?>
<!DOCTYPE html>
<html>
   <head>
      <meta charset="UTF-8">
      <title>Change Password</title>
      <meta name="viewport" content="width=device-width, initial-scale=1.0">
      <link rel="stylesheet" href="../Assets/css/bootstrap.min.css">
      <link rel="stylesheet" href="../Assets/css/changepassword.css">
   </head>
   <body>
      <div class="password-card">
         <h3>Change Password</h3>
         <?php if ($error): ?>
         <div class="alert alert-danger"><?= $error ?></div>
         <?php endif; ?>
         <form method="POST">
            <div class="mb-3">
               <label class="form-label">Current Password</label>
               <input type="password" name="current_password" class="form-control" required>
            </div>
            <div class="mb-3">
               <label class="form-label">New Password</label>
               <input type="password" name="new_password" class="form-control" required>
            </div>
            <div class="mb-3">
               <label class="form-label">Confirm New Password</label>
               <input type="password" name="confirm_password" class="form-control" required>
            </div>
            <button type="submit" class="btn btn-custom">Update Password</button>
         </form>
      </div>
   </body>
</html>