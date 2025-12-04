<?php
session_start();
include("../includes/db.php");

$msg = "";
$emailValue = "";
$passValue = "";

if ($_SERVER['REQUEST_METHOD'] === 'POST') {

    $email    = trim($_POST['email']);
    $password = trim($_POST['password']);

    $emailValue = $email;
    $passValue  = $password;

    if (!preg_match("/^[a-zA-Z0-9._%+-]+@[a-zA-Z0-9.-]+\.[A-Za-z]{2,}$/", $email)) {
        $msg = "Invalid email format.";
    }
    elseif (strlen($password) < 6) {
        $msg = "Password must be at least 6 characters.";
    }
    else {
        $stmt = $conn->prepare("SELECT id, fullName, email, password FROM ec_register WHERE email=? LIMIT 1");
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
                $msg = "Incorrect password.";
            }
        } 
        else {
            $msg = "Email not found.";
        }

        $stmt->close();
    }
}
?>
<!doctype html>
<html>
   <head>
      <title>Login</title>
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
   <div class="login-container row mx-auto">
      <div class="col-md-6 d-flex align-items-center">
         <div class="login-form w-100">

            <h2 class="text-center login-title mb-4">Login</h2>

            <?php if ($msg !== ""): ?>
                <p class="text-danger text-center"><?= $msg ?></p>
            <?php endif; ?>

            <form method="POST">

               <div class="mb-3">
                  <label class="form-label">Email</label>
                  <input type="email" name="email" class="form-control" 
                         value="<?= htmlspecialchars($emailValue) ?>"
                         placeholder="Enter your email" required/>
               </div>

               <div class="mb-3">
                  <label class="form-label">Password</label>
                  <input type="password" name="password" class="form-control"
                         value="<?= htmlspecialchars($passValue) ?>"
                         placeholder="Enter your password" required/>
               </div>

               <button type="submit" class="btn btn-custom w-100">Login</button>
            </form>

            <p class="text-center mt-3">
               Don't have an account?
               <a href="register.php" style="color:#539cb5;">Sign Up</a>
            </p>

         </div>
      </div>

      <div class="col-md-6 login-image d-none d-md-flex flex-column justify-content-center align-items-center text-center">
         <h2 class="fw-bold mt-3 pt-2">Welcome Back!</h2>
         <p>Log in to continue and explore our water supply services.</p>
         <img src="../Assets/images/login.png" class="img-fluid" style="max-width:350px;">
      </div>
   </div>
</main>

</body>
</html>
