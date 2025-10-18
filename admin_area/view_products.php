<?php
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

if (!isset($_SESSION['admin_email'])) {
    echo "<script>window.open('login.php','_self')</script>";
    exit();
}

include("includes/db.php");
?>

<div class="row">
    <div class="col-lg-12">
        <ol class="breadcrumb">
            <li class="active">
                <i class="fa fa-dashboard"></i> Dashboard / View Products
            </li>
        </ol>
    </div>
</div>

<div class="row">
    <div class="col-lg-12">
        <div class="panel panel-default">
            <div class="panel-heading">
                <h3 class="panel-title">
                    <i class="fa fa-money fa-fw"></i> View Active Products
                </h3>
            </div>

            <div class="panel-body">
                <div class="table-responsive">
                    <form method="post" action="">
                        <table class="table table-bordered table-hover table-striped">
                            <thead>
                                <tr>
                                    <th>#</th>
                                    <th>Title</th>
                                    <th>Image</th>
                                    <th>Price</th>
                                    <th>Quantity</th>
                                    <th>Sold</th>
                                    <th>Keywords</th>
                                    <th>Date</th>
                                    <th>Archive</th>
                                    <th>Edit</th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php
                                $i = 0;
                                $get_pro = "SELECT * FROM products WHERE archived = 0 ORDER BY product_id DESC";
                                $run_pro = mysqli_query($con, $get_pro);

                                while ($row_pro = mysqli_fetch_array($run_pro)) {
                                    $pro_id = $row_pro['product_id'];
                                    $pro_title = $row_pro['product_title'];
                                    $pro_image = $row_pro['product_img1'];
                                    $pro_price = $row_pro['product_price'];
                                    $pro_quantity = $row_pro['product_quantity'];
                                    $pro_keywords = $row_pro['product_keywords'];
                                    $pro_date = $row_pro['date'];
                                    $i++;

                                    echo "
                                    <tr>
                                        <td>$i</td>
                                        <td>$pro_title</td>
                                        <td><img src='product_images/$pro_image' width='60' height='60'></td>
                                        <td>₱" . number_format($pro_price, 2) . "</td>
                                        <td style='width:100px;'>
                                            <input type='number' name='quantities[$pro_id]' value='$pro_quantity' class='form-control input-sm' min='0'>
                                        </td>
                                        <td>";
                                            $get_sold = "SELECT * FROM pending_orders WHERE product_id='$pro_id'";
                                            $run_sold = mysqli_query($con, $get_sold);
                                            echo mysqli_num_rows($run_sold);
                                        echo "</td>
                                        <td>$pro_keywords</td>
                                        <td>$pro_date</td>
                                        <td>
                                            <a href='index.php?view_products&archive_product=$pro_id' 
                                               class='btn btn-danger btn-sm' 
                                               onclick='return confirm(\"Are you sure you want to move this product to the archive?\")'>
                                               <i class='fa fa-archive'></i>
                                            </a>
                                        </td>
                                        <td>
                                            <a href='index.php?edit_product=$pro_id' class='btn btn-info btn-sm'>
                                                <i class='fa fa-pencil'></i>
                                            </a>
                                        </td>
                                    </tr>
                                    ";
                                }
                                ?>
                            </tbody>
                        </table>

                        <button type="submit" name="update_quantities" class="btn btn-success">
                            <i class="fa fa-save"></i> Update Quantities
                        </button>
                        <a href="index.php?archive_center&type=products" class="btn btn-secondary">
                            <i class="fa fa-archive"></i> Go to Archive Center
                        </a>
                    </form>
                </div>
            </div>
        </div>
    </div>
</div>

<?php
// --- Update quantities ---
if (isset($_POST['update_quantities']) && !empty($_POST['quantities'])) {
    foreach ($_POST['quantities'] as $pid => $qty) {
        $pid = (int)$pid;
        $qty = (int)$qty;
        mysqli_query($con, "UPDATE products SET product_quantity = $qty WHERE product_id = $pid");
    }
    echo "<script>alert('✅ Product quantities updated successfully!'); window.open('index.php?view_products','_self');</script>";
}

// --- Archive product handler ---
if (isset($_GET['archive_product'])) {
    $product_id = (int)$_GET['archive_product'];
    $archive_query = "UPDATE products SET archived = 1 WHERE product_id = '$product_id'";
    $run_archive = mysqli_query($con, $archive_query);

    if ($run_archive) {
        echo "<script>
            alert('✅ Product moved to Archive Center successfully!');
            window.open('index.php?view_products','_self');
        </script>";
    } else {
        echo "<script>alert('❌ Failed to move product to Archive Center');</script>";
    }
}
?>
