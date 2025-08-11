<?php
include("db.php");
$error = "";
$success = "";

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $name = mysqli_real_escape_string($conn, $_POST['fullname']);
    $email = mysqli_real_escape_string($conn, $_POST['email']);
    $password = $_POST['password'];
    $confirmPassword = $_POST['confirm_password'];
    $role = $_POST['role'];

    if ($password !== $confirmPassword) {
        $error = "Passwords do not match.";
    } else if (empty($role)) {
        $error = "Please select a role.";
    } else {
        $query = "INSERT INTO tbl_user (name, email, password, role) VALUES ('$name', '$email', '$password', '$role')";
        if (mysqli_query($conn, $query)) {
            $success = "Account created successfully!";
        } else {
            $error = "Error: " . mysqli_error($conn);
        }
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <title>Sign Up - Freelancer Hub</title>
  <link rel="stylesheet" href="login.css">
  <link rel="stylesheet" href="sign.css">
</head>
<body>
  <div class="container">
    <div class="login-box">
      <div class="logo-container">
        <span class="site-name">Sign Up</span>
      </div>
      <h2 class="welcome-back">Create Account</h2>

      <?php if ($error): ?>
        <div style="color:red;"><?php echo $error; ?></div>
      <?php endif; ?>

      <?php if ($success): ?>
        <div style="color:green;"><?php echo $success; ?></div>
      <?php endif; ?>

      <form method="POST" action="" class="login-form">
        <input type="text" name="fullname" placeholder="Full Name" required>
        <input type="email" name="email" placeholder="Email Address" required>
        <div class="password-wrapper">
          <input type="password" name="password" placeholder="Password" required>
        </div>
        <div class="password-wrapper">
          <input type="password" name="confirm_password" placeholder="Confirm Password" required>
        </div>
        
        <select name="role" required style="margin: 10px 0; padding: 10px;">
          <option value="">-- Select Role --</option>
         
          <option value="Employer">Employer</option>
          <option value="Freelancer">Freelancer</option>
        </select>

        <div class="form-options">
          <input type="checkbox" required> I agree to the Terms and Conditions
        </div>

        <button type="submit" class="btn signup-btn">Sign Up</button>
      </form>

      <div class="login-link">
        Already have an account? <a href="login.php">Login</a>
      </div>
    </div>
  </div>
</body>
</html>
