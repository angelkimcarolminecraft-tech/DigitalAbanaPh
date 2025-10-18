<?php
if (!isset($_SESSION['admin_email'])) {
    echo "<script>window.open('login.php','_self')</script>";
    exit();
}
?>

<!DOCTYPE html>
<html>

<head>
    <title>Insert Products</title>

    <!-- jQuery + Bootstrap -->
    <script src="https://code.jquery.com/jquery-3.7.1.min.js"></script>
    <link rel="stylesheet" href="https://maxcdn.bootstrapcdn.com/bootstrap/3.4.1/css/bootstrap.min.css">
    <script src="https://maxcdn.bootstrapcdn.com/bootstrap/3.4.1/js/bootstrap.min.js"></script>

    <!-- TinyMCE -->
    <script src="https://cdn.tiny.cloud/1/4uvvqskdazkr8tig6v4m4wdo1dsychmmw0zdt2qeqh9dwwuk/tinymce/6/tinymce.min.js" referrerpolicy="origin"></script>
    <script>
        document.addEventListener("DOMContentLoaded", function () {
            tinymce.init({
                selector: 'textarea.tinymce',
                height: 350,
                menubar: false,
                plugins: 'advlist autolink lists link image charmap preview anchor searchreplace visualblocks code fullscreen insertdatetime media table wordcount',
                toolbar: 'undo redo | formatselect | bold italic underline | alignleft aligncenter alignright alignjustify | bullist numlist outdent indent | link image media | code preview',
                toolbar_mode: 'floating',
                setup: (editor) => {
                    editor.on('change', () => editor.save());
                }
            });

            // Fix TinyMCE when switching tabs
            $('a[data-toggle="tab"]').on('shown.bs.tab', function (e) {
                tinymce.remove();
                tinymce.init({
                    selector: 'textarea.tinymce',
                    height: 350,
                    menubar: false,
                    plugins: 'advlist autolink lists link image charmap preview anchor searchreplace visualblocks code fullscreen insertdatetime media table wordcount',
                    toolbar: 'undo redo | formatselect | bold italic underline | alignleft aligncenter alignright alignjustify | bullist numlist outdent indent | link image media | code preview',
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
                <li class="active">
                    <i class="fa fa-dashboard"></i> Dashboard / Insert Products
                </li>
            </ol>
        </div>
    </div>

    <div class="row">
        <div class="col-lg-12">
            <div class="panel panel-default">
                <div class="panel-heading">
                    <h3 class="panel-title">
                        <i class="fa fa-money fa-fw"></i> Insert Products
                    </h3>
                </div>

                <div class="panel-body">
                    <form class="form-horizontal" method="post" enctype="multipart/form-data">

                        <!-- Product Title -->
                        <div class="form-group">
                            <label class="col-md-3 control-label">Product Title</label>
                            <div class="col-md-6">
                                <input type="text" name="product_title" class="form-control" required>
                            </div>
                        </div>

                        <!-- Manufacturer -->
                        <div class="form-group">
                            <label class="col-md-3 control-label">Select Manufacturer</label>
                            <div class="col-md-6">
                                <select class="form-control" name="manufacturer" required>
                                    <option value="">Select Manufacturer</option>
                                    <?php
                                    $get_manufacturer = "SELECT * FROM manufacturers";
                                    $run_manufacturer = mysqli_query($con, $get_manufacturer);
                                    while ($row = mysqli_fetch_array($run_manufacturer)) {
                                        echo "<option value='{$row['manufacturer_id']}'>{$row['manufacturer_title']}</option>";
                                    }
                                    ?>
                                </select>
                            </div>
                        </div>

                        <!-- Product Category -->
                        <div class="form-group">
                            <label class="col-md-3 control-label">Product Category</label>
                            <div class="col-md-6">
                                <select name="product_cat" class="form-control" required>
                                    <option value="">Select Product Category</option>
                                    <?php
                                    $get_p_cats = "SELECT * FROM product_categories";
                                    $run_p_cats = mysqli_query($con, $get_p_cats);
                                    while ($row = mysqli_fetch_array($run_p_cats)) {
                                        echo "<option value='{$row['p_cat_id']}'>{$row['p_cat_title']}</option>";
                                    }
                                    ?>
                                </select>
                            </div>
                        </div>

                        <!-- Category -->
                        <div class="form-group">
                            <label class="col-md-3 control-label">Category</label>
                            <div class="col-md-6">
                                <select name="cat" class="form-control" required>
                                    <option value="">Select Category</option>
                                    <?php
                                    $get_cat = "SELECT * FROM categories";
                                    $run_cat = mysqli_query($con, $get_cat);
                                    while ($row = mysqli_fetch_array($run_cat)) {
                                        echo "<option value='{$row['cat_id']}'>{$row['cat_title']}</option>";
                                    }
                                    ?>
                                </select>
                            </div>
                        </div>

                        <!-- Product Images -->
                        <div class="form-group">
                            <label class="col-md-3 control-label">Product Image 1</label>
                            <div class="col-md-6">
                                <input type="file" name="product_img1" class="form-control" required>
                            </div>
                        </div>

                        <div class="form-group">
                            <label class="col-md-3 control-label">Product Image 2</label>
                            <div class="col-md-6">
                                <input type="file" name="product_img2" class="form-control">
                            </div>
                        </div>

                        <div class="form-group">
                            <label class="col-md-3 control-label">Product Image 3</label>
                            <div class="col-md-6">
                                <input type="file" name="product_img3" class="form-control">
                            </div>
                        </div>

                        <!-- AR Model Upload -->
                        <div class="form-group">
                            <label class="col-md-3 control-label">Upload AR Model (.glb/.gltf)</label>
                            <div class="col-md-6">
                                <input type="file" name="product_model" class="form-control" accept=".glb,.gltf">
                            </div>
                        </div>

                        <!-- Quantity -->
                        <div class="form-group">
                            <label class="col-md-3 control-label">Available Quantity</label>
                            <div class="col-md-6">
                                <input type="number" name="product_quantity" class="form-control" min="0" value="0" required>
                            </div>
                        </div>

                        <!-- Prices -->
                        <div class="form-group">
                            <label class="col-md-3 control-label">Product Price (₱)</label>
                            <div class="col-md-6">
                                <input type="number" name="product_price" class="form-control" required>
                            </div>
                        </div>

                        <div class="form-group">
                            <label class="col-md-3 control-label">Product Sale Price (₱)</label>
                            <div class="col-md-6">
                                <input type="number" name="psp_price" class="form-control">
                            </div>
                        </div>

                        <!-- Keywords -->
                        <div class="form-group">
                            <label class="col-md-3 control-label">Product Keywords</label>
                            <div class="col-md-6">
                                <input type="text" name="product_keywords" class="form-control" required>
                            </div>
                        </div>

                        <!-- Tabs for Description, Features, Videos -->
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
                                        <textarea name="product_desc" class="form-control tinymce" rows="10"></textarea>
                                    </div>
                                    <div id="features" class="tab-pane fade"><br>
                                        <textarea name="product_features" class="form-control tinymce" rows="10"></textarea>
                                    </div>
                                    <div id="video" class="tab-pane fade"><br>
                                        <label>Upload Video File (Optional)</label>
                                        <input type="file" name="product_video_file" class="form-control" accept="video/*">
                                        <br>
                                        <label>or Paste YouTube Link</label>
                                        <input type="text" name="product_video_link" class="form-control" placeholder="https://youtube.com/watch?v=...">
                                    </div>
                                </div>
                            </div>
                        </div>

                        <!-- Label -->
                        <div class="form-group">
                            <label class="col-md-3 control-label">Product Label</label>
                            <div class="col-md-6">
                                <input type="text" name="product_label" class="form-control" required>
                            </div>
                        </div>

                        <!-- Submit -->
                        <div class="form-group">
                            <div class="col-md-offset-3 col-md-6">
                                <button type="submit" name="submit" class="btn btn-primary form-control">
                                    <i class="fa fa-plus"></i> Insert Product
                                </button>
                            </div>
                        </div>

                    </form>
                </div>
            </div>
        </div>
    </div>

</body>
</html>

<?php
if (isset($_POST['submit'])) {
    $product_title = mysqli_real_escape_string($con, $_POST['product_title']);
    $product_cat = (int) $_POST['product_cat'];
    $cat = (int) $_POST['cat'];
    $manufacturer_id = (int) $_POST['manufacturer'];
    $product_price = (float) $_POST['product_price'];
    $psp_price = (float) $_POST['psp_price'];
    $product_quantity = (int) $_POST['product_quantity'];
    $product_desc = mysqli_real_escape_string($con, $_POST['product_desc']);
    $product_features = mysqli_real_escape_string($con, $_POST['product_features']);
    $product_keywords = mysqli_real_escape_string($con, $_POST['product_keywords']);
    $product_label = mysqli_real_escape_string($con, $_POST['product_label']);
    $status = "product";

    // Video handling
    $product_video = '';
    if (!empty($_FILES['product_video_file']['name'])) {
        $video_name = $_FILES['product_video_file']['name'];
        $tmp_video = $_FILES['product_video_file']['tmp_name'];
        if (!is_dir("product_videos")) mkdir("product_videos", 0777, true);
        move_uploaded_file($tmp_video, "product_videos/$video_name");
        $product_video = "product_videos/$video_name";
    } elseif (!empty($_POST['product_video_link'])) {
        $product_video = mysqli_real_escape_string($con, trim($_POST['product_video_link']));
        if (strpos($product_video, 'youtube.com/watch?v=') !== false) {
            $product_video = preg_replace('/watch\?v=([a-zA-Z0-9_-]+)/', 'embed/$1', $product_video);
        }
    }

    // Image uploads
    $product_img1 = $_FILES['product_img1']['name'];
    $product_img2 = $_FILES['product_img2']['name'];
    $product_img3 = $_FILES['product_img3']['name'];
    move_uploaded_file($_FILES['product_img1']['tmp_name'], "product_images/$product_img1");
    if ($product_img2) move_uploaded_file($_FILES['product_img2']['tmp_name'], "product_images/$product_img2");
    if ($product_img3) move_uploaded_file($_FILES['product_img3']['tmp_name'], "product_images/$product_img3");

    // AR model upload
    $product_model = '';
    if (!empty($_FILES['product_model']['name'])) {
        $product_model = $_FILES['product_model']['name'];
        $temp_model = $_FILES['product_model']['tmp_name'];
        if (!is_dir("product_models")) mkdir("product_models", 0777, true);
        move_uploaded_file($temp_model, "product_models/$product_model");
    }

    // Product URL
    $product_url = strtolower(trim(preg_replace('/[^A-Za-z0-9-]+/', '-', $product_title)));
    $check_url = mysqli_query($con, "SELECT product_url FROM products WHERE product_url='$product_url'");
    if (mysqli_num_rows($check_url) > 0) $product_url .= '-' . rand(1000, 9999);

    // Insert Product
    $insert_product = "
        INSERT INTO products 
        (p_cat_id, cat_id, manufacturer_id, date, product_title, product_url,
         product_img1, product_img2, product_img3, product_model,
         product_price, product_psp_price, product_quantity,
         product_desc, product_features, product_video,
         product_keywords, product_label, status)
        VALUES
        ($product_cat, $cat, $manufacturer_id, NOW(), '$product_title', '$product_url',
         '$product_img1', '$product_img2', '$product_img3', '$product_model',
         $product_price, $psp_price, $product_quantity,
         '$product_desc', '$product_features', '$product_video',
         '$product_keywords', '$product_label', '$status')
    ";

    $run_product = mysqli_query($con, $insert_product);

    if ($run_product) {
        echo "<script>alert('✅ Product inserted successfully!');</script>";
        echo "<script>window.open('index.php?view_products','_self');</script>";
    } else {
        echo "<script>alert('❌ Insert failed: " . mysqli_error($con) . "');</script>";
    }
}
?>
