<?php
session_start();
include("includes/db.php");

// Auto-login if cookies are set
if (isset($_COOKIE['admin_email']) && isset($_COOKIE['admin_pass'])) {
    $admin_email = $_COOKIE['admin_email'];
    $admin_pass = $_COOKIE['admin_pass'];

    $get_admin = "SELECT * FROM admins WHERE admin_email='$admin_email' AND admin_pass='$admin_pass'";
    $run_admin = mysqli_query($con, $get_admin);

    if (mysqli_num_rows($run_admin) == 1) {
        $row_admin = mysqli_fetch_array($run_admin);
        $_SESSION['admin_id'] = $row_admin['admin_id'];
        $_SESSION['admin_email'] = $row_admin['admin_email'];
        $_SESSION['admin_name'] = $row_admin['admin_name'];
        $_SESSION['admin_image'] = $row_admin['admin_image'];

        echo "<script>window.open('index.php?dashboard','_self');</script>";
        exit();
    }
}
?>
<!DOCTYPE HTML>
<html>
<head>
    <title>Admin Login</title>
    <link rel="stylesheet" href="css/bootstrap.min.css">
    <link rel="stylesheet" href="css/login.css">
</head>
<body>
<div class="container">

    <form class="form-login" action="" method="post">
        <h2 class="form-login-heading">Admin Login</h2>

        <input type="text" class="form-control" name="admin_email" placeholder="Email Address" required>
        <input type="password" class="form-control" name="admin_pass" placeholder="Password" required>

        <div class="checkbox">
            <label><input type="checkbox" name="remember"> Remember Me</label>
        </div>

        <button class="btn btn-lg btn-primary btn-block" type="submit" name="admin_login">
            Log in
        </button>
    </form>

</div>
</body>
</html>

<?php
if (isset($_POST['admin_login'])) {
    $admin_email = mysqli_real_escape_string($con, $_POST['admin_email']);
    $admin_pass = mysqli_real_escape_string($con, $_POST['admin_pass']);

    $get_admin = "SELECT * FROM admins WHERE admin_email='$admin_email' AND admin_pass='$admin_pass'";
    $run_admin = mysqli_query($con, $get_admin);

    if (mysqli_num_rows($run_admin) == 1) {
        $row_admin = mysqli_fetch_array($run_admin);

        // ✅ Store admin info in session
        $_SESSION['admin_id'] = $row_admin['admin_id'];
        $_SESSION['admin_email'] = $row_admin['admin_email'];
        $_SESSION['admin_name'] = $row_admin['admin_name'];
        $_SESSION['admin_image'] = $row_admin['admin_image'];

        // ✅ Handle "Remember Me" cookies (valid for 7 days)
        if (isset($_POST['remember'])) {
            setcookie("admin_email", $admin_email, time() + (7 * 24 * 60 * 60), "/");
            setcookie("admin_pass", $admin_pass, time() + (7 * 24 * 60 * 60), "/");
        }

        echo "<script>alert('You are logged into the admin panel.');</script>";
        echo "<script>window.open('index.php?dashboard','_self');</script>";
    } else {
        echo "<script>alert('Email or Password is incorrect!');</script>";
    }
}
?>
