<?php
// Start session safely
if (session_status() === PHP_SESSION_NONE) {
  session_start();
}
include("includes/db.php");

// Redirect if not logged in
if (!isset($_SESSION['admin_email'])) {
  echo "<script>window.open('login.php','_self')</script>";
  exit();
}

// Fetch product data
if (isset($_GET['edit_product'])) {
  $edit_id = $_GET['edit_product'];
  $get_p = "SELECT * FROM products WHERE product_id='$edit_id'";
  $run_edit = mysqli_query($con, $get_p);
  $row_edit = mysqli_fetch_array($run_edit);

  $p_id = $row_edit['product_id'];
  $p_title = $row_edit['product_title'];
  $p_cat = $row_edit['p_cat_id'];
  $cat = $row_edit['cat_id'];
  $m_id = $row_edit['manufacturer_id'];
  $p_image1 = $row_edit['product_img1'];
  $p_image2 = $row_edit['product_img2'];
  $p_image3 = $row_edit['product_img3'];
  $p_price = $row_edit['product_price'];
  $p_desc = $row_edit['product_desc'];
  $p_keywords = $row_edit['product_keywords'];
  $psp_price = $row_edit['product_psp_price'];
  $p_label = $row_edit['product_label'];
  $p_url = $row_edit['product_url'];
  $p_features = $row_edit['product_features'];
  $p_video = $row_edit['product_video'];
  $p_model = isset($row_edit['product_model']) ? $row_edit['product_model'] : '';
}

// Manufacturer
$get_manufacturer = "SELECT * FROM manufacturers WHERE manufacturer_id='$m_id'";
$run_manufacturer = mysqli_query($con, $get_manufacturer);
$row_manufacturer = mysqli_fetch_array($run_manufacturer);
$manufacturer_title = $row_manufacturer['manufacturer_title'];

// Product category
$get_p_cat = "SELECT * FROM product_categories WHERE p_cat_id='$p_cat'";
$run_p_cat = mysqli_query($con, $get_p_cat);
$row_p_cat = mysqli_fetch_array($run_p_cat);
$p_cat_title = $row_p_cat['p_cat_title'];

// Category
$get_cat = "SELECT * FROM categories WHERE cat_id='$cat'";
$run_cat = mysqli_query($con, $get_cat);
$row_cat = mysqli_fetch_array($run_cat);
$cat_title = $row_cat['cat_title'];
?>

<!DOCTYPE html>
<html>

<head>
  <title>Edit Product</title>
  <link href="https://maxcdn.bootstrapcdn.com/bootstrap/3.4.1/css/bootstrap.min.css" rel="stylesheet">
  <script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
  <script src="https://maxcdn.bootstrapcdn.com/bootstrap/3.4.1/js/bootstrap.min.js"></script>
  <script src="https://cdn.tiny.cloud/1/4uvvqskdazkr8tig6v4m4wdo1dsychmmw0zdt2qeqh9dwwuk/tinymce/6/tinymce.min.js"
    referrerpolicy="origin"></script>

  <script>
    document.addEventListener("DOMContentLoaded", function () {
      tinymce.init({
        selector: '.tinymce',
        height: 300,
        plugins: 'advlist autolink lists link image charmap print preview hr anchor pagebreak code',
        toolbar_mode: 'floating'
      });

      $('a[data-toggle="tab"]').on('shown.bs.tab', function () {
        tinymce.remove();
        tinymce.init({
          selector: '.tinymce',
          height: 300,
          plugins: 'advlist autolink lists link image charmap print preview hr anchor pagebreak code',
          toolbar_mode: 'floating'
        });
      });
    });
  </script>
</head>

