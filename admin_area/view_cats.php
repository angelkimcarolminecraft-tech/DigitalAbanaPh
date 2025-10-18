<?php
if (!isset($_SESSION['admin_email'])) {
    echo "<script>window.open('login.php','_self')</script>";
    exit();
}

include("includes/db.php");
?>

<div class="row">
    <div class="col-lg-12">
        <ol class="breadcrumb">
            <li><i class="fa fa-dashboard"></i> Dashboard / View Categories</li>
        </ol>
    </div>
</div>

<div class="row">
    <div class="col-lg-12">
        <div class="panel panel-default">
            <div class="panel-heading">
                <h3 class="panel-title"><i class="fa fa-list fa-fw"></i> View Categories</h3>
            </div>

            <div class="panel-body">
                <div class="table-responsive">
                    <table class="table table-bordered table-hover table-striped">
                        <thead>
                            <tr>
                                <th>ID</th>
                                <th>Category Title</th>
                                <th>Top Category</th>
                                <th>Category Image</th>
                                <th>Actions</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php
                            $get_cats = "SELECT * FROM categories";
                            $run_cats = mysqli_query($con, $get_cats);

                            while ($row = mysqli_fetch_assoc($run_cats)) {
                                $cat_id = $row['cat_id'];
                                $cat_title = $row['cat_title'];
                                $cat_top = $row['cat_top'];
                                $cat_image = $row['cat_image'];
                            ?>
                                <tr>
                                    <td><?php echo $cat_id; ?></td>
                                    <td><?php echo htmlspecialchars($cat_title); ?></td>
                                    <td><?php echo $cat_top === 'yes' ? 'Yes' : 'No'; ?></td>
                                    <td>
                                        <?php if (!empty($cat_image)) { ?>
                                            <img src="other_images/<?php echo $cat_image; ?>" width="70" height="70" style="border-radius:6px;">
                                        <?php } else { ?>
                                            <span class="text-muted">No Image</span>
                                        <?php } ?>
                                    </td>
                                    <td>
                                        <a href="index.php?edit_cat=<?php echo $cat_id; ?>" class="btn btn-warning btn-sm">
                                            <i class="fa fa-edit"></i> Edit
                                        </a>
                                        <a href="index.php?delete_cat=<?php echo $cat_id; ?>" class="btn btn-danger btn-sm" onclick="return confirm('Are you sure you want to delete this category?');">
                                            <i class="fa fa-trash"></i> Delete
                                        </a>
                                    </td>
                                </tr>
                            <?php } ?>
                        </tbody>
                    </table>
                </div>
            </div>

        </div>
    </div>
</div>
