<?php
session_start();

// Destroy all session data
session_unset();
session_destroy();

// Redirect to login or main home page
header("Location: home.php"); // or use "login.php" if you prefer
exit();
?>
