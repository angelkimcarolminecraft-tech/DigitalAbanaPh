<?php
include("includes/db.php");

// Fetch live counts
$count_products = mysqli_num_rows(mysqli_query($con, "SELECT * FROM products"));
$count_customers = mysqli_num_rows(mysqli_query($con, "SELECT * FROM customers"));
$count_p_categories = mysqli_num_rows(mysqli_query($con, "SELECT * FROM product_categories"));
$count_total_orders = mysqli_num_rows(mysqli_query($con, "SELECT * FROM customer_orders"));
$count_pending_orders = mysqli_num_rows(mysqli_query($con, "SELECT * FROM customer_orders WHERE LOWER(order_status)='pending'"));
$count_completed_orders = mysqli_num_rows(mysqli_query($con, "SELECT * FROM customer_orders WHERE LOWER(order_status)='completed'"));
$count_coupons = mysqli_num_rows(mysqli_query($con, "SELECT * FROM coupons"));

$row = mysqli_fetch_assoc(mysqli_query($con, "SELECT SUM(due_amount) AS total FROM customer_orders WHERE LOWER(order_status)='completed'"));
$count_total_earnings = $row['total'] ?? 0;
?>

<div class="row">
  <!-- Products -->
  <div class="col-lg-3 col-md-6">
    <div class="panel panel-primary">
      <div class="panel-heading">
        <div class="row">
          <div class="col-xs-3"><i class="fa fa-tasks fa-5x"></i></div>
          <div class="col-xs-9 text-right">
            <div class="huge"><?php echo $count_products; ?></div>
            <div>Products</div>
          </div>
        </div>
      </div>
      <a href="index.php?view_products">
        <div class="panel-footer">
          <span class="pull-left">View Details</span>
          <span class="pull-right"><i class="fa fa-arrow-circle-right"></i></span>
          <div class="clearfix"></div>
        </div>
      </a>
    </div>
  </div>

  <!-- Customers -->
  <div class="col-lg-3 col-md-6">
    <div class="panel panel-green">
      <div class="panel-heading">
        <div class="row">
          <div class="col-xs-3"><i class="fa fa-users fa-5x"></i></div>
          <div class="col-xs-9 text-right">
            <div class="huge"><?php echo $count_customers; ?></div>
            <div>Customers</div>
          </div>
        </div>
      </div>
      <a href="index.php?view_customers">
        <div class="panel-footer">
          <span class="pull-left">View Details</span>
          <span class="pull-right"><i class="fa fa-arrow-circle-right"></i></span>
          <div class="clearfix"></div>
        </div>
      </a>
    </div>
  </div>

  <!-- Product Categories -->
  <div class="col-lg-3 col-md-6">
    <div class="panel panel-yellow">
      <div class="panel-heading">
        <div class="row">
          <div class="col-xs-3"><i class="fa fa-tags fa-5x"></i></div>
          <div class="col-xs-9 text-right">
            <div class="huge"><?php echo $count_p_categories; ?></div>
            <div>Product Categories</div>
          </div>
        </div>
      </div>
      <a href="index.php?view_p_cats">
        <div class="panel-footer">
          <span class="pull-left">View Details</span>
          <span class="pull-right"><i class="fa fa-arrow-circle-right"></i></span>
          <div class="clearfix"></div>
        </div>
      </a>
    </div>
  </div>

  <!-- Orders -->
  <div class="col-lg-3 col-md-6">
    <div class="panel panel-red">
      <div class="panel-heading">
        <div class="row">
          <div class="col-xs-3"><i class="fa fa-shopping-cart fa-5x"></i></div>
          <div class="col-xs-9 text-right">
            <div class="huge"><?php echo $count_total_orders; ?></div>
            <div>Total Orders</div>
          </div>
        </div>
      </div>
      <a href="index.php?view_orders">
        <div class="panel-footer">
          <span class="pull-left">View Details</span>
          <span class="pull-right"><i class="fa fa-arrow-circle-right"></i></span>
          <div class="clearfix"></div>
        </div>
      </a>
    </div>
  </div>
</div>

<div class="row">
  <!-- Total Earnings -->
  <div class="col-lg-3 col-md-6">
    <div class="panel panel-success">
      <div class="panel-heading">
        <div class="row">
          <div class="col-xs-3"><i class="fa fa-money fa-5x"></i></div>
          <div class="col-xs-9 text-right">
            <div class="huge">₱<?php echo number_format($count_total_earnings, 2); ?></div>
            <div>Total Earnings</div>
          </div>
        </div>
      </div>
      <a href="index.php?view_orders">
        <div class="panel-footer">
          <span class="pull-left">View Details</span>
          <span class="pull-right"><i class="fa fa-arrow-circle-right"></i></span>
          <div class="clearfix"></div>
        </div>
      </a>
    </div>
  </div>

  <!-- Pending Orders -->
  <div class="col-lg-3 col-md-6">
    <div class="panel panel-warning">
      <div class="panel-heading">
        <div class="row">
          <div class="col-xs-3"><i class="fa fa-spinner fa-5x"></i></div>
          <div class="col-xs-9 text-right">
            <div class="huge"><?php echo $count_pending_orders; ?></div>
            <div>Pending Orders</div>
          </div>
        </div>
      </div>
      <a href="index.php?view_orders">
        <div class="panel-footer">
          <span class="pull-left">View Details</span>
          <span class="pull-right"><i class="fa fa-arrow-circle-right"></i></span>
          <div class="clearfix"></div>
        </div>
      </a>
    </div>
  </div>

  <!-- Completed Orders -->
  <div class="col-lg-3 col-md-6">
    <div class="panel panel-info">
      <div class="panel-heading">
        <div class="row">
          <div class="col-xs-3"><i class="fa fa-check fa-5x"></i></div>
          <div class="col-xs-9 text-right">
            <div class="huge"><?php echo $count_completed_orders; ?></div>
            <div>Completed Orders</div>
          </div>
        </div>
      </div>
      <a href="index.php?view_orders">
        <div class="panel-footer">
          <span class="pull-left">View Details</span>
          <span class="pull-right"><i class="fa fa-arrow-circle-right"></i></span>
          <div class="clearfix"></div>
        </div>
      </a>
    </div>
  </div>

  <!-- Coupons -->
  <div class="col-lg-3 col-md-6">
    <div class="panel panel-danger">
      <div class="panel-heading">
        <div class="row">
          <div class="col-xs-3"><i class="fa fa-percent fa-5x"></i></div>
          <div class="col-xs-9 text-right">
            <div class="huge"><?php echo $count_coupons; ?></div>
            <div>Total Coupons</div>
          </div>
        </div>
      </div>
      <a href="index.php?view_coupons">
        <div class="panel-footer">
          <span class="pull-left">View Details</span>
          <span class="pull-right"><i class="fa fa-arrow-circle-right"></i></span>
          <div class="clearfix"></div>
        </div>
      </a>
    </div>
  </div>
</div>
