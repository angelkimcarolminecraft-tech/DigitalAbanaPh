<?php
if (!isset($_SESSION['admin_email'])) {
    echo "<script>window.open('login.php','_self')</script>";
    exit();
}
?>

<div class="row">
    <div class="col-lg-12">
        <ol class="breadcrumb">
            <li class="active">
                <i class="fa fa-dashboard"></i> Dashboard / Advertisements
            </li>
        </ol>
    </div>
</div>

<!-- Panel Starts -->
<div class="row">
    <div class="col-lg-12">
        <div class="panel panel-default">

            <div class="panel-heading">
                <h3 class="panel-title"><i class="fa fa-bullhorn"></i> Manage Advertisements</h3>
            </div>

            <div class="panel-body">

                <!-- Add Advertisement Form -->
                <form method="post" enctype="multipart/form-data">
                    <div class="form-group">
                        <label>Advertisement Title</label>
                        <input type="text" name="ad_title" class="form-control" required>
                    </div>

                    <div class="form-group">
                        <label>Advertisement Image</label>
                        <input type="file" name="ad_image" class="form-control" accept="image/*" required>
                    </div>

                    <div class="form-group">
                        <label>Advertisement Link (optional)</label>
                        <input type="text" name="ad_link" class="form-control" placeholder="https://example.com">
                    </div>

                    <div class="form-group">
                        <label>Advertisement Description</label>
                        <textarea name="ad_description" class="form-control" rows="4"></textarea>
                    </div>

                    <div class="form-group">
                        <label>Advertisement Position</label>
                        <select name="ad_position" class="form-control" required>
                            <option value="top_banner">Top Banner</option>
                            <option value="sidebar">Sidebar</option>
                            <option value="footer">Footer</option>
                        </select>
                    </div>

                    <div class="form-group">
                        <label>Status</label>
                        <select name="ad_status" class="form-control">
                            <option value="Active">Active</option>
                            <option value="Inactive">Inactive</option>
                        </select>
                    </div>

                    <div class="text-center">
                        <button type="submit" name="add_ad" class="btn btn-primary">
                            <i class="fa fa-plus"></i> Add Advertisement
                        </button>
                    </div>
                </form>
                <hr>

                <!-- Advertisement List -->
                <h4>Existing Advertisements</h4>
                <table class="table table-bordered table-hover">
                    <thead>
                        <tr>
                            <th>ID</th>
                            <th>Title</th>
                            <th>Image</th>
                            <th>Link</th>
                            <th>Description</th>
                            <th>Position</th>
                            <th>Status</th>
                            <th>Date Added</th>
                            <th>Action</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php
                        $get_ads = "SELECT * FROM advertisements ORDER BY ad_id DESC";
                        $run_ads = mysqli_query($con, $get_ads);

                        while ($row_ad = mysqli_fetch_array($run_ads)) {
                            $ad_id = $row_ad['ad_id'];
                            $ad_title = $row_ad['ad_title'];
                            $ad_image = $row_ad['ad_image'];
                            $ad_link = $row_ad['ad_link'];
                            $ad_description = $row_ad['ad_description'];
                            $ad_status = $row_ad['ad_status'];
                            $ad_position = $row_ad['ad_position'];
                            $date_added = $row_ad['date_added'];
                            ?>
                            <tr>
                                <td><?php echo $ad_id; ?></td>
                                <td><?php echo $ad_title; ?></td>
                                <td><img src="ad_images/<?php echo $ad_image; ?>" width="80" height="50"></td>
                                <td>
                                    <?php if (!empty($ad_link)) { ?>
                                        <a href="<?php echo $ad_link; ?>" target="_blank"><?php echo $ad_link; ?></a>
                                    <?php } else {
                                        echo "-";
                                    } ?>
                                </td>
                                <td><?php echo $ad_description; ?></td>
                                <td><?php echo ucfirst(str_replace('_', ' ', $ad_position)); ?></td>
                                <td><?php echo $ad_status; ?></td>
                                <td><?php echo $date_added; ?></td>

                                <td><a href="index.php?edit_ad=<?php echo $ad_id; ?>" class="btn btn-warning btn-sm">
                                        <i class="fa fa-pencil"></i> Edit
                                    </a>
                                </td>
                                <td>
                                    <a href="index.php?delete_ad=<?php echo $ad_id; ?>" class="btn btn-danger btn-sm"
                                        onclick="return confirm('Are you sure you want to delete this advertisement?');">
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

<?php
// ====== Handle Add Advertisement Form ======
if (isset($_POST['add_ad'])) {
    $ad_title = mysqli_real_escape_string($con, $_POST['ad_title']);
    $ad_link = mysqli_real_escape_string($con, $_POST['ad_link']);
    $ad_description = mysqli_real_escape_string($con, $_POST['ad_description']);
    $ad_status = $_POST['ad_status'];
    $ad_position = $_POST['ad_position'];

    $ad_image = $_FILES['ad_image']['name'];
    $ad_image_tmp = $_FILES['ad_image']['tmp_name'];

    // Create folder if it doesn’t exist
    if (!file_exists("ad_images")) {
        mkdir("ad_images");
    }

    // Move uploaded image
    move_uploaded_file($ad_image_tmp, "ad_images/$ad_image");

    // Insert into DB
    $insert_ad = "INSERT INTO advertisements (ad_title, ad_image, ad_link, ad_description, ad_status, ad_position, date_added)
                  VALUES ('$ad_title', '$ad_image', '$ad_link', '$ad_description', '$ad_status', '$ad_position', NOW())";

    $run_ad = mysqli_query($con, $insert_ad);

    if ($run_ad) {
        echo "<script>alert('Advertisement added successfully!');</script>";
        echo "<script>window.open('index.php?advertisement','_self')</script>";
    } else {
        echo "<script>alert('Error adding advertisement.');</script>";
    }
}
?>