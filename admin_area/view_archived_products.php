<?php
if(!isset($_SESSION['admin_email'])){
    echo "<script>window.open('login.php','_self')</script>";
    exit();
}

include("includes/db.php");
?>

<div class="row">
    <div class="col-lg-12">
        <ol class="breadcrumb">
            <li class="active">
                <i class="fa fa-dashboard"></i> Dashboard / Archived Products
            </li>
        </ol>
    </div>
</div>

<div class="row">
    <div class="col-lg-12">
        <div class="panel panel-default">
            <div class="panel-heading d-flex justify-content-between align-items-center">
                <h3 class="panel-title"><i class="fa fa-archive"></i> Archived Products</h3>
                <a href="index.php?view_products" class="btn btn-primary btn-sm">
                    <i class="fa fa-arrow-left"></i> Back to Active Products
                </a>
            </div>

            <div class="panel-body">
                <div class="table-responsive">
                    <table class="table table-bordered table-hover table-striped">
                        <thead>
                            <tr>
                                <th>#</th>
                                <th>Title</th>
                                <th>Image</th>
                                <th>Price</th>
                                <th>Date</th>
                                <th>Restore</th>
                                <th>Delete Permanently</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php
                            $i = 0;
                            $get_archived = "SELECT * FROM products WHERE status='archived' ORDER BY product_id DESC";
                            $run_archived = mysqli_query($con, $get_archived);

                            while ($row = mysqli_fetch_array($run_archived)) {
                                $i++;
                                echo "
                                <tr>
                                    <td>$i</td>
                                    <td>{$row['product_title']}</td>
                                    <td><img src='product_images/{$row['product_img1']}' width='60' height='60'></td>
                                    <td>₱".number_format($row['product_price'])."</td>
                                    <td>{$row['date']}</td>
                                    <td>
                                        <a href='index.php?restore_product={$row['product_id']}' class='btn btn-success btn-sm'>
                                            <i class='fa fa-undo'></i> Restore
                                        </a>
                                    </td>
                                    <td>
                                        <a href='index.php?delete_product={$row['product_id']}' class='btn btn-danger btn-sm' onclick='return confirm(\"Delete this product permanently?\")'>
                                            <i class='fa fa-trash'></i> Delete
                                        </a>
                                    </td>
                                </tr>
                                ";
                            }
                            ?>
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>
</div>

<?php
// Restore product
if (isset($_GET['restore_product'])) {
    $restore_id = $_GET['restore_product'];
    mysqli_query($con, "UPDATE products SET status='product' WHERE product_id='$restore_id'");
    echo "<script>alert('✅ Product restored successfully!');window.open('index.php?view_archived_products','_self');</script>";
}

// Permanently delete
if (isset($_GET['delete_product'])) {
    $delete_id = $_GET['delete_product'];
    mysqli_query($con, "DELETE FROM products WHERE product_id='$delete_id'");
    echo "<script>alert('🗑️ Product permanently deleted.');window.open('index.php?view_archived_products','_self');</script>";
}
?>
