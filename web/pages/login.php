<?php
session_start();
include("../includes/db.php");

$msg = "";

if ($_SERVER['REQUEST_METHOD'] === 'POST') {

    $email    = trim($_POST['email']);
    $password = trim($_POST['password']);

    $stmt = $conn->prepare("select id, fullName, email, password from ec_register where email=? limit 1");
    $stmt->bind_param("s", $email);
    $stmt->execute();
    $result = $stmt->get_result();

    if ($result->num_rows === 1) {
        $user = $result->fetch_assoc();

        if ($password === $user['password']) {
            $_SESSION['user_id']    = $user['id'];
            $_SESSION['user_name']  = $user['fullName'];
            $_SESSION['user_email'] = $user['email'];

            header("Location: index.php");
            exit;
        } else {
            $msg = "❌ Incorrect Password";
        }

    } else {
        $msg = "❌ Email not found";
    }

    $stmt->close();
}
?>

<!doctype html>
<html lang="en">
<head>
  <title>Login | Water Supply</title>
  <meta charset="utf-8"/>
  <meta name="viewport" content="width=device-width, initial-scale=1, shrink-to-fit=no"/>
  <link rel="stylesheet" href="../Assets/css/bootstrap.min.css">
  <link rel="stylesheet" href="../Assets/css/login.css">
</head>
<body>
  <header>
    <?php include("../includes/header.php"); ?>
  </header>

  <main>
    <div class="login-container row">
      <div class="col-md-6 d-flex align-items-center">
        <div class="login-form w-100">
          <h2 class="text-center login-title mb-4">Login</h2>
          <form method="POST">
            <div class="mb-3">
              <label for="email" class="form-label">Email</label>
              <input type="email" name="email" class="form-control" placeholder="Enter your email" required/>
            </div>
            <div class="mb-3">
              <label class="form-label">Password</label>
              <input type="password" name="password" class="form-control" placeholder="Enter your password" required/>
            </div>
            <button type="submit" class="btn btn-custom w-100">Login</button>
          </form>
          <p class="text-center mt-3">Don't have an account? 
            <a href="register.php" class="text-decoration-none" style="color:#539cb5;">Sign Up</a>
          </p>
        </div>
      </div>

      <div class="col-md-6 login-image d-none d-md-block">
        <div class="login-text">
          <h2>Welcome Back!</h2>
          <p>Log in to continue and explore our water supply services.</p>
          <img src="../Assets/images/login.png" alt="Factory" class="img-fluid">
        </div>
      </div>
    </div>
  </main>
</body>
</html>
