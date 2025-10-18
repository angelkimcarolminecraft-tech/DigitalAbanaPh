<?php
session_start();

include("includes/db.php");
include("includes/header.php");
include("functions/functions.php");
include("includes/main.php");
?>

<!-- MAIN -->
<main>
  <div class="nero">
    <div class="nero__heading">
      <span class="nero__bold">Register</span> AT AVE
    </div>
  </div>
</main>

<div id="content">
  <div class="container">
    <div class="col-md-12">
      <div class="box">
        <div class="box-header text-center">
          <h2>Register A New Account</h2>
        </div>

        <form action="customer_register.php" method="post" enctype="multipart/form-data">
          <div class="form-group">
            <label>Customer Name</label>
            <input type="text" class="form-control" name="c_name" required>
          </div>

          <div class="form-group">
            <label>Customer Email</label>
            <input type="email" class="form-control" name="c_email" required>
          </div>

          <div class="form-group">
            <label>Customer Password</label>
            <div class="input-group">
              <span class="input-group-addon">
                <i class="fa fa-check tick1"></i>
                <i class="fa fa-times cross1"></i>
              </span>
              <input type="password" class="form-control" id="pass" name="c_pass" required>
              <span class="input-group-addon">
                <div id="meter_wrapper">
                  <span id="pass_type"></span>
                  <div id="meter"></div>
                </div>
              </span>
            </div>
          </div>

          <div class="form-group">
            <label>Confirm Password</label>
            <div class="input-group">
              <span class="input-group-addon">
                <i class="fa fa-check tick2"></i>
                <i class="fa fa-times cross2"></i>
              </span>
              <input type="password" class="form-control confirm" id="con_pass" required>
            </div>
          </div>

          <div class="form-group">
            <label>Customer Country</label>
            <input type="text" class="form-control" name="c_country" required>
          </div>

          <div class="form-group">
            <label>Customer City</label>
            <input type="text" class="form-control" name="c_city" required>
          </div>

          <div class="form-group">
            <label>Customer Contact</label>
            <input type="text" class="form-control" name="c_contact" required>
          </div>

          <div class="form-group">
            <label>Customer Address</label>
            <input type="text" class="form-control" name="c_address" required>
          </div>

          <div class="form-group">
            <label>Customer Image</label>
            <input type="file" class="form-control" name="c_image" accept="image/*" required>
          </div>

          <div class="text-center">
            <button type="submit" name="register" class="btn btn-primary">
              <i class="fa fa-user-md"></i> Register
            </button>
          </div>
        </form>
      </div>
    </div>
  </div>
</div>

<?php include("includes/footer.php"); ?>

<script src="js/jquery.min.js"></script>
<script src="js/bootstrap.min.js"></script>

<!-- Password match and strength scripts -->
<script>
$(document).ready(function(){
  $('.tick1, .cross1, .tick2, .cross2').hide();

  $('.confirm').focusout(function(){
    var password = $('#pass').val();
    var confirmPassword = $('#con_pass').val();

    if(password === confirmPassword){
      $('.tick1, .tick2').show();
      $('.cross1, .cross2').hide();
    } else {
      $('.tick1, .tick2').hide();
      $('.cross1, .cross2').show();
    }
  });
});

function check_pass() {
  var val = document.getElementById("pass").value;
  var meter = document.getElementById("meter");
  var no = 0;
  if(val !== "") {
    if(val.length <= 6) no = 1;
    if(val.length > 6 && (val.match(/[a-z]/) || val.match(/\d+/) || val.match(/.[!@#$%^&*?_~()-]/))) no = 2;
    if(val.length > 6 && ((val.match(/[a-z]/) && val.match(/\d+/)) || (val.match(/\d+/) && val.match(/.[!@#$%^&*?_~()-]/)) || (val.match(/[a-z]/) && val.match(/.[!@#$%^&*?_~()-]/)))) no = 3;
    if(val.length > 6 && val.match(/[a-z]/) && val.match(/\d+/) && val.match(/.[!@#$%^&*?_~()-]/)) no = 4;

    var meterWidth = ['0px','50px','100px','150px','200px'];
    var colors = ["","red","#F5BCA9","#FF8000","#00FF40"];
    var labels = ["","Very Weak","Weak","Good","Strong"];

    $("#meter").animate({width: meterWidth[no]}, 300);
    meter.style.backgroundColor = colors[no];
    document.getElementById("pass_type").innerHTML = labels[no];
  } else {
    meter.style.backgroundColor = "";
    document.getElementById("pass_type").innerHTML = "";
  }
}
</script>

</body>
</html>

<?php
// ============================
// PHP: Handle Registration
// ============================
if(isset($_POST['register'])){

  $c_name = mysqli_real_escape_string($con, $_POST['c_name']);
  $c_email = mysqli_real_escape_string($con, $_POST['c_email']);
  $c_pass = password_hash($_POST['c_pass'], PASSWORD_DEFAULT);
  $c_country = mysqli_real_escape_string($con, $_POST['c_country']);
  $c_city = mysqli_real_escape_string($con, $_POST['c_city']);
  $c_contact = mysqli_real_escape_string($con, $_POST['c_contact']);
  $c_address = mysqli_real_escape_string($con, $_POST['c_address']);
  $c_ip = getRealUserIp();

  // Handle image upload
  $c_image = $_FILES['c_image']['name'];
  $c_image_tmp = $_FILES['c_image']['tmp_name'];
  $upload_dir = "customer/customer_images/";
  if(!file_exists($upload_dir)){
    mkdir($upload_dir, 0777, true);
  }
  move_uploaded_file($c_image_tmp, $upload_dir.$c_image);

  // Check for duplicate email
  $check_email_query = "SELECT * FROM customers WHERE customer_email='$c_email'";
  $run_email = mysqli_query($con, $check_email_query);
  if(mysqli_num_rows($run_email) > 0){
    echo "<script>alert('This email is already registered, try another one')</script>";
    exit();
  }

  $customer_confirm_code = mt_rand();

  $insert_customer = "
    INSERT INTO customers 
    (customer_name, customer_email, customer_pass, customer_country, customer_city, customer_contact, customer_address, customer_image, customer_ip, customer_confirm_code) 
    VALUES 
    ('$c_name', '$c_email', '$c_pass', '$c_country', '$c_city', '$c_contact', '$c_address', '$c_image', '$c_ip', '$customer_confirm_code')
  ";

  $run_customer = mysqli_query($con, $insert_customer);

  if(!$run_customer){
    die("Database Error: " . mysqli_error($con));
  }

  $_SESSION['customer_email'] = $c_email;

  // Check if cart has items
  $check_cart_query = "SELECT * FROM cart WHERE ip_add='$c_ip'";
  $run_cart = mysqli_query($con, $check_cart_query);

  if(mysqli_num_rows($run_cart) > 0){
    echo "<script>alert('You have been Registered Successfully')</script>";
    echo "<script>window.open('checkout.php','_self')</script>";
  } else {
    echo "<script>alert('You have been Registered Successfully')</script>";
    echo "<script>window.open('index.php','_self')</script>";
  }
}
?>
