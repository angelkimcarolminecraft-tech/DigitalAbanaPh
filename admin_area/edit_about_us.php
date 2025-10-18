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

<!-- ✅ Fixed TinyMCE v6 CDN -->
<script src="https://cdn.tiny.cloud/1/4uvvqskdazkr8tig6v4m4wdo1dsychmmw0zdt2qeqh9dwwuk/tinymce/6/tinymce.min.js" referrerpolicy="origin"></script>
<script>
  tinymce.init({
    selector: '#about_desc',
    height: 400,
    plugins: 'advlist autolink lists link image charmap preview anchor searchreplace visualblocks code fullscreen insertdatetime media table help wordcount',
    toolbar: 'undo redo | formatselect | bold italic backcolor | alignleft aligncenter alignright alignjustify | bullist numlist outdent indent | removeformat | help',
  });
</script>

<?php
// Fetch About Us data
$get_about_us = "SELECT * FROM about_us LIMIT 1";
$run_about_us = mysqli_query($con, $get_about_us);
$row_about_us = mysqli_fetch_array($run_about_us);

$about_heading = htmlspecialchars($row_about_us['about_heading'], ENT_QUOTES);
$about_short_desc = htmlspecialchars($row_about_us['about_short_desc'], ENT_QUOTES);
$about_desc = htmlspecialchars($row_about_us['about_desc'], ENT_QUOTES);
?>

<div class="row">
  <div class="col-lg-12">
    <ol class="breadcrumb">
      <li class="active">
        <i class="fa fa-dashboard"></i> Dashboard / Edit About Us Page
      </li>
    </ol>
  </div>
</div>

<div class="row">
  <div class="col-lg-12">
    <div class="panel panel-default">
      <div class="panel-heading">
        <h3 class="panel-title">
          <i class="fa fa-info-circle fa-fw"></i> Edit About Us Page
        </h3>
      </div>

      <div class="panel-body">
        <form method="post" class="form-horizontal">

          <div class="form-group">
            <label class="col-md-3 control-label">About Us Heading:</label>
            <div class="col-md-8">
              <input type="text" name="about_heading" class="form-control" 
                     value="<?php echo $about_heading; ?>" required>
            </div>
          </div>

          <div class="form-group">
            <label class="col-md-3 control-label">Short Description:</label>
            <div class="col-md-8">
              <textarea name="about_short_desc" class="form-control" rows="4" required><?php echo $about_short_desc; ?></textarea>
            </div>
          </div>

          <div class="form-group">
            <label class="col-md-3 control-label">Full Description:</label>
            <div class="col-md-8">
              <textarea name="about_desc" id="about_desc" class="form-control" rows="10"><?php echo $about_desc; ?></textarea>
            </div>
          </div>

          <div class="form-group">
            <label class="col-md-3 control-label"></label>
            <div class="col-md-8">
              <input type="submit" name="submit" value="Update About Us Page" class="btn btn-primary form-control">
            </div>
          </div>

        </form>
      </div>
    </div>
  </div>
</div>

<?php
// Update About Us
if (isset($_POST['submit'])) {
    $about_heading = mysqli_real_escape_string($con, $_POST['about_heading']);
    $about_short_desc = mysqli_real_escape_string($con, $_POST['about_short_desc']);
    $about_desc = mysqli_real_escape_string($con, $_POST['about_desc']);

    $update_about_us = "
        UPDATE about_us 
        SET 
            about_heading='$about_heading', 
            about_short_desc='$about_short_desc', 
            about_desc='$about_desc'
    ";

    if (mysqli_query($con, $update_about_us)) {
        echo "<script>alert('✅ About Us Page has been successfully updated!')</script>";
        echo "<script>window.open('index.php?edit_about_us','_self')</script>";
    } else {
        echo "<script>alert('❌ Failed to update. Please try again.')</script>";
    }
}
?>
