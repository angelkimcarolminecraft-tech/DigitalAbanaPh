<?php
include("includes/db.php");

if (isset($_GET['delete_cat'])) {
    $delete_id = $_GET['delete_cat'];
    $delete_query = "DELETE FROM categories WHERE cat_id='$delete_id'";
    $run_delete = mysqli_query($con, $delete_query);

    if ($run_delete) {
        echo "<script>alert('Category has been deleted successfully!')</script>";
        echo "<script>window.open('index.php?view_cats','_self')</script>";
    }
}
?>
