<?php
if (!isset($_SESSION['admin_email'])) {
    echo "<script>window.open('login.php','_self')</script>";
    exit();
}

if (isset($_GET['edit_ad'])) {
    $edit_id = $_GET['edit_ad'];
    $get_ad = "SELECT * FROM advertisements WHERE ad_id='$edit_id'";
    $run_ad = mysqli_query($con, $get_ad);
    $row_ad = mysqli_fetch_array($run_ad);

    $ad_id = $row_ad['ad_id'];
    $ad_title = $row_ad['ad_title'];
    $ad_image = $row_ad['ad_image'];
    $ad_link = $row_ad['ad_link'];
    $ad_description = $row_ad['ad_description'];
    $ad_status = $row_ad['ad_status'];
    $ad_position = $row_ad['ad_position'];
}
?>

<div class="row">
    <div class="col-lg-12">
        <ol class="breadcrumb">
            <li class="active">
                <i class="fa fa-dashboard"></i> Dashboard / Edit Advertisement
            </li>
        </ol>
    </div>
</div>

<div class="row">
    <div class="col-lg-12">
        <div class="panel panel-default">

            <div class="panel-heading">
                <h3 class="panel-title"><i class="fa fa-edit"></i> Edit Advertisement</h3>
            </div>

            <div class="panel-body">
                <form method="post" enctype="multipart/form-data">

                    <div class="form-group">
                        <label>Advertisement Title</label>
                        <input type="text" name="ad_title" class="form-control" value="<?php echo $ad_title; ?>" required>
                    </div>

                    <div class="form-group">
                        <label>Current Image</label><br>
                        <img src="ad_images/<?php echo $ad_image; ?>" width="120" height="70" style="border:1px solid #ccc;">
                    </div>

                    <div class="form-group">
                        <label>Change Image (optional)</label>
                        <input type="file" name="ad_image" class="form-control" accept="image/*">
                    </div>

                    <div class="form-group">
                        <label>Advertisement Link</label>
                        <input type="text" name="ad_link" class="form-control" value="<?php echo $ad_link; ?>">
                    </div>

                    <div class="form-group">
                        <label>Advertisement Description</label>
                        <textarea name="ad_description" class="form-control" rows="4"><?php echo $ad_description; ?></textarea>
                    </div>

                    <div class="form-group">
                        <label>Advertisement Position</label>
                        <select name="ad_position" class="form-control" required>
                            <option value="top_banner" <?php if ($ad_position == 'top_banner') echo 'selected'; ?>>Top Banner</option>
                            <option value="sidebar" <?php if ($ad_position == 'sidebar') echo 'selected'; ?>>Sidebar</option>
                            <option value="footer" <?php if ($ad_position == 'footer') echo 'selected'; ?>>Footer</option>
                        </select>
                    </div>

                    <div class="form-group">
                        <label>Status</label>
                        <select name="ad_status" class="form-control">
                            <option value="Active" <?php if ($ad_status == 'Active') echo 'selected'; ?>>Active</option>
                            <option value="Inactive" <?php if ($ad_status == 'Inactive') echo 'selected'; ?>>Inactive</option>
                        </select>
                    </div>

                    <div class="text-center">
                        <button type="submit" name="update_ad" class="btn btn-primary">
                            <i class="fa fa-save"></i> Update Advertisement
                        </button>
                    </div>

                </form>
            </div>
        </div>
    </div>
</div>

<?php
// ===== Handle Update =====
if (isset($_POST['update_ad'])) {
    $ad_title = mysqli_real_escape_string($con, $_POST['ad_title']);
    $ad_link = mysqli_real_escape_string($con, $_POST['ad_link']);
    $ad_description = mysqli_real_escape_string($con, $_POST['ad_description']);
    $ad_status = $_POST['ad_status'];
    $ad_position = $_POST['ad_position'];

    $ad_image_new = $_FILES['ad_image']['name'];
    $ad_image_tmp = $_FILES['ad_image']['tmp_name'];

    if (!empty($ad_image_new)) {
        // Replace old image
        move_uploaded_file($ad_image_tmp, "ad_images/$ad_image_new");
        $update_ad = "UPDATE advertisements 
                      SET ad_title='$ad_title', ad_image='$ad_image_new', ad_link='$ad_link', 
                          ad_description='$ad_description', ad_status='$ad_status', ad_position='$ad_position'
                      WHERE ad_id='$ad_id'";
    } else {
        // Keep old image
        $update_ad = "UPDATE advertisements 
                      SET ad_title='$ad_title', ad_link='$ad_link', 
                          ad_description='$ad_description', ad_status='$ad_status', ad_position='$ad_position'
                      WHERE ad_id='$ad_id'";
    }

    $run_update = mysqli_query($con, $update_ad);

    if ($run_update) {
        echo "<script>alert('Advertisement updated successfully!');</script>";
        echo "<script>window.open('index.php?advertisement','_self')</script>";
    } else {
        echo "<script>alert('Error updating advertisement.');</script>";
    }
}
?>
