<?php
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

include("includes/db.php");

// Redirect if not logged in
if (!isset($_SESSION['admin_email'])) {
    echo "<script>window.open('login.php','_self')</script>";
    exit();
}
?>

<div class="row">
    <div class="col-lg-12">
        <ol class="breadcrumb">
            <li class="active">
                <i class="fa fa-dashboard"></i> Dashboard / Archive Center
            </li>
        </ol>
    </div>
</div>

<div class="row">
    <div class="col-lg-12">
        <div class="panel panel-default">
            <div class="panel-heading">
                <h3 class="panel-title">
                    <i class="fa fa-archive fa-fw"></i> Archived Products
                </h3>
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
                                <th>Keywords</th>
                                <th>Date</th>
                                <th>Restore</th>
                                <th>Delete</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php
                            $i = 0;
                            $get_archived = "SELECT * FROM products WHERE archived = 1 ORDER BY product_id DESC";
                            $run_archived = mysqli_query($con, $get_archived);

                            if (mysqli_num_rows($run_archived) > 0) {
                                while ($row = mysqli_fetch_array($run_archived)) {
                                    $i++;
                                    $id = $row['product_id'];
                                    $title = $row['product_title'];
                                    $image = $row['product_img1'];
                                    $price = $row['product_price'];
                                    $keywords = $row['product_keywords'];
                                    $date = $row['date'];

                                    echo "
                                    <tr>
                                        <td>$i</td>
                                        <td>$title</td>
                                        <td><img src='product_images/$image' width='60' height='60'></td>
                                        <td>₱" . number_format($price, 2) . "</td>
                                        <td>$keywords</td>
                                        <td>$date</td>
                                        <td>
                                            <a href='index.php?archive_center&restore_product=$id' class='btn btn-success btn-sm'>
                                                <i class='fa fa-undo'></i> Restore
                                            </a>
                                        </td>
                                        <td>
                                            <a href='index.php?archive_center&delete_product=$id' class='btn btn-danger btn-sm' onclick='return confirm(\"Permanently delete this product?\")'>
                                                <i class='fa fa-trash'></i> Delete
                                            </a>
                                        </td>
                                    </tr>
                                    ";
                                }
                            } else {
                                echo "<tr><td colspan='8' class='text-center text-muted'>No archived products found.</td></tr>";
                            }
                            ?>
                        </tbody>
                    </table>
                </div>

                <a href="index.php?view_products" class="btn btn-primary">
                    <i class="fa fa-arrow-left"></i> Back to Active Products
                </a>
            </div>
        </div>
    </div>
</div>

<?php
// ✅ Restore Product
if (isset($_GET['restore_product'])) {
    $id = (int)$_GET['restore_product'];
    $restore_query = "UPDATE products SET archived = 0 WHERE product_id = '$id'";
    $run_restore = mysqli_query($con, $restore_query);

    if ($run_restore) {
        echo "<script>alert('✅ Product restored successfully!');window.open('index.php?archive_center','_self');</script>";
    } else {
        echo "<script>alert('❌ Failed to restore product.');</script>";
    }
}

// ✅ Permanently Delete Product
if (isset($_GET['delete_product'])) {
    $id = (int)$_GET['delete_product'];
    $delete_query = "DELETE FROM products WHERE product_id = '$id'";
    $run_delete = mysqli_query($con, $delete_query);

    if ($run_delete) {
        echo "<script>alert('🗑️ Product permanently deleted!');window.open('index.php?archive_center','_self');</script>";
    } else {
        echo "<script>alert('❌ Failed to delete product.');</script>";
    }
}
?>
