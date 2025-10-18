<?php
include("includes/db.php");
?>

<div class="row">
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
