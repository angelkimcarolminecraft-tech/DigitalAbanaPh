<?php
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

include("includes/db.php");

if (!isset($_SESSION['admin_email'])) {
    echo "<script>window.open('login.php','_self')</script>";
    exit();
}
?>

<div class="row">
    <div class="col-lg-12">
        <ol class="breadcrumb">
            <li class="active">
                <i class="fa fa-dashboard"></i> Dashboard / View Product Categories
            </li>
        </ol>
    </div>
</div>

<div class="row">
 <div class="col-lg-12">
  <div class="panel panel-default">
   <div class="panel-heading">
    <h3 class="panel-title"><i class="fa fa-tags"></i> View Product Categories</h3>
   </div>

   <div class="panel-body">
    <div class="table-responsive">
     <table class="table table-bordered table-hover table-striped">
      <thead>
       <tr>
        <th>Actions</th>
        <th>#</th>
        <th>Product Category Title</th>
        <th>Top Category</th>
        <th>Image</th>
       </tr>
      </thead>
      <tbody>
      <?php
      $i = 0;
      $get_p_cats = "SELECT * FROM product_categories ORDER BY p_cat_id DESC";
      $run_p_cats = mysqli_query($con, $get_p_cats);

      if (!$run_p_cats) {
          echo "<tr><td colspan='5' class='text-danger'>Query failed: " . mysqli_error($con) . "</td></tr>";
      } elseif (mysqli_num_rows($run_p_cats) == 0) {
          echo "<tr><td colspan='5' class='text-center text-muted'>No product categories found.</td></tr>";
      } else {
          while ($row_p_cats = mysqli_fetch_assoc($run_p_cats)) {
              $i++;
              $p_cat_id = $row_p_cats['p_cat_id'];
              $p_cat_title = $row_p_cats['p_cat_title'];
              $p_cat_top = $row_p_cats['p_cat_top'];
              $p_cat_image = $row_p_cats['p_cat_image'];
              ?>
              <tr>
                  <td>
                      <a href="index.php?edit_p_cat=<?php echo $p_cat_id; ?>" class="btn btn-sm btn-primary">
                          <i class="fa fa-edit"></i> Edit
                      </a>
                      <a href="index.php?delete_p_cat=<?php echo $p_cat_id; ?>" class="btn btn-sm btn-danger" onclick="return confirm('Delete this product category?');">
                          <i class="fa fa-trash"></i> Delete
                      </a>
                  </td>
                  <td><?php echo $i; ?></td>
                  <td><?php echo htmlspecialchars($p_cat_title); ?></td>
                  <td>
                      <?php if ($p_cat_top === 'yes'): ?>
                          <span class="label label-success">Yes</span>
                      <?php else: ?>
                          <span class="label label-default">No</span>
                      <?php endif; ?>
                  </td>
                  <td>
                      <?php if (!empty($p_cat_image) && file_exists("other_images/$p_cat_image")): ?>
                          <img src="other_images/<?php echo htmlspecialchars($p_cat_image); ?>" width="60" height="60" style="border-radius:6px;">
                      <?php else: ?>
                          <small class="text-muted">No image</small>
                      <?php endif; ?>
                  </td>
              </tr>
              <?php
          }
      }
      ?>
      </tbody>
     </table>
    </div>
   </div>
  </div>
 </div>
</div>
