<?php
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

if (!isset($_SESSION['admin_email'])) {
    echo "<script>window.open('login.php','_self')</script>";
    exit();
}

include("includes/db.php");

// ✅ Load current admin info using session email
$admin_email = $_SESSION['admin_email'];
$get_admin = "SELECT * FROM admins WHERE admin_email='$admin_email'";
$run_admin = mysqli_query($con, $get_admin);
$row_admin = mysqli_fetch_assoc($run_admin);

if (!$row_admin) {
    echo "<div style='margin: 20px; color: red; font-weight: bold;'>⚠️ Admin record not found.</div>";
    exit();
}

$admin_id = $row_admin['admin_id'];
$admin_name = $row_admin['admin_name'];
$admin_email = $row_admin['admin_email'];
$admin_pass = $row_admin['admin_pass'];
$admin_image = $row_admin['admin_image'];
$admin_country = $row_admin['admin_country'];
$admin_job = $row_admin['admin_job'];
$admin_contact = $row_admin['admin_contact'];
$admin_about = $row_admin['admin_about'];
?>

<div class="row">
    <div class="col-lg-12">
        <ol class="breadcrumb">
            <li class="active">
                <i class="fa fa-dashboard"></i> Dashboard / Edit Profile
            </li>
        </ol>
    </div>
</div>

<div class="row">
    <div class="col-lg-12">
        <div class="panel panel-default">
            <div class="panel-heading">
                <h3 class="panel-title">
                    <i class="fa fa-user-cog fa-fw"></i> Edit Profile
                </h3>
            </div>

            <div class="panel-body">
                <form class="form-horizontal" method="post" enctype="multipart/form-data">

                    <div class="form-group">
                        <label class="col-md-3 control-label">User Name: </label>
                        <div class="col-md-6">
                            <input type="text" name="admin_name" class="form-control" required value="<?php echo htmlspecialchars($admin_name); ?>">
                        </div>
                    </div>

                    <div class="form-group">
                        <label class="col-md-3 control-label">User Email: </label>
                        <div class="col-md-6">
                            <input type="email" name="admin_email" class="form-control" required value="<?php echo htmlspecialchars($admin_email); ?>">
                        </div>
                    </div>

                    <div class="form-group">
                        <label class="col-md-3 control-label">User Password: </label>
                        <div class="col-md-6">
                            <input type="password" name="admin_pass" class="form-control" required value="<?php echo htmlspecialchars($admin_pass); ?>">
                        </div>
                    </div>

                    <div class="form-group">
                        <label class="col-md-3 control-label">User Country: </label>
                        <div class="col-md-6">
                            <input type="text" name="admin_country" class="form-control" required value="<?php echo htmlspecialchars($admin_country); ?>">
                        </div>
                    </div>

                    <div class="form-group">
                        <label class="col-md-3 control-label">User Job: </label>
                        <div class="col-md-6">
                            <input type="text" name="admin_job" class="form-control" required value="<?php echo htmlspecialchars($admin_job); ?>">
                        </div>
                    </div>

                    <div class="form-group">
                        <label class="col-md-3 control-label">User Contact: </label>
                        <div class="col-md-6">
                            <input type="text" name="admin_contact" class="form-control" required value="<?php echo htmlspecialchars($admin_contact); ?>">
                        </div>
                    </div>

                    <div class="form-group">
                        <label class="col-md-3 control-label">User About: </label>
                        <div class="col-md-6">
                            <textarea name="admin_about" class="form-control" rows="3" required><?php echo htmlspecialchars(trim($admin_about)); ?></textarea>
                        </div>
                    </div>

                    <div class="form-group">
                        <label class="col-md-3 control-label">User Image: </label>
                        <div class="col-md-6">
                            <input type="file" name="admin_image" class="form-control">
                            <br>
                            <img src="admin_images/<?php echo $admin_image ?: 'profile.png'; ?>" width="80" height="80" class="rounded-circle border">
                        </div>
                    </div>

                    <div class="form-group">
                        <label class="col-md-3 control-label"></label>
                        <div class="col-md-6">
                            <input type="submit" name="update" value="Update Profile" class="btn btn-primary form-control">
                        </div>
                    </div>

                </form>
            </div>
        </div>
    </div>
</div>

<?php
if (isset($_POST['update'])) {
    $admin_name = $_POST['admin_name'];
    $admin_email_new = $_POST['admin_email'];
    $admin_pass = $_POST['admin_pass'];
    $admin_country = $_POST['admin_country'];
    $admin_job = $_POST['admin_job'];
    $admin_contact = $_POST['admin_contact'];
    $admin_about = $_POST['admin_about'];

    $admin_image_new = $_FILES['admin_image']['name'];
    $temp_admin_image = $_FILES['admin_image']['tmp_name'];

    // ✅ Keep old image if no new upload
    if (empty($admin_image_new)) {
        $admin_image_new = $admin_image;
    } else {
        move_uploaded_file($temp_admin_image, "admin_images/$admin_image_new");
    }

    // ✅ Update admin info in database
    $update_admin = "UPDATE admins SET 
        admin_name='$admin_name',
        admin_email='$admin_email_new',
        admin_pass='$admin_pass',
        admin_image='$admin_image_new',
        admin_contact='$admin_contact',
        admin_country='$admin_country',
        admin_job='$admin_job',
        admin_about='$admin_about'
        WHERE admin_id='$admin_id'";

    $run_admin = mysqli_query($con, $update_admin);

    if ($run_admin) {
        // 🔄 Refresh session variables so sidebar & dashboard update immediately
        $_SESSION['admin_email'] = $admin_email_new;
        $_SESSION['admin_name'] = $admin_name;
        $_SESSION['admin_image'] = $admin_image_new;

        echo "<script>alert('Profile updated successfully!');</script>";
        echo "<script>window.open('index.php?dashboard','_self');</script>";
    } else {
        echo "<script>alert('Error updating profile! Please try again.');</script>";
    }
}
?>
