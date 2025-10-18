<?php
error_reporting(E_ALL);
ini_set('display_errors', 1);

if (!isset($_SESSION['admin_email'])) {
    echo "<script>window.open('login.php','_self')</script>";
    exit();
} else {

include("includes/db.php");

// Initialize empty defaults
$p_cat_id = $p_cat_title = $p_cat_top = $p_cat_image = $new_p_cat_image = "";

// ✅ Load data if edit_p_cat is set
if (isset($_GET['edit_p_cat'])) {
    $edit_p_cat_id = $_GET['edit_p_cat'];

    $edit_p_cat_query = "SELECT * FROM product_categories WHERE p_cat_id='$edit_p_cat_id'";
    $run_edit = mysqli_query($con, $edit_p_cat_query);

    if ($run_edit && mysqli_num_rows($run_edit) > 0) {
        $row_edit = mysqli_fetch_array($run_edit);
        $p_cat_id = $row_edit['p_cat_id'];
        $p_cat_title = $row_edit['p_cat_title'];
        $p_cat_top = $row_edit['p_cat_top'];
        $p_cat_image = $row_edit['p_cat_image'];
        $new_p_cat_image = $p_cat_image;
    }
}
?>

<div class="row">
    <div class="col-lg-12">
        <ol class="breadcrumb">
            <li><i class="fa fa-dashboard"></i> Dashboard / Edit Product Category</li>
        </ol>
    </div>
</div>

<div class="row">
    <div class="col-lg-12">
        <div class="panel panel-default">
            <div class="panel-heading">
                <h3 class="panel-title"><i class="fa fa-money fa-fw"></i> Edit Product Category</h3>
            </div>

            <div class="panel-body">
                <form class="form-horizontal" action="" method="post" enctype="multipart/form-data">

                    <!-- Category Title -->
                    <div class="form-group">
                        <label class="col-md-3 control-label">Product Category Title</label>
                        <div class="col-md-6">
                            <input type="text" name="p_cat_title" class="form-control" 
                                value="<?php echo htmlspecialchars($p_cat_title ?? '', ENT_QUOTES); ?>" required>
                        </div>
                    </div>

                    <!-- Show as Top -->
                    <div class="form-group">
                        <label class="col-md-3 control-label">Show as Top Product Category</label>
                        <div class="col-md-6">
                            <label>
                                <input type="radio" name="p_cat_top" value="yes" 
                                    <?php if ($p_cat_top === 'yes') echo "checked"; ?>> Yes
                            </label>
                            &nbsp;
                            <label>
                                <input type="radio" name="p_cat_top" value="no"
                                    <?php if ($p_cat_top === 'no' || empty($p_cat_top)) echo "checked"; ?>> No
                            </label>
                        </div>
                    </div>

                    <!-- Category Image -->
                    <div class="form-group">
                        <label class="col-md-3 control-label">Select Product Category Image</label>
                        <div class="col-md-6">
                            <input type="file" name="p_cat_image" class="form-control">
                            <br>
                            <?php if (!empty($p_cat_image)) { ?>
                                <img src="other_images/<?php echo htmlspecialchars($p_cat_image); ?>" width="70" height="70">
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
// ✅ Handle update
if (isset($_POST['update']) && !empty($p_cat_id)) {
    $p_cat_title = mysqli_real_escape_string($con, $_POST['p_cat_title']);
    $p_cat_top = mysqli_real_escape_string($con, $_POST['p_cat_top']);
    $p_cat_image = $_FILES['p_cat_image']['name'];
    $temp_name = $_FILES['p_cat_image']['tmp_name'];

    if (!empty($p_cat_image)) {
        move_uploaded_file($temp_name, "other_images/$p_cat_image");
    } else {
        $p_cat_image = $new_p_cat_image;
    }

    $update_p_cat = "
        UPDATE product_categories 
        SET 
            p_cat_title='$p_cat_title',
            p_cat_top='$p_cat_top',
            p_cat_image='$p_cat_image'
        WHERE p_cat_id='$p_cat_id'
    ";

    $run_p_cat = mysqli_query($con, $update_p_cat);

    if ($run_p_cat) {
        echo "<script>alert('Product Category has been Updated')</script>";
        echo "<script>window.open('index.php?view_p_cats','_self')</script>";
        exit();
    } else {
        echo "<div class='alert alert-danger'>Error updating: " . mysqli_error($con) . "</div>";
    }
}
?>

<?php } ?>
