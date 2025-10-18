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

<!-- ✅ TinyMCE -->
<script src="https://cdn.tiny.cloud/1/4uvvqskdazkr8tig6v4m4wdo1dsychmmw0zdt2qeqh9dwwuk/tinymce/6/tinymce.min.js" referrerpolicy="origin"></script>
<script>
document.addEventListener('DOMContentLoaded', () => {
    tinymce.init({
        selector: 'textarea',
        height: 300,
        menubar: false,
        plugins: 'advlist autolink lists link image charmap preview anchor textcolor',
        toolbar: 'undo redo | formatselect | bold italic backcolor | \
                  alignleft aligncenter alignright alignjustify | bullist numlist outdent indent | removeformat | help',
        branding: false,
        setup: (editor) => {
            editor.on('change', () => {
                editor.save(); // ensures textarea gets updated
            });
        }
    });
});
</script>

<!-- ✅ Simple Bootstrap Alert Notifications -->
<?php
if (isset($_SESSION['notif_message'])) {
    echo '<div class="alert alert-' . $_SESSION['notif_type'] . ' text-center" style="margin:20px;">' .
         $_SESSION['notif_message'] .
         '</div>';
    unset($_SESSION['notif_message'], $_SESSION['notif_type']);
}
?>

<div class="row">
    <div class="col-lg-12">
        <ol class="breadcrumb">
            <li class="active"><i class="fa fa-dashboard"></i> Dashboard / Insert Terms</li>
        </ol>
    </div>
</div>

<div class="row">
    <div class="col-lg-12">
        <div class="panel panel-default">
            <div class="panel-heading">
                <h3 class="panel-title"><i class="fa fa-book fa-fw"></i> Insert Terms</h3>
            </div>

            <div class="panel-body">
                <!-- ✅ Use index.php?insert_term for consistent routing -->
                <form class="form-horizontal" action="index.php?insert_term" method="post" id="termForm">
                    <div class="form-group">
                        <label class="col-md-3 control-label">Term Title</label>
                        <div class="col-md-6">
                            <input type="text" name="term_title" class="form-control" placeholder="Enter term title" required>
                        </div>
                    </div>

                    <div class="form-group">
                        <label class="col-md-3 control-label">Term Description</label>
                        <div class="col-md-6">
                            <textarea name="term_desc" class="form-control" rows="6" placeholder="Enter term description" required></textarea>
                        </div>
                    </div>

                    <div class="form-group">
                        <div class="col-md-6 col-md-offset-3">
                            <button type="submit" name="submit" class="btn btn-primary form-control">
                                <i class="fa fa-plus"></i> Insert Term
                            </button>
                        </div>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>

<?php
// ✅ Handle Form Submission
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['submit'])) {

    echo "<div style='padding:15px;background:#eef;border-left:4px solid #007bff;margin:15px;'>
            <strong>Debug:</strong> Form submitted successfully!<br>
          </div>";

    $term_title = mysqli_real_escape_string($con, $_POST['term_title']);
    $term_desc  = mysqli_real_escape_string($con, $_POST['term_desc']);

    // Check max 3 terms
    $check_query = "SELECT COUNT(*) AS total FROM terms";
    $result = mysqli_query($con, $check_query);
    $total_terms = mysqli_fetch_assoc($result)['total'];

    if ($total_terms >= 3) {
        $_SESSION['notif_message'] = "⚠️ You can only have a maximum of 3 terms.";
        $_SESSION['notif_type'] = "warning";
        echo "<script>window.open('index.php?view_terms','_self');</script>";
        exit();
    }

    // Insert and generate link
    $insert_term = "INSERT INTO terms (term_title, term_desc, term_link) VALUES ('$term_title', '$term_desc', '')";
    $run_term = mysqli_query($con, $insert_term);

    if (!$run_term) {
        die("<div style='color:red;padding:15px;'>❌ SQL Error: " . mysqli_error($con) . "</div>");
    }

    $last_id = mysqli_insert_id($con);
    $term_link = 'term' . $last_id;
    $update = "UPDATE terms SET term_link='$term_link' WHERE term_id=$last_id";
    $run_update = mysqli_query($con, $update);

    if ($run_update) {
        $_SESSION['notif_message'] = "✅ Term <strong>$term_title</strong> added successfully!";
        $_SESSION['notif_type'] = "success";
        echo "<script>window.open('index.php?view_terms','_self');</script>";
    } else {
        die("<div style='color:red;padding:15px;'>❌ Failed to update term link: " . mysqli_error($con) . "</div>");
    }
}
?>
