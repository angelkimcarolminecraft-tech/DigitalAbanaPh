<?php
if (!isset($_SESSION['admin_email'])) {
    echo "<script>window.open('login.php','_self')</script>";
    exit();
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>Insert Bundle</title>

    <!-- Bootstrap + Font Awesome -->
    <link href="css/bootstrap.min.css" rel="stylesheet">
    <link href="font-awesome/css/font-awesome.min.css" rel="stylesheet">

    <!-- TinyMCE -->
    <script src="https://cdn.tiny.cloud/1/4uvvqskdazkr8tig6v4m4wdo1dsychmmw0zdt2qeqh9dwwuk/tinymce/6/tinymce.min.js" referrerpolicy="origin"></script>
    <script>
    tinymce.init({
        selector: 'textarea.tinymce',
        height: 300,
        menubar: false,
        plugins: [
            'advlist autolink lists link image charmap preview anchor',
            'searchreplace visualblocks code fullscreen',
            'insertdatetime media table paste code help wordcount'
        ],
        toolbar: 'undo redo | formatselect | bold italic backcolor | ' +
                 'alignleft aligncenter alignright alignjustify | ' +
                 'bullist numlist outdent indent | removeformat | help | link media',
        branding: false,
        automatic_uploads: true,
        media_live_embeds: true
    });
    </script>
</head>

<body>

<div class="row">
    <div class="col-lg-12">
        <ol class="breadcrumb">
            <li class="active">
                <i class="fa fa-dashboard"></i> Dashboard / Insert Bundle
            </li>
        </ol>
    </div>
</div>

<div class="row">
<div class="col-lg-12">
<div class="panel panel-default">
<div class="panel-heading">
    <h3 class="panel-title">
        <i class="fa fa-money fa-fw"></i> Insert Bundle
    </h3>
</div>

<div class="panel-body">
<form class="form-horizontal" method="post" enctype="multipart/form-data">

    <!-- Bundle Title -->
    <div class="form-group">
        <label class="col-md-3 control-label">Bundle Title</label>
        <div class="col-md-6">
            <input type="text" name="product_title" class="form-control" required>
        </div>
    </div>

    <!-- Bundle URL -->
    <div class="form-group">
        <label class="col-md-3 control-label">Bundle URL</label>
        <div class="col-md-6">
            <input type="text" name="product_url" class="form-control" required>
            <br>
            <small><strong>Example:</strong> navy-blue-t-shirt</small>
        </div>
    </div>

    <!-- Manufacturer -->
    <div class="form-group">
        <label class="col-md-3 control-label">Select Manufacturer</label>
        <div class="col-md-6">
            <select class="form-control" name="manufacturer" required>
                <option value="">Select a Manufacturer</option>
                <?php
                $get_manufacturer = "SELECT * FROM manufacturers";
                $run_manufacturer = mysqli_query($con, $get_manufacturer);
                while ($row_manufacturer = mysqli_fetch_array($run_manufacturer)) {
                    echo "<option value='{$row_manufacturer['manufacturer_id']}'>{$row_manufacturer['manufacturer_title']}</option>";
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
                <option value="">Select a Product Category</option>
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

    <!-- Category -->
    <div class="form-group">
        <label class="col-md-3 control-label">Category</label>
        <div class="col-md-6">
            <select name="cat" class="form-control" required>
                <option value="">Select a Category</option>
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

    <!-- Bundle Images -->
    <div class="form-group">
        <label class="col-md-3 control-label">Bundle Image 1</label>
        <div class="col-md-6">
            <input type="file" name="product_img1" class="form-control" required>
        </div>
    </div>

    <div class="form-group">
        <label class="col-md-3 control-label">Bundle Image 2</label>
        <div class="col-md-6">
            <input type="file" name="product_img2" class="form-control">
        </div>
    </div>

    <div class="form-group">
        <label class="col-md-3 control-label">Bundle Image 3</label>
        <div class="col-md-6">
            <input type="file" name="product_img3" class="form-control">
        </div>
    </div>

    <!-- Prices -->
    <div class="form-group">
        <label class="col-md-3 control-label">Bundle Price</label>
        <div class="col-md-6">
            <input type="number" name="product_price" step="0.01" class="form-control" required>
        </div>
    </div>

    <div class="form-group">
        <label class="col-md-3 control-label">Sale Price</label>
        <div class="col-md-6">
            <input type="number" name="psp_price" step="0.01" class="form-control">
        </div>
    </div>

    <!-- Keywords -->
    <div class="form-group">
        <label class="col-md-3 control-label">Bundle Keywords</label>
        <div class="col-md-6">
            <input type="text" name="product_keywords" class="form-control" required>
        </div>
    </div>

    <!-- Tabs with TinyMCE -->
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
                    <textarea name="product_video" class="form-control tinymce" rows="10" placeholder="Paste YouTube links here..."></textarea>
                </div>
            </div>
        </div>
    </div>

    <!-- Label -->
    <div class="form-group">
        <label class="col-md-3 control-label">Bundle Label</label>
        <div class="col-md-6">
            <input type="text" name="product_label" class="form-control" required>
        </div>
    </div>

    <!-- Submit -->
    <div class="form-group">
        <label class="col-md-3 control-label"></label>
        <div class="col-md-6">
            <input type="submit" name="submit" value="Insert Bundle" class="btn btn-primary form-control">
        </div>
    </div>

</form>
</div>
</div>
</div>
</div>

<?php
if (isset($_POST['submit'])) {
    $product_title = mysqli_real_escape_string($con, $_POST['product_title']);
    $product_cat = $_POST['product_cat'];
    $cat = $_POST['cat'];
    $manufacturer_id = $_POST['manufacturer'];
    $product_price = $_POST['product_price'];
    $psp_price = $_POST['psp_price'];
    $product_desc = $_POST['product_desc'];
    $product_features = $_POST['product_features'];
    $product_video = $_POST['product_video'];
    $product_keywords = $_POST['product_keywords'];
    $product_label = $_POST['product_label'];
    $product_url = $_POST['product_url'];
    $status = "bundle";

    // Upload Images
    $product_img1 = $_FILES['product_img1']['name'];
    $product_img2 = $_FILES['product_img2']['name'];
    $product_img3 = $_FILES['product_img3']['name'];

    $temp_name1 = $_FILES['product_img1']['tmp_name'];
    $temp_name2 = $_FILES['product_img2']['tmp_name'];
    $temp_name3 = $_FILES['product_img3']['tmp_name'];

    move_uploaded_file($temp_name1, "product_images/$product_img1");
    if (!empty($temp_name2)) move_uploaded_file($temp_name2, "product_images/$product_img2");
    if (!empty($temp_name3)) move_uploaded_file($temp_name3, "product_images/$product_img3");

    $insert_product = "
        INSERT INTO products 
        (p_cat_id, cat_id, manufacturer_id, date, product_title, product_url, 
        product_img1, product_img2, product_img3, product_price, product_psp_price, 
        product_desc, product_features, product_video, product_keywords, product_label, status)
        VALUES 
        ('$product_cat', '$cat', '$manufacturer_id', NOW(), '$product_title', '$product_url',
        '$product_img1', '$product_img2', '$product_img3', '$product_price', '$psp_price',
        '$product_desc', '$product_features', '$product_video', '$product_keywords', '$product_label', '$status')
    ";

    $run_product = mysqli_query($con, $insert_product);

    if ($run_product) {
        echo "<script>alert('✅ Bundle has been inserted successfully');</script>";
        echo "<script>window.open('index.php?view_bundles','_self');</script>";
    } else {
        echo "<script>alert('❌ Database error: Unable to insert bundle');</script>";
    }
}
?>

</body>
</html>
