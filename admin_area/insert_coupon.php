<?php
// Only start session if not active
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

include("includes/db.php");

// Show errors during development (remove/disable on production)
error_reporting(E_ALL);
ini_set('display_errors', 1);

if (!isset($_SESSION['admin_email'])) {
    echo "<script>window.open('login.php','_self')</script>";
    exit();
}
?>

<div class="row">
    <div class="col-lg-12">
        <ol class="breadcrumb">
            <li class="active">
                <i class="fa fa-dashboard"></i> Dashboard / Insert Coupon
            </li>
        </ol>
    </div>
</div>

<div class="row">
    <div class="col-lg-12">
        <div class="panel panel-default">
            <div class="panel-heading">
                <h3 class="panel-title"><i class="fa fa-money fa-fw"></i> Insert Coupon</h3>
            </div>

            <div class="panel-body">
                <form class="form-horizontal" method="post" action="">
                    <!-- Coupon Title -->
                    <div class="form-group row">
                        <label class="col-md-3 control-label">Coupon Title</label>
                        <div class="col-md-6">
                            <input type="text" name="coupon_title" class="form-control" required>
                        </div>
                    </div>

                    <!-- Coupon Price -->
                    <div class="form-group row">
                        <label class="col-md-3 control-label">Coupon Price</label>
                        <div class="col-md-6">
                            <input type="number" step="0.01" name="coupon_price" class="form-control" required>
                        </div>
                    </div>

                    <!-- Coupon Code -->
                    <div class="form-group row">
                        <label class="col-md-3 control-label">Coupon Code</label>
                        <div class="col-md-6">
                            <input type="text" name="coupon_code" class="form-control" required>
                        </div>
                    </div>

                    <!-- Coupon Limit -->
                    <div class="form-group row">
                        <label class="col-md-3 control-label">Coupon Limit</label>
                        <div class="col-md-6">
                            <input type="number" name="coupon_limit" value="1" min="1" class="form-control" required>
                        </div>
                    </div>

                    <!-- Select Product or Bundle -->
                    <div class="form-group row">
                        <label class="col-md-3 control-label">Select Product or Bundle</label>
                        <div class="col-md-6">
                            <select name="product_id" class="form-control" required>
                                <option value="">-- Select Product or Bundle --</option>

                                <optgroup label="Products">
                                    <?php
                                    $get_p = "SELECT * FROM products WHERE status='product' AND archived=0";
                                    $run_p = mysqli_query($con, $get_p);
                                    while ($row_p = mysqli_fetch_array($run_p)) {
                                        echo "<option value='{$row_p['product_id']}'>{$row_p['product_title']}</option>";
                                    }
                                    ?>
                                </optgroup>

                                <optgroup label="Bundles">
                                    <?php
                                    $get_b = "SELECT * FROM products WHERE status='bundle' AND archived=0";
                                    $run_b = mysqli_query($con, $get_b);
                                    while ($row_b = mysqli_fetch_array($run_b)) {
                                        echo "<option value='{$row_b['product_id']}'>{$row_b['product_title']}</option>";
                                    }
                                    ?>
                                </optgroup>
                            </select>
                        </div>
                    </div>

                    <!-- Submit Button: visible and robust -->
                    <div class="form-group row">
                        <div class="col-md-offset-3 col-md-6">
                            <!-- btn-block to ensure full width across Bootstrap versions -->
                            <button type="submit" name="submit" class="btn btn-primary btn-block" style="display:inline-block; min-height:36px;">
                                <i class="fa fa-plus"></i> Insert Coupon
                            </button>
                        </div>
                    </div>
                </form>
            </div> <!-- panel-body -->
        </div> <!-- panel -->
    </div> <!-- col -->
</div> <!-- row -->

<?php
if (isset($_POST['submit'])) {
    $coupon_title = mysqli_real_escape_string($con, $_POST['coupon_title']);
    $coupon_price = mysqli_real_escape_string($con, $_POST['coupon_price']);
    $coupon_code  = mysqli_real_escape_string($con, $_POST['coupon_code']);
    $coupon_limit = (int) $_POST['coupon_limit'];
    $product_id   = (int) $_POST['product_id'];
    $coupon_used  = 0;

    // Check product exists and not archived
    $check_product = mysqli_query($con, "SELECT * FROM products WHERE product_id='$product_id' AND archived=0");
    if (mysqli_num_rows($check_product) == 0) {
        echo "<script>alert('❌ Selected product or bundle no longer exists.'); window.open('index.php?insert_coupon','_self');</script>";
        exit();
    }

    // Prevent duplicate coupon code or product assigned
    $check_coupons = mysqli_query($con, "SELECT * FROM coupons WHERE coupon_code='$coupon_code' OR product_id='$product_id'");
    if (mysqli_num_rows($check_coupons) > 0) {
        echo "<script>alert('⚠️ Coupon code or product already has an assigned coupon.');</script>";
    } else {
        $insert_coupon = "
            INSERT INTO coupons 
            (product_id, coupon_title, coupon_price, coupon_code, coupon_limit, coupon_used)
            VALUES ('$product_id', '$coupon_title', '$coupon_price', '$coupon_code', '$coupon_limit', '$coupon_used')
        ";
        if (mysqli_query($con, $insert_coupon)) {
            echo "<script>alert('✅ Coupon added successfully'); window.open('index.php?view_coupons','_self');</script>";
        } else {
            echo "<script>alert('❌ Database error. Please check logs.');</script>";
        }
    }
}
?>
