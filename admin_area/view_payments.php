<?php
if(!isset($_SESSION['admin_email'])){
    echo "<script>window.open('login.php','_self')</script>";
    exit();
} else {
?>

<div class="row"><!-- 1 row Starts -->
<div class="col-lg-12">
<ol class="breadcrumb">
<li class="active">
<i class="fa fa-dashboard"></i> Dashboard / View Payments
</li>
</ol>
</div>
</div><!-- 1 row Ends -->

<div class="row"><!-- 2 row Starts -->
<div class="col-lg-12">
<div class="panel panel-default">
<div class="panel-heading">
<h3 class="panel-title">
<i class="fa fa-money fa-fw"></i> View Payments
</h3>
</div>

<div class="panel-body">
<div class="table-responsive">

<table class="table table-hover table-bordered table-striped">
<thead>
<tr>
<th>#</th>
<th>Invoice No</th>
<th>Amount Paid</th>
<th>Payment Method</th>
<th>Reference #</th>
<th>Payment Code</th>
<th>Payment Date</th>
<th>Status</th>
<th>Action</th>
</tr>
</thead>

<tbody>
<?php
$i = 0;

$get_payments = "SELECT * FROM payments ORDER BY payment_id DESC";
$run_payments = mysqli_query($con, $get_payments);

while($row_payments = mysqli_fetch_array($run_payments)){
    $payment_id = $row_payments['payment_id'];
    $invoice_no = $row_payments['invoice_no'];
    $amount = $row_payments['amount'];
    $payment_mode = $row_payments['payment_mode'];
    $ref_no = $row_payments['ref_no'];
    $code = $row_payments['code'];
    $payment_date = $row_payments['payment_date'];
    $i++;

    // ✅ Try to find order by invoice_no first
    $get_order = "SELECT order_status FROM customer_orders WHERE invoice_no='$invoice_no' LIMIT 1";
    $run_order = mysqli_query($con, $get_order);
    $row_order = mysqli_fetch_array($run_order);

    // ✅ If not found, try using order_id (in case the invoice_no field actually stores an ID)
    if (!$row_order) {
        $get_order = "SELECT order_status FROM customer_orders WHERE order_id='$invoice_no' LIMIT 1";
        $run_order = mysqli_query($con, $get_order);
        $row_order = mysqli_fetch_array($run_order);
    }

    // ✅ Determine payment status
    $order_status = $row_order['order_status'] ?? 'Unknown';

    if ($order_status == 'pending') {
        $status_display = "<span style='color:red; font-weight:bold;'>Pending</span>";
    } elseif ($order_status == 'Completed' || $order_status == 'completed') {
        $status_display = "<span style='color:green; font-weight:bold;'>Completed</span>";
    } else {
        $status_display = "<span style='color:gray;'>Unknown</span>";
    }
?>
<tr>
<td><?php echo $i; ?></td>
<td bgcolor="yellow"><?php echo $invoice_no; ?></td>
<td><?php echo "₱" . number_format($amount, 2); ?></td>
<td><?php echo $payment_mode; ?></td>
<td><?php echo $ref_no; ?></td>
<td><?php echo $code; ?></td>
<td><?php echo $payment_date; ?></td>
<td><?php echo $status_display; ?></td>
<td>
    <a href="index.php?payment_delete=<?php echo $payment_id; ?>" class="text-danger">
        <i class="fa fa-trash-o"></i> Delete
    </a>
</td>
</tr>
<?php } ?>
</tbody>
</table>

</div><!-- table-responsive Ends -->
</div><!-- panel-body Ends -->
</div><!-- panel panel-default Ends -->
</div><!-- col-lg-12 Ends -->
</div><!-- 2 row Ends -->

<?php } ?>
