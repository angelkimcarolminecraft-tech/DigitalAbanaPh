<?php
if (!isset($_SESSION['customer_email'])) {
  echo "<script>window.open('../checkout.php','_self')</script>";
  exit();
}

$customer_session = $_SESSION['customer_email'];
$get_customer = "SELECT * FROM customers WHERE customer_email='$customer_session'";
$run_customer = mysqli_query($con, $get_customer);
$row_customer = mysqli_fetch_array($run_customer);
$customer_id = $row_customer['customer_id'];
?>

<center>
  <h1>My Orders</h1>
  <p class="lead">All your orders in one place.</p>
  <p class="text-muted">
    If you have any questions, please feel free to <a href="../contact.php">contact us</a>.
    Our customer service center is working 24/7.
  </p>
</center>

<hr>

<div class="table-responsive">
  <table class="table table-bordered table-hover">
    <thead>
      <tr>
        <th>#</th>
        <th>Amount</th>
        <th>Invoice</th>
        <th>Qty</th>
        <th>Size</th>
        <th>Order Date</th>
        <th>Status</th>
        <th>Action</th>
      </tr>
    </thead>
    <tbody>
      <?php
      $get_orders = "SELECT * FROM customer_orders WHERE customer_id='$customer_id' ORDER BY order_id DESC";
      $run_orders = mysqli_query($con, $get_orders);
      $i = 0;

      while ($row_orders = mysqli_fetch_array($run_orders)) {
        $order_id = $row_orders['order_id'];
        $due_amount = $row_orders['due_amount'];
        $invoice_no = $row_orders['invoice_no'];
        $qty = $row_orders['qty'];
        $size = $row_orders['size'];
        $order_date = substr($row_orders['order_date'], 0, 11);
        $order_status = $row_orders['order_status'];
        $i++;

        $status_display = ($order_status == 'pending')
          ? "<span class='badge bg-danger'>Unpaid</span>"
          : "<span class='badge bg-success'>Paid</span>";
      ?>
        <tr>
          <td><?php echo $i; ?></td>
          <td>$<?php echo $due_amount; ?></td>
          <td><?php echo $invoice_no; ?></td>
          <td><?php echo $qty; ?></td>
          <td><?php echo $size; ?></td>
          <td><?php echo $order_date; ?></td>
          <td><?php echo $status_display; ?></td>
          <td>
            <a href="confirm.php?order_id=<?php echo $order_id; ?>" target="_blank" class="btn btn-success btn-xs">
              Confirm If Paid
            </a>
            <?php if ($order_status != 'pending') { ?>
              <a href="order_details.php?order_id=<?php echo $order_id; ?>" class="btn btn-info btn-xs">
                View Details
              </a>
            <?php } ?>
          </td>
        </tr>
      <?php } ?>
    </tbody>
  </table>
</div>

<style>
  .badge {
    padding: 5px 8px;
    border-radius: 5px;
    color: white;
  }

  .bg-success {
    background-color: #28a745;
  }

  .bg-danger {
    background-color: #dc3545;
  }
</style>
