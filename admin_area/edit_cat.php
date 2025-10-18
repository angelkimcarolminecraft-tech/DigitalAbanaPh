<?php
if (!isset($_SESSION['admin_email'])) {
    echo "<script>window.open('login.php','_self')</script>";
    exit();
}

include("includes/db.php");

// ✅ Load category data
if (isset($_GET['edit_cat'])) {
    $edit_cat_id = $_GET['edit_cat'];
    $get_cat = "SELECT * FROM categories WHERE cat_id='$edit_cat_id'";
    $run_cat = mysqli_query($con, $get_cat);
    $row_cat = mysqli_fetch_assoc($run_cat);

    $cat_id = $row_cat['cat_id'];
    $cat_title = $row_cat['cat_title'];
    $cat_top = $row_cat['cat_top'];
    $cat_image = $row_cat['cat_image'];
}
?>

<div class="row">
    <div class="col-lg-12">
        <ol class="breadcrumb">
            <li><i class="fa fa-dashboard"></i> Dashboard / Edit Category</li>
        </ol>
    </div>
</div>

<div class="row">
    <div class="col-lg-12">
        <div class="panel panel-default">
            <div class="panel-heading">
                <h3 class="panel-title"><i class="fa fa-edit fa-fw"></i> Edit Category</h3>
            </div>

            <div class="panel-body">
                <form class="form-horizontal" action="" method="post" enctype="multipart/form-data">

                    <!-- Title -->
                    <div class="form-group">
                        <label class="col-md-3 control-label">Category Title</label>
                        <div class="col-md-6">
                            <input type="text" name="cat_title" class="form-control"
                                   value="<?php echo htmlspecialchars($cat_title); ?>" required>
                        </div>
                    </div>

                    <!-- Top Category -->
                    <div class="form-group">
                        <label class="col-md-3 control-label">Show as Top Category</label>
                        <div class="col-md-6">
                            <label><input type="radio" name="cat_top" value="yes" <?php if ($cat_top == 'yes') echo 'checked'; ?>> Yes</label>
                            <label><input type="radio" name="cat_top" value="no" <?php if ($cat_top == 'no') echo 'checked'; ?>> No</label>
                        </div>
                    </div>

                    <!-- Image -->
                    <div class="form-group">
                        <label class="col-md-3 control-label">Select Category Image</label>
                        <div class="col-md-6">
                            <input type="file" name="cat_image" class="form-control">
                            <br>
                            <?php if (!empty($cat_image)) { ?>
                                <img src="other_images/<?php echo $cat_image; ?>" width="70" height="70" style="border-radius:6px;">
                            <?php } else { ?>
                                <span class="text-muted">No Image Uploaded</span>
                            <?php } ?>
                        </div>
                    </div>

                    <!-- Submit -->
                    <div class="form-group">
                        <label class="col-md-3 control-label"></label>
                        <div class="col-md-6">
                            <input type="submit" name="update" value="Update Now" class="btn btn-primary form-control">
                        </div>
                    </div>

                </form>
            </div>
        </div>
    </div>
</div>

<?php
// ✅ Update Logic
if (isset($_POST['update'])) {
    $cat_title = mysqli_real_escape_string($con, $_POST['cat_title']);
    $cat_top = mysqli_real_escape_string($con, $_POST['cat_top']);

    $cat_image = $_FILES['cat_image']['name'];
    $temp_name = $_FILES['cat_image']['tmp_name'];

    if (!empty($cat_image)) {
        move_uploaded_file($temp_name, "other_images/$cat_image");
    } else {
        $cat_image = $row_cat['cat_image'];
    }

    $update_cat = "
        UPDATE categories 
        SET cat_title='$cat_title', cat_top='$cat_top', cat_image='$cat_image' 
        WHERE cat_id='$cat_id'
    ";

    $run_update = mysqli_query($con, $update_cat);

    if ($run_update) {
        echo "<script>alert('Category has been updated successfully!')</script>";
        echo "<script>window.open('index.php?view_cats','_self')</script>";
    } else {
        echo "<script>alert('Error updating category.')</script>";
    }
}
?>
