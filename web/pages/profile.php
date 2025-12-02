<?php
session_start();
if (!isset($_SESSION['user_id'])) {
    header("Location: login.php");
    exit;
}

include("../includes/db.php");

$user_id = $_SESSION['user_id'];
$sql = "select * from ec_register where id='$user_id'";
$result = mysqli_query($conn, $sql);

if ($result && mysqli_num_rows($result) > 0) {
    $user = mysqli_fetch_assoc($result);
} 
$avatar = !empty($user['avatar']) ? "../Assets/uploads/" . $user['avatar'] : "../Assets/images/profile.jpg";

?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <title>My Profile </title>
  <link rel="stylesheet" href="../Assets/css/bootstrap.min.css">
   <link rel="stylesheet" href="../Assets/css/profile.css">
</head>
<body>

<header>
  <?php include "../includes/header.php"; ?>
</header>

<div class="container my-5">
  <div class="row justify-content-center">
    
   
    <div class="col-md-4 text-center">
      <div class="profile-card">
                <img src="<?php echo $avatar; ?>" alt="Avatar" class="avatar  rounded-circle mb-3"style="width:150px; height:150px; object-fit:cover;">

        <h4 class="profile-name"><?php echo ($user['fullName']); ?></h4>
        <p class="profile-email"><?php echo ($user['email']); ?></p>
        <p class="text-muted">
          Joined: <b><?php echo date("d/m/Y", ($user['createdAt'])); ?></b>
        </p>
        <a href="editprofile.php" class="btn btn-edit w-50 mb-2">Edit Profile</a>
        <a href="changepassword.php" class="btn btn-password w-50">Change Password</a>
      </div>
    </div>

   
    <div class="col-md-8">
      <div class="profile-card card-details">
        <h5>Personal Details</h5>
        <p><span class="label-bold ">Full Name:</span> <span class="ms-5"><?php echo ($user['fullName']); ?></span></p>
        <p><span class="label-bold">Mobile:</span><span class="ms-5"> <?php echo ($user['mobile']); ?></p>
        <p><span class="label-bold">Address:</span><span class="ms-5"> <?php echo ($user['address']); ?></p>
        <p><span class="label-bold">Date of Birth:</span> <span class="ms-5"><?php echo ($user['birthdate']); ?></p>
        <p><span class="label-bold">Gender:</span> <span class="ms-5"><?php echo ($user['gender']); ?></p>
        <p><span class="label-bold">Email:</span> <span class="ms-5"><?php echo ($user['email']); ?></p>
        <p><span class="label-bold">Member Since:</span><span class="ms-5"> <?php echo date("d/m/Y ",($user['createdAt'])); ?></p>
      </div>
    </div>

  </div>
</div>

</body>
</html>
