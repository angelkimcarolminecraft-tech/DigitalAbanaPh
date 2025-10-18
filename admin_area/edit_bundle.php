<?php
if (!isset($_SESSION['admin_email'])) {
    echo "<script>window.open('login.php','_self')</script>";
    exit();
}

include("includes/db.php");
?>

<?php
if (isset($_GET['edit_bundle'])) {
    $edit_id = $_GET['edit_bundle'];

    // ✅ Load bundle
    $get_p = "SELECT * FROM products WHERE product_id='$edit_id' AND status='bundle' LIMIT 1";
    $run_edit = mysqli_query($con, $get_p);

    if ($run_edit && mysqli_num_rows($run_edit) > 0) {
        $row_edit = mysqli_fetch_assoc($run_edit);

        $p_id         = $row_edit['product_id'];
        $p_title      = $row_edit['product_title'];
        $p_cat        = $row_edit['p_cat_id'];
        $cat          = $row_edit['cat_id'];
        $m_id         = $row_edit['manufacturer_id'];
        $p_image1     = $row_edit['product_img1'];
        $p_image2     = $row_edit['product_img2'];
        $p_image3     = $row_edit['product_img3'];
        $p_price      = $row_edit['product_price'];
        $p_desc       = $row_edit['product_desc'];
        $p_keywords   = $row_edit['product_keywords'];
        $psp_price    = $row_edit['product_psp_price'];
        $p_label      = $row_edit['product_label'];
        $p_url        = $row_edit['product_url'];
        $p_features   = $row_edit['product_features'];
        $p_video      = $row_edit['product_video'];

        // keep originals for fallback
        $new_p_image1 = $p_image1;
        $new_p_image2 = $p_image2;
        $new_p_image3 = $p_image3;
    } else {
        echo "<script>alert('Bundle not found!'); window.open('index.php?view_bundles','_self');</script>";
        exit();
    }

    // ✅ Manufacturer
    $get_manufacturer = "SELECT * FROM manufacturers WHERE manufacturer_id='$m_id' LIMIT 1";
    $run_manufacturer = mysqli_query($con, $get_manufacturer);
    if ($run_manufacturer && mysqli_num_rows($run_manufacturer) > 0) {
        $row_manfacturer = mysqli_fetch_assoc($run_manufacturer);
        $manufacturer_id = $row_manfacturer['manufacturer_id'];
        $manufacturer_title = $row_manfacturer['manufacturer_title'];
    } else {
        $manufacturer_id = 0;
        $manufacturer_title = "Unknown Manufacturer";
    }

    // ✅ Product Category
    $get_p_cat = "SELECT * FROM product_categories WHERE p_cat_id='$p_cat' LIMIT 1";
    $run_p_cat = mysqli_query($con, $get_p_cat);
    if ($run_p_cat && mysqli_num_rows($run_p_cat) > 0) {
        $row_p_cat = mysqli_fetch_assoc($run_p_cat);
        $p_cat_title = $row_p_cat['p_cat_title'];
    } else {
        $p_cat_title = "Uncategorized";
    }

    // ✅ Category
    $get_cat = "SELECT * FROM categories WHERE cat_id='$cat' LIMIT 1";
    $run_cat = mysqli_query($con, $get_cat);
    if ($run_cat && mysqli_num_rows($run_cat) > 0) {
        $row_cat = mysqli_fetch_assoc($run_cat);
        $cat_title = $row_cat['cat_title'];
    } else {
        $cat_title = "Uncategorized";
    }
} else {
    echo "<script>alert('Invalid access!'); window.open('index.php?view_bundles','_self');</script>";
    exit();
}
?>

<!DOCTYPE html>
<html>
<head>
  <title>Edit Bundle</title>
  <script src="//cdn.tinymce.com/4/tinymce.min.js"></script>
  <script>tinymce.init({ selector:'#product_desc,#product_features' });</script>
</head>

<body>
<div class="row">
  <div class="col-lg-12">
    <ol class="breadcrumb">
      <li class="active"><i class="fa fa-dashboard"></i> Dashboard / Edit Bundle</li>
    </ol>
  </div>
</div>

