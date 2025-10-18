<?php
session_start();

// Clear all session data
session_unset();
session_destroy();

// Clear "Remember Me" cookies
if (isset($_COOKIE['admin_email'])) {
    setcookie('admin_email', '', time() - 3600, '/');
}

if (isset($_COOKIE['admin_pass'])) {
    setcookie('admin_pass', '', time() - 3600, '/');
}

// Also clear the PHP session cookie
if (isset($_COOKIE[session_name()])) {
    setcookie(session_name(), '', time() - 3600, '/');
}

// Redirect to login page
echo "<script>alert('You have been logged out successfully!');</script>";
echo "<script>window.open('login.php','_self');</script>";
exit();
?>
