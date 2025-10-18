<?php
if (!isset($_SESSION['admin_email'])) {
    echo "<script>window.open('login.php','_self')</script>";
    exit();
} else {
?>

<div class="row">
  <div class="col-lg-12">
    <ol class="breadcrumb">
      <li class="active">
        <i class="fa fa-dashboard"></i> Dashboard / View Orders
      </li>
    </ol>
  </div>
</div>

<div class="row">
  <div class="col-lg-12">
    <div class="panel panel-default">
      <div class="panel-heading">
        <h3 class="panel-title">
          <i class="fa fa-money fa-fw"></i> View Orders
        </h3>
      </div>

      <div class="panel-body">
        <div class="table-responsive">
          <table class="table table-bordered table-hover table-striped">
            <thead>
              <tr>
                <th>#</th>
                <th>Customer</th>
                <th>Invoice</th>
                <th>Product</th>
                <th>Qty</th>
                <th>Size</th>
                <th>Order Date</th>
                <th>Total Amount</th>
                <th>Status</th>
                <th>Action</th>
              </tr>
            </thead>

            <tbody>
              <?php
              $i = 0;
              $get_orders = "SELECT * FROM pending_orders";
              $run_orders = mysqli_query($con, $get_orders);

              if ($run_orders && mysqli_num_rows($run_orders) > 0) {
                while ($row_orders = mysqli_fetch_array($run_orders)) {

                  $order_id = $row_orders['order_id'];
                  $c_id = $row_orders['customer_id'];
                  $invoice_no = $row_orders['invoice_no'];
                  $product_id = $row_orders['product_id'];
                  $qty = $row_orders['qty'];
                  $size = $row_orders['size'];
                  $order_status = $row_orders['order_status'];

                  // Get product details
                  $product_title = 'Unknown Product';
                  $get_products = "SELECT * FROM products WHERE product_id='$product_id'";
                  $run_products = mysqli_query($con, $get_products);
                  if ($run_products && mysqli_num_rows($run_products) > 0) {
                    $row_products = mysqli_fetch_array($run_products);
                    $product_title = $row_products['product_title'];
                  }

                  // Get customer details
                  $customer_email = 'N/A';
                  $get_customer = "SELECT * FROM customers WHERE customer_id='$c_id'";
                  $run_customer = mysqli_query($con, $get_customer);
                  if ($run_customer && mysqli_num_rows($run_customer) > 0) {
                    $row_customer = mysqli_fetch_array($run_customer);
                    $customer_email = $row_customer['customer_email'];
                  }

                  // Get order details
                  $order_date = 'N/A';
                  $due_amount = 0;
                  $get_customer_order = "SELECT * FROM customer_orders WHERE order_id='$order_id'";
                  $run_customer_order = mysqli_query($con, $get_customer_order);
                  if ($run_customer_order && mysqli_num_rows($run_customer_order) > 0) {
                    $row_customer_order = mysqli_fetch_array($run_customer_order);
                    $order_date = $row_customer_order['order_date'];
                    $due_amount = $row_customer_order['due_amount'];
                  }

                  $i++;
              ?>
                  <tr>
                    <td><?php echo $i; ?></td>
                    <td><?php echo htmlspecialchars($customer_email); ?></td>
                    <td bgcolor="orange"><?php echo htmlspecialchars($invoice_no); ?></td>
                    <td><?php echo htmlspecialchars($product_title); ?></td>
                    <td><?php echo htmlspecialchars($qty); ?></td>
                    <td><?php echo htmlspecialchars($size); ?></td>
                    <td><?php echo htmlspecialchars($order_date); ?></td>
                    <td><?php echo format_price($due_amount); ?></td>

                    <td>
                      <form method="post" action="update_order_status.php" style="margin:0;">
                        <input type="hidden" name="order_id" value="<?php echo $order_id; ?>">
                        <select name="order_status" onchange="this.form.submit()" class="form-control"
                          style="padding:2px; font-size:13px;
                            <?php echo ($order_status == 'completed') ? 'color:green;' : 'color:red;'; ?>">
                          <option value="pending" <?php if ($order_status == 'pending') echo 'selected'; ?>>Pending</option>
                          <option value="completed" <?php if ($order_status == 'completed') echo 'selected'; ?>>Completed</option>
                        </select>
                      </form>
                    </td>

                    <td>
                      <a href="index.php?order_delete=<?php echo $order_id; ?>" class="text-danger">
                        <i class="fa fa-trash-o"></i> Delete
                      </a>
                    </td>
                  </tr>
              <?php
                }
              } else {
                echo "<tr><td colspan='10' class='text-center text-muted'>No orders found.</td></tr>";
              }
              ?>
            </tbody>
          </table>
        </div>
      </div>
    </div>
  </div>
</div>

<?php } ?>
