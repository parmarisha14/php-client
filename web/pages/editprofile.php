<?php
   session_start();
   include("../includes/db.php");
   
   
   $user_id = $_SESSION['user_id'] ?? 0;
   $sql = "SELECT * FROM ec_register WHERE id = $user_id LIMIT 1";
   $result = $conn->query($sql);
   $user = $result && $result->num_rows === 1 ? $result->fetch_assoc() : null;
   
   
   if (isset($_POST['update'])) {
       $fullName  = $_POST['fullname'];
       $email     = $_POST['email'];
       $mobile    = $_POST['mobile'];
       $address   = $_POST['address'];
       $birthdate = $_POST['birthdate'];
       $gender    = $_POST['gender'];
       $avatar = $user['avatar'];
   
       if (!empty($_FILES['avatar']['name'])) {
           $target_dir = "../Assets/uploads/";
           $file_name = basename($_FILES["avatar"]["name"]);
           $target_file = $target_dir . $file_name;
   
           if (move_uploaded_file($_FILES["avatar"]["tmp_name"], $target_file)) {
               $avatar = $file_name;
           }
       }
   
       $update_sql = "UPDATE ec_register SET 
           fullName='$fullName',
           email='$email',
           mobile='$mobile',
           address='$address',
           birthdate='$birthdate',
           gender='$gender',
           avatar='$avatar'
           WHERE id=$user_id";
   
       if ($conn->query($update_sql) === TRUE) {
           header("Location: profile.php");
           exit;
       }
   }
   ?>
<!DOCTYPE html>
<html>
   <head>
      <meta charset="UTF-8">
      <title>Edit Profile | NatureDrop</title>
      <meta name="viewport" content="width=device-width, initial-scale=1.0">
      <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
      <style>
         body {
         background: #f9f9f9;
         margin: 0;
         padding: 0;
         }
         header {
         margin-bottom: 80px;
         }
         .profile-card {
         background: #fff;
         border-radius: 15px;
         box-shadow: 0 8px 25px rgba(0,0,0,0.08);
         padding: 35px 40px;
         margin: 0 auto 60px;
         max-width: 650px; 
         transition: 0.3s;
         }
         .profile-card:hover {
         transform: translateY(-5px);
         }
         .profile-header {
         text-align: center;
         margin-bottom: 30px;
         }
         .profile-header img {
         width: 110px;
         height: 110px;
         border-radius: 50%;
         object-fit: cover;
         border: 3px solid #8f94fb;
         box-shadow: 0 0 10px rgba(0,0,0,0.1);
         }
         h3 {
         margin-top: 15px;
         font-weight: 600;
         color: #333;
         }
         .form-label {
         font-weight: 600;
         color: #333;
         }
         .form-control {
         border-radius: 10px;
         background: #f6f8fa;
         border: 1px solid #ddd;
         }
         .btn-update {
         background: linear-gradient(135deg, #4e54c8, #8f94fb);
         color: #fff;
         border: none;
         border-radius: 12px;
         padding: 12px;
         font-weight: 600;
         transition: 0.3s;
         }
         .btn-update:hover {
         opacity: 0.9;
         transform: translateY(-2px);
         }
      </style>
   </head>
   <body>
      <header>
         <?php include("../includes/header.php"); ?>
      </header>
      <div class="container">
         <div class="profile-card">
            <div class="profile-header">
               <?php
                  $avatarPath = "../Assets/uploads/" . ($user['avatar'] ?: "profile.jpg");
                  ?>
               <img src="<?php echo $avatarPath; ?>" alt="Profile Picture">
               <h3><?php echo htmlspecialchars($user['fullName']); ?></h3>
               <p class="text-muted"><?php echo htmlspecialchars($user['email']); ?></p>
            </div>
            <form method="POST" enctype="multipart/form-data">
               <div class="row g-3">
                  <div class="col-md-6">
                     <label class="form-label">Full Name</label>
                     <input type="text" name="fullname" class="form-control" value="<?php echo $user['fullName']; ?>">
                  </div>
                  <div class="col-md-6">
                     <label class="form-label">Email</label>
                     <input type="email" name="email" class="form-control" value="<?php echo $user['email']; ?>">
                  </div>
                  <div class="col-md-6">
                     <label class="form-label">Mobile</label>
                     <input type="text" name="mobile" class="form-control" value="<?php echo $user['mobile']; ?>">
                  </div>
                  <div class="col-md-6">
                     <label class="form-label">Date of Birth</label>
                     <input type="date" name="birthdate" class="form-control" value="<?php echo $user['birthdate']; ?>">
                  </div>
                  <div class="col-12">
                     <label class="form-label">Address</label>
                     <textarea name="address" class="form-control" rows="3"><?php echo $user['address']; ?></textarea>
                  </div>
                  <div class="col-md-6">
                     <label class="form-label">Gender</label><br>
                     <div class="gender-options">
                        <input type="radio" name="gender" value="Male" <?php if($user['gender']=='Male') echo 'checked'; ?>> Male
                        <input type="radio" name="gender" value="Female" <?php if($user['gender']=='Female') echo 'checked'; ?>> Female
                     </div>
                  </div>
                  <div class="col-md-6">
                     <label class="form-label">Profile Picture</label>
                     <input type="file" name="avatar" class="form-control">
                  </div>
                  <div class="col-12 mt-3">
                     <button type="submit" name="update" class="btn btn-update w-100">Update Profile</button>
                  </div>
               </div>
            </form>
         </div>
      </div>
   </body>
</html>