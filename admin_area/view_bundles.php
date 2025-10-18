<?php
if (!isset($_SESSION['admin_email'])) {
  echo "<script>window.open('login.php','_self')</script>";
  exit();
} else {
?>

<div class="row"><!-- 1 row Starts -->
  <div class="col-lg-12">
    <ol class="breadcrumb">
      <li class="active">
        <i class="fa fa-dashboard"></i> Dashboard / View Bundles
      </li>
    </ol>
  </div>
</div><!-- 1 row Ends -->

<div class="row"><!-- 2 row Starts -->
  <div class="col-lg-12">
    <div class="panel panel-default">
      <div class="panel-heading">
        <h3 class="panel-title">
          <i class="fa fa-money fa-fw"></i> View Bundles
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
                <th>Sold</th>
                <th>Keywords</th>
                <th>Date</th>
                <th>Delete</th>
                <th>Edit</th>
              </tr>
            </thead>

            <tbody>
              <?php
              $i = 0;
              $get_pro = "SELECT * FROM products WHERE status='bundle'";
              $run_pro = mysqli_query($con, $get_pro);

              while ($row_pro = mysqli_fetch_array($run_pro)) {
                $pro_id = $row_pro['product_id'];
                $pro_title = $row_pro['product_title'];
                $pro_image = $row_pro['product_img1'];
                $pro_price = $row_pro['product_price'];
                $pro_keywords = $row_pro['product_keywords'];
                $pro_date = $row_pro['date'];
                $i++;
              ?>
                <tr>
                  <td><?php echo $i; ?></td>
                  <td><?php echo htmlspecialchars($pro_title); ?></td>
                  <td><img src="product_images/<?php echo $pro_image; ?>" width="60" height="60"></td>
                  <td>₱<?php echo number_format($pro_price, 2); ?></td>
                  <td>
                    <?php
                    $get_sold = "SELECT * FROM pending_orders WHERE product_id='$pro_id'";
                    $run_sold = mysqli_query($con, $get_sold);
                    echo mysqli_num_rows($run_sold);
                    ?>
                  </td>
                  <td><?php echo htmlspecialchars($pro_keywords); ?></td>
                  <td><?php echo htmlspecialchars($pro_date); ?></td>
                  <td>
                    <a href="index.php?delete_bundle=<?php echo $pro_id; ?>" class="text-danger">
                      <i class="fa fa-trash-o"></i> Delete
                    </a>
                  </td>
                  <td>
                    <a href="index.php?edit_bundle=<?php echo $pro_id; ?>" class="text-info">
                      <i class="fa fa-pencil"></i> Edit
                    </a>
                  </td>
                </tr>
              <?php } ?>
            </tbody>
          </table>
        </div><!-- table-responsive Ends -->
      </div><!-- panel-body Ends -->
    </div><!-- panel Ends -->
  </div><!-- col-lg-12 Ends -->
</div><!-- 2 row Ends -->

<?php } ?>