<div class="row">
  <div class="col-lg-12">
    <div class="panel panel-default">
      <div class="panel-heading">
        <h3 class="panel-title"><i class="fa fa-money fa-fw"></i> Edit Bundle</h3>
      </div>

      <div class="panel-body">
        <form class="form-horizontal" method="post" enctype="multipart/form-data">
          <div class="form-group">
            <label class="col-md-3 control-label">Bundle Title</label>
            <div class="col-md-6">
              <input type="text" name="product_title" class="form-control" required value="<?php echo htmlspecialchars($p_title); ?>">
            </div>
          </div>

          <div class="form-group">
            <label class="col-md-3 control-label">Bundle URL</label>
            <div class="col-md-6">
              <input type="text" name="product_url" class="form-control" required value="<?php echo htmlspecialchars($p_url); ?>">
              <p style="font-size:13px;">Example: navy-blue-t-shirt</p>
            </div>
          </div>

          <!-- Manufacturer -->
          <div class="form-group">
            <label class="col-md-3 control-label">Select Manufacturer</label>
            <div class="col-md-6">
              <select name="manufacturer" class="form-control">
                <option value="<?php echo $manufacturer_id; ?>"><?php echo htmlspecialchars($manufacturer_title); ?></option>
                <?php
                $get_m = mysqli_query($con, "SELECT * FROM manufacturers");
                while ($r = mysqli_fetch_array($get_m)) {
                  echo "<option value='{$r['manufacturer_id']}'>{$r['manufacturer_title']}</option>";
                }
                ?>
              </select>
            </div>
          </div>

          <!-- Category -->
          <div class="form-group">
            <label class="col-md-3 control-label">Product Category</label>
            <div class="col-md-6">
              <select name="product_cat" class="form-control">
                <option value="<?php echo $p_cat; ?>"><?php echo htmlspecialchars($p_cat_title); ?></option>
                <?php
                $cats = mysqli_query($con, "SELECT * FROM product_categories");
                while ($c = mysqli_fetch_array($cats)) {
                  echo "<option value='{$c['p_cat_id']}'>{$c['p_cat_title']}</option>";
                }
                ?>
              </select>
            </div>
          </div>

          <!-- Images -->
          <?php
          function bundle_image_input($label, $name, $image) {
            echo "
              <div class='form-group'>
                <label class='col-md-3 control-label'>$label</label>
                <div class='col-md-6'>
                  <input type='file' name='$name' class='form-control'>
                  <br><img src='product_images/$image' width='70' height='70'>
                </div>
              </div>
            ";
          }
          bundle_image_input("Bundle Image 1", "product_img1", $p_image1);
          bundle_image_input("Bundle Image 2", "product_img2", $p_image2);
          bundle_image_input("Bundle Image 3", "product_img3", $p_image3);
          ?>

          <div class="form-group">
            <label class="col-md-3 control-label">Bundle Price</label>
            <div class="col-md-6">
              <input type="text" name="product_price" class="form-control" required value="<?php echo htmlspecialchars($p_price); ?>">
            </div>
          </div>

          <div class="form-group">
            <label class="col-md-3 control-label">Bundle Sale Price</label>
            <div class="col-md-6">
              <input type="text" name="psp_price" class="form-control" required value="<?php echo htmlspecialchars($psp_price); ?>">
            </div>
          </div>

          <div class="form-group">
            <label class="col-md-3 control-label">Keywords</label>
            <div class="col-md-6">
              <input type="text" name="product_keywords" class="form-control" required value="<?php echo htmlspecialchars($p_keywords); ?>">
            </div>
          </div>

          <div class="form-group">
            <label class="col-md-3 control-label">Description</label>
            <div class="col-md-6">
              <textarea name="product_desc" id="product_desc" rows="6" class="form-control"><?php echo htmlspecialchars($p_desc); ?></textarea>
            </div>
          </div>

          <div class="form-group">
            <label class="col-md-3 control-label">Bundle Label</label>
            <div class="col-md-6">
              <input type="text" name="product_label" class="form-control" value="<?php echo htmlspecialchars($p_label); ?>">
            </div>
          </div>

          <div class="text-center">
            <button type="submit" name="update" class="btn btn-primary">
              <i class="fa fa-save"></i> Update Bundle
            </button>
          </div>
        </form>
      </div>
    </div>
  </div>
</div>

<?php
if (isset($_POST['update'])) {
    $product_title    = mysqli_real_escape_string($con, $_POST['product_title']);
    $product_cat      = $_POST['product_cat'];
    $cat              = $_POST['cat'];
    $manufacturer_id  = $_POST['manufacturer'];
    $product_price    = $_POST['product_price'];
    $psp_price        = $_POST['psp_price'];
    $product_desc     = mysqli_real_escape_string($con, $_POST['product_desc']);
    $product_keywords = mysqli_real_escape_string($con, $_POST['product_keywords']);
    $product_label    = mysqli_real_escape_string($con, $_POST['product_label']);
    $product_url      = mysqli_real_escape_string($con, $_POST['product_url']);
    $status = "bundle";

    // handle images
    $product_img1 = $_FILES['product_img1']['name'] ?: $new_p_image1;
    $product_img2 = $_FILES['product_img2']['name'] ?: $new_p_image2;
    $product_img3 = $_FILES['product_img3']['name'] ?: $new_p_image3;

    move_uploaded_file($_FILES['product_img1']['tmp_name'], "product_images/$product_img1");
    move_uploaded_file($_FILES['product_img2']['tmp_name'], "product_images/$product_img2");
    move_uploaded_file($_FILES['product_img3']['tmp_name'], "product_images/$product_img3");

    $update_product = "
      UPDATE products 
      SET p_cat_id='$product_cat', cat_id='$cat', manufacturer_id='$manufacturer_id', 
          date=NOW(), product_title='$product_title', product_url='$product_url', 
          product_img1='$product_img1', product_img2='$product_img2', product_img3='$product_img3', 
          product_price='$product_price', product_psp_price='$psp_price', product_desc='$product_desc', 
          product_keywords='$product_keywords', product_label='$product_label', status='$status'
      WHERE product_id='$p_id'
    ";

    if (mysqli_query($con, $update_product)) {
        echo "<script>alert('✅ Bundle updated successfully'); window.open('index.php?view_bundles','_self');</script>";
    } else {
        echo "<script>alert('❌ Update failed: " . mysqli_error($con) . "');</script>";
    }
}
?>
