<?php
error_reporting(E_ALL);
ini_set('display_errors', 1);
// dashboard.php
// Admin Dashboard page
include("includes/db.php");
?>

<div class="row" id="dashboard-stats">
  <?php
  // ================= DASHBOARD STATS SECTION =================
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

  <!-- Total Orders -->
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

<!-- SECOND ROW -->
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

  <!-- Total Coupons -->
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

<!-- ================= RECENT ORDERS TABLE ================= -->
<div class="row" id="orders-table">
  <div class="col-lg-12">
    <div class="panel panel-default">
      <div class="panel-heading">
        <h3 class="panel-title"><i class="fa fa-shopping-cart"></i> Recent Orders</h3>
      </div>
      <div class="panel-body">
        <div class="table-responsive">
          <table class="table table-bordered table-hover table-striped">
            <thead>
              <tr>
                <th>#</th>
                <th>Customer Email</th>
                <th>Contact</th>
                <th>Invoice No</th>
                <th>Qty</th>
                <th>Size</th>
                <th>Status</th>
              </tr>
            </thead>
            <tbody>
              <?php
              $get_orders = mysqli_query($con, "SELECT * FROM customer_orders ORDER BY order_id DESC LIMIT 5");
              $i = 0;
              while ($row_order = mysqli_fetch_assoc($get_orders)) {
                $i++;
                $c_id = $row_order['customer_id'];
                $get_customer = mysqli_query($con, "SELECT customer_email, customer_contact FROM customers WHERE customer_id='$c_id'");
                $row_customer = mysqli_fetch_assoc($get_customer);

                echo "
                  <tr>
                    <td>{$i}</td>
                    <td>{$row_customer['customer_email']}</td>
                    <td>{$row_customer['customer_contact']}</td>
                    <td>{$row_order['invoice_no']}</td>
                    <td>{$row_order['qty']}</td>
                    <td>{$row_order['size']}</td>
                    <td>{$row_order['order_status']}</td>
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

<!-- ================= AUTO REFRESH ================= -->
<script>
  // Refresh dashboard stats & recent orders every 10 seconds
  function refreshDashboard() {
    $("#dashboard-stats").load("dashboard.php #dashboard-stats>*", "");
    $("#orders-table").load("dashboard.php #orders-table>*", "");
  }
  setInterval(refreshDashboard, 10000);
</script>
