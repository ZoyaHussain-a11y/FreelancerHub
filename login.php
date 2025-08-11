<?php
session_start();
include("db.php");

$error = '';

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $email = mysqli_real_escape_string($conn, $_POST['email']);
    $password = $_POST['password'];
    $role = $_POST['role'];

    $query = "SELECT * FROM tbl_user WHERE email='$email' AND password='$password' AND role='$role'";
    $result = mysqli_query($conn, $query);

  if (mysqli_num_rows($result) == 1) {
 $row = mysqli_fetch_assoc($result);  
$_SESSION['email'] = $email;
$_SESSION['role'] = $role;
$_SESSION['id'] = $row['id']; 
$_SESSION['name'] = $row['name'];    

    if ($role == "Admin") {
        header("Location: admin.php");
    } elseif ($role == "Freelancer") {
        header("Location: freelancerss.php");
    } elseif ($role == "Employer") {
        header("Location: employers.php");
    } else {
        header("Location: dashboard.php"); 
    }
    exit();
}
 else {
        $error = "Invalid email, password, or role.";
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0"/>
  <title>FreelancerHub - Login</title>
  <link rel="stylesheet" href="login.css" />
  <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
</head>
<body>
  <div class="container">
    <div class="login-box">
      <div class="logo-container">
        <span class="site-name">Login</span>
      </div>

      <h2 class="welcome-back">Welcome back</h2>

      <a href="#" class="btn social-btn google-btn">
        <img src="https://cdn-icons-png.flaticon.com/512/300/300221.png" alt="Google Icon" class="social-icon" />
        <span>Continue with Google</span>
      </a>

      <a href="#" class="btn social-btn facebook-btn">
        <i class="fab fa-facebook-f"></i>
        <span>Continue with Facebook</span>
      </a>

      <div class="or-divider"><span>OR</span></div>

      <span style="color:red;"><?php echo $error ?></span>

      <form action="" method="POST" class="login-form">
        <input type="email" name="email" placeholder="Email" required />
        <div class="password-wrapper">
          <input type="password" name="password" placeholder="Password" required />
          <img 
            src="https://static.vecteezy.com/system/resources/thumbnails/013/729/597/small_2x/show-password-icon-eye-symbol-vision-hide-from-watch-icon-secret-view-web-design-element-vector.jpg" 
            alt="Toggle Password Visibility" 
            class="eye-icon" 
            title="Show/Hide Password" />
        </div>

        <select name="role" required class="form-control" style="margin: 10px 0; padding: 10px;">
          <option value="">-- Select Role --</option>
          <option value="Admin">Admin</option>
          <option value="Employer">Employer</option>
          <option value="Freelancer">Freelancer</option>
        </select>

        <div class="form-options">
          <label><input type="checkbox" /> Remember me</label>
          <a href="#" class="forgot-password">Forgot Password?</a>
        </div>

        <button type="submit" class="btn login-btn">Log in</button>
      </form>

      <div class="signup-text">
        Don't have an account? <a href="sign.php">Sign up</a>
      </div>
    </div>
  </div>
</body>
</html>
