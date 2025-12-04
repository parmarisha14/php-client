<?php
include("../includes/db.php");

$msg = "";

$fullName = "";
$mobile = "";
$email = "";
$password = "";
$confirm = "";

if ($_SERVER["REQUEST_METHOD"] === "POST") {
    $fullName = trim($_POST['fullname']);
    $mobile   = trim($_POST['mobile']);
    $email    = trim($_POST['email']);
    $password = $_POST['password'];
    $confirm  = $_POST['confirmPassword'];

    if (!preg_match("/^[A-Za-z ]{3,40}$/", $fullName)) {
        $msg = "Invalid full name.";
    } 
    elseif (!preg_match("/^[0-9]{10}$/", $mobile)) {
        $msg = "Invalid mobile number.";
    } 
    elseif (!preg_match("/^[a-zA-Z0-9._%+-]+@[a-zA-Z0-9.-]+\.[A-Za-z]{2,}$/", $email)) {
        $msg = "Invalid email address.";
    } 
    elseif (!preg_match("/^(?=.*[A-Z])(?=.*[a-z])(?=.*\d)(?=.*[@$!%*?&])[A-Za-z\d@$!%*?&]{6,}$/", $password)) {
        $msg = "Weak password.";
    } 
    elseif ($password !== $confirm) {
        $msg = "Passwords do not match.";
    } 
    else {
        $sql = "INSERT INTO ec_register (fullName, mobile, email, password) 
                VALUES ('$fullName', '$mobile', '$email', '$password')";
        
        if ($conn->query($sql) === TRUE) {
            header("Location: login.php");
            exit;
        } else {
            $msg = "Account already exists.";
        }
    }
}
?>
<!doctype html>
<html>
<head>
    <title>Register</title>
    <meta charset="utf-8"/>
    <meta name="viewport" content="width=device-width, initial-scale=1, shrink-to-fit=no"/>
    <link rel="stylesheet" href="../Assets/css/bootstrap.min.css">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons/font/bootstrap-icons.css" rel="stylesheet">
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;600;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="../Assets/css/register.css">

    <style>
        .error-box{
          background:#ffe6e6;
          padding:10px;
          border-radius:6px;
          color:#b30000;
          margin-bottom:10px;
          text-align:center;
          font-weight:600;
        }
    </style>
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

                <?php if ($msg != "") { ?>
                <div class="error-box"><?php echo $msg; ?></div>
                <?php } ?>

                <form method="POST">

                    <div class="input-group">
                        <i class="bi bi-person input-icon"></i>
                        <input type="text" name="fullname" placeholder="Full Name"
                         value="<?php echo $fullName; ?>" required>
                    </div>

                    <div class="input-group">
                        <i class="bi bi-telephone input-icon"></i>
                        <input type="tel" name="mobile" placeholder="Mobile Number"
                         value="<?php echo $mobile; ?>" required>
                    </div>

                    <div class="input-group">
                        <i class="bi bi-envelope input-icon"></i>
                        <input type="email" name="email" placeholder="Email Address"
                         value="<?php echo $email; ?>" required>
                    </div>

                    <div class="input-group">
                        <i class="bi bi-lock input-icon"></i>
                        <input type="password" name="password" placeholder="Password"
                         value="<?php echo $password; ?>" required>
                    </div>

                    <div class="input-group">
                        <i class="bi bi-lock input-icon"></i>
                        <input type="password" name="confirmPassword" placeholder="Confirm Password"
                         value="<?php echo $confirm; ?>" required>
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