<body>

  <div class="row">
    <div class="col-lg-12">
      <ol class="breadcrumb">
        <li class="active"><i class="fa fa-dashboard"></i> Dashboard / Edit Product</li>
      </ol>
    </div>
  </div>

  <div class="row">
    <div class="col-lg-12">
      <div class="panel panel-default">
        <div class="panel-heading">
          <h3 class="panel-title"><i class="fa fa-money fa-fw"></i> Edit Product</h3>
        </div>

        <div class="panel-body">
          <form class="form-horizontal" method="post" enctype="multipart/form-data">

            <!-- TITLE -->
            <div class="form-group">
              <label class="col-md-3 control-label">Product Title</label>
              <div class="col-md-6">
                <input type="text" name="product_title" class="form-control" required value="<?php echo $p_title; ?>">
              </div>
            </div>

            <!-- URL -->
            <div class="form-group">
              <label class="col-md-3 control-label">Product URL</label>
              <div class="col-md-6">
                <input type="text" name="product_url" class="form-control" required value="<?php echo $p_url; ?>">
              </div>
            </div>

            <!-- MANUFACTURER -->
            <div class="form-group">
              <label class="col-md-3 control-label">Manufacturer</label>
              <div class="col-md-6">
                <select name="manufacturer" class="form-control">
                  <option value="<?php echo $m_id; ?>"><?php echo $manufacturer_title; ?></option>
                  <?php
                  $get_manufacturer = "SELECT * FROM manufacturers";
                  $run_manufacturer = mysqli_query($con, $get_manufacturer);
                  while ($row_m = mysqli_fetch_array($run_manufacturer)) {
                    echo "<option value='{$row_m['manufacturer_id']}'>{$row_m['manufacturer_title']}</option>";
                  }
                  ?>
                </select>
              </div>
            </div>

            <!-- PRODUCT CATEGORY -->
            <div class="form-group">
              <label class="col-md-3 control-label">Product Category</label>
              <div class="col-md-6">
                <select name="product_cat" class="form-control">
                  <option value="<?php echo $p_cat; ?>"><?php echo $p_cat_title; ?></option>
                  <?php
                  $get_p_cats = "SELECT * FROM product_categories";
                  $run_p_cats = mysqli_query($con, $get_p_cats);
                  while ($row_p_cats = mysqli_fetch_array($run_p_cats)) {
                    echo "<option value='{$row_p_cats['p_cat_id']}'>{$row_p_cats['p_cat_title']}</option>";
                  }
                  ?>
                </select>
              </div>
            </div>

            <!-- CATEGORY -->
            <div class="form-group">
              <label class="col-md-3 control-label">Category</label>
              <div class="col-md-6">
                <select name="cat" class="form-control">
                  <option value="<?php echo $cat; ?>"><?php echo $cat_title; ?></option>
                  <?php
                  $get_cat = "SELECT * FROM categories";
                  $run_cat = mysqli_query($con, $get_cat);
                  while ($row_cat = mysqli_fetch_array($run_cat)) {
                    echo "<option value='{$row_cat['cat_id']}'>{$row_cat['cat_title']}</option>";
                  }
                  ?>
                </select>
              </div>
            </div>

            <!-- AR MODEL -->
            <div class="form-group">
              <label class="col-md-3 control-label">AR Model (.glb/.gltf)</label>
              <div class="col-md-6">
                <input type="file" name="product_model" class="form-control" accept=".glb,.gltf">
                <?php if ($p_model) { ?>
                  <br>
                  <p>Current Model: <a href="product_models/<?php echo $p_model; ?>"
                      target="_blank"><?php echo $p_model; ?></a></p>
                <?php } ?>
              </div>
            </div>

            <!-- IMAGES -->
            <?php for ($i = 1; $i <= 3; $i++): ?>
              <div class="form-group">
                <label class="col-md-3 control-label">Product Image <?php echo $i; ?></label>
                <div class="col-md-6">
                  <input type="file" name="product_img<?php echo $i; ?>" class="form-control">
                  <?php $imgVar = "p_image$i"; ?>
                  <br><img src="product_images/<?php echo $$imgVar; ?>" width="70" height="70">
                </div>
              </div>
            <?php endfor; ?>

            <!-- PRICE -->
            <div class="form-group">
              <label class="col-md-3 control-label">Product Price</label>
              <div class="col-md-6">
                <input type="text" name="product_price" class="form-control" required value="<?php echo $p_price; ?>">
              </div>
            </div>

            <div class="form-group">
              <label class="col-md-3 control-label">Sale Price</label>
              <div class="col-md-6">
                <input type="text" name="psp_price" class="form-control" required value="<?php echo $psp_price; ?>">
              </div>
            </div>

            <!-- PRODUCT DETAILS (TinyMCE Tabs) -->
            <div class="form-group">
              <label class="col-md-3 control-label">Product Details</label>
              <div class="col-md-6">
                <ul class="nav nav-tabs">
                  <li class="active"><a data-toggle="tab" href="#description">Description</a></li>
                  <li><a data-toggle="tab" href="#features">Features</a></li>
                  <li><a data-toggle="tab" href="#video">Sounds & Videos</a></li>
                </ul>

                <div class="tab-content">
                  <div id="description" class="tab-pane fade in active"><br>
                    <textarea name="product_desc" class="form-control tinymce"><?php echo $p_desc; ?></textarea>
                  </div>
                  <div id="features" class="tab-pane fade"><br>
                    <textarea name="product_features" class="form-control tinymce"><?php echo $p_features; ?></textarea>
                  </div>
                  <div id="video" class="tab-pane fade"><br>

                    <label>Upload Video File (Optional)</label>
                    <input type="file" name="product_video_file" class="form-control" accept="video/*">

                    <br><label>or Paste YouTube Link</label>
                    <input type="text" id="videoLink" name="product_video_link" class="form-control"
                      placeholder="https://youtube.com/..." value="<?php echo htmlspecialchars($p_video); ?>"
                      oninput="updateVideoPreview()">
                    <br>
                    <div id="videoPreview" style="margin-top:10px;">
                      <?php
                      if (!empty($p_video)) {
                        // convert watch?v= to embed/ version
                        $embedLink = preg_replace('/watch\\?v=([a-zA-Z0-9_-]+)/', 'embed/$1', $p_video);
                        echo "<iframe width='100%' height='315' src='" . $embedLink . "' frameborder='0' allowfullscreen></iframe>";
                      }
                      ?>
                    </div>

                    <script>
                      function updateVideoPreview() {
                        let link = document.getElementById('videoLink').value;
                        let embed = link.replace("watch?v=", "embed/");
                        document.getElementById('videoPreview').innerHTML =
                          `<iframe width="100%" height="315" src="${embed}" frameborder="0" allowfullscreen></iframe>`;
                      }
                    </script>


                  </div>
                </div>
              </div>
            </div>

            <!-- KEYWORDS -->
            <div class="form-group">
              <label class="col-md-3 control-label">Product Keywords</label>
              <div class="col-md-6">
                <input type="text" name="product_keywords" class="form-control" value="<?php echo $p_keywords; ?>">
              </div>
            </div>

            <!-- LABEL -->
            <div class="form-group">
              <label class="col-md-3 control-label">Product Label</label>
              <div class="col-md-6">
                <input type="text" name="product_label" class="form-control" required value="<?php echo $p_label; ?>">
              </div>
            </div>

            <!-- SUBMIT -->
            <div class="form-group">
              <div class="col-md-offset-3 col-md-6">
                <input type="submit" name="update" value="Update Product" class="btn btn-primary form-control">
              </div>
            </div>
          </form>
        </div>
      </div>
    </div>
  </div>

  <?php


  // HANDLE UPDATE
  if (isset($_POST['update'])) {
    $product_title = $_POST['product_title'];
    $product_cat = $_POST['product_cat'];
    $cat = $_POST['cat'];
    $manufacturer_id = $_POST['manufacturer'];
    $product_price = $_POST['product_price'];
    $product_desc = $_POST['product_desc'];
    $product_keywords = $_POST['product_keywords'];
    $psp_price = $_POST['psp_price'];
    $product_label = $_POST['product_label'];
    $product_url = $_POST['product_url'];
    $product_features = $_POST['product_features'];

    // ✅ Handle video: either file upload or YouTube link
    $product_video = $p_video; // keep old value by default
  
    if (isset($_FILES['product_video_file']['name']) && $_FILES['product_video_file']['name'] != '') {
      $video_name = $_FILES['product_video_file']['name'];
      $tmp_video = $_FILES['product_video_file']['tmp_name'];

      if (!is_dir("product_videos")) {
        mkdir("product_videos", 0777, true);
      }

      if (move_uploaded_file($tmp_video, "product_videos/$video_name")) {
        $product_video = "product_videos/$video_name";
      }
    } elseif (!empty($_POST['product_video_link'])) {
      $product_video = trim($_POST['product_video_link']);

      // ✅ Convert YouTube URL to embeddable format
      if (strpos($product_video, 'youtube.com/watch?v=') !== false) {
        $product_video = preg_replace(
          '/watch\\?v=([a-zA-Z0-9_-]+)/',
          'embed/$1',
          $product_video
        );
      } elseif (strpos($product_video, 'youtu.be/') !== false) {
        $product_video = preg_replace(
          '/youtu\\.be\\/([a-zA-Z0-9_-]+)/',
          'www.youtube.com/embed/$1',
          $product_video
        );
      }
    }

    $status = "product";

    // ✅ Upload new images (if changed)
    for ($i = 1; $i <= 3; $i++) {
      $imgName = $_FILES["product_img$i"]['name'];
      $tmpName = $_FILES["product_img$i"]['tmp_name'];
      if (!empty($imgName)) {
        move_uploaded_file($tmpName, "product_images/$imgName");
        ${"p_image$i"} = $imgName;
      }
    }

    // ✅ Handle AR Model Upload
    $product_model = $p_model;
    if (isset($_FILES['product_model']['name']) && $_FILES['product_model']['name'] != '') {
      $new_model = $_FILES['product_model']['name'];
      $tmp_model = $_FILES['product_model']['tmp_name'];

      if (!is_dir("product_models"))
        mkdir("product_models", 0777, true);
      if (move_uploaded_file($tmp_model, "product_models/$new_model")) {
        $product_model = $new_model;
      }
    }

    // ✅ Update database
    $update_product = "UPDATE products SET 
        p_cat_id='$product_cat',
        cat_id='$cat',
        manufacturer_id='$manufacturer_id',
        date=NOW(),
        product_title='$product_title',
        product_url='$product_url',
        product_img1='$p_image1',
        product_img2='$p_image2',
        product_img3='$p_image3',
        product_model='$product_model',
        product_price='$product_price',
        product_psp_price='$psp_price',
        product_desc='$product_desc',
        product_features='$product_features',
        product_video='$product_video',
        product_keywords='$product_keywords',
        product_label='$product_label',
        status='$status'
        WHERE product_id='$p_id'";

    $run_product = mysqli_query($con, $update_product);

    if ($run_product) {
      echo "<script>alert('✅ Product has been updated successfully');</script>";
      echo "<script>window.open('index.php?view_products','_self');</script>";
    }
  }
  ?>
  <script>
    function updateVideoPreview() {
      let link = document.getElementById('videoLink').value.trim();
      let embed = '';

      // Handle different YouTube link formats
      if (link.includes('youtube.com/watch?v=')) {
        const videoId = link.split('v=')[1].split('&')[0];
        embed = `https://www.youtube.com/embed/${videoId}`;
      } else if (link.includes('youtu.be/')) {
        const videoId = link.split('youtu.be/')[1].split('?')[0];
        embed = `https://www.youtube.com/embed/${videoId}`;
      } else if (link.includes('youtube.com/shorts/')) {
        const videoId = link.split('shorts/')[1].split('?')[0];
        embed = `https://www.youtube.com/embed/${videoId}`;
      }

      // Update the preview container
      const preview = document.getElementById('videoPreview');
      if (embed) {
        preview.innerHTML = `
      <iframe width="100%" height="315"
        src="${embed}"
        frameborder="0"
        allow="accelerometer; autoplay; clipboard-write; encrypted-media; gyroscope; picture-in-picture"
        allowfullscreen>
      </iframe>`;
      } else {
        preview.innerHTML = '<p style="color:red;">Invalid or unsupported YouTube link.</p>';
      }
    }

    // ✅ Auto-load the preview if a link already exists
    document.addEventListener("DOMContentLoaded", () => {
      const linkInput = document.getElementById('videoLink');
      if (linkInput && linkInput.value.trim() !== '') {
        updateVideoPreview();
      }
    });
  </script>


</body>

</html>