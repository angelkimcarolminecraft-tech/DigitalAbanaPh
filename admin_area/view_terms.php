<?php
if (!isset($_SESSION['admin_email'])) {
    echo "<script>window.open('login.php','_self')</script>";
    exit();
}

include("includes/db.php");
?>

<!-- Toast CSS -->
<style>
.toast-container {
    position: fixed;
    top: 20px;
    right: 20px;
    z-index: 1055;
}
.toast {
    display: none;
    background: #333;
    color: #fff;
    padding: 14px 18px;
    border-radius: 5px;
    margin-bottom: 10px;
    font-size: 14px;
    box-shadow: 0 3px 8px rgba(0,0,0,0.3);
}
.toast.show {
    display: block;
    animation: fadein 0.5s, fadeout 0.5s 3s;
}
@keyframes fadein { from {opacity: 0;} to {opacity: 1;} }
@keyframes fadeout { from {opacity: 1;} to {opacity: 0;} }
</style>

<div class="toast-container">
    <div id="toast"></div>
</div>

<script>
function showToast(message, color = '#333') {
    const toast = document.getElementById('toast');
    toast.style.background = color;
    toast.innerHTML = message;
    toast.className = 'toast show';
    setTimeout(() => { toast.className = toast.className.replace('show', ''); }, 3000);
}

function confirmDelete(termId) {
    if (confirm('Are you sure you want to delete this term?')) {
        window.location.href = 'index.php?delete_term=' + termId;
    }
}
</script>

<div class="row">
    <div class="col-lg-12">
        <ol class="breadcrumb">
            <li class="active"><i class="fa fa-dashboard"></i> Dashboard / View Terms</li>
        </ol>
    </div>
</div>

<div class="row">
    <div class="col-lg-12">
        <div class="panel panel-default shadow-sm">
            <div class="panel-heading d-flex justify-content-between align-items-center">
                <h3 class="panel-title"><i class="fa fa-book fa-fw"></i> View Terms</h3>

                <?php
                $count_query = "SELECT COUNT(*) AS total FROM terms";
                $count_result = mysqli_query($con, $count_query);
                $count_row = mysqli_fetch_assoc($count_result);
                $total_terms = $count_row['total'];
                ?>

                <span class="badge bg-info">
                    Total Terms: <?php echo $total_terms; ?> / 3
                </span>
            </div>

            <div class="panel-body">
                <div class="row">
                    <?php
                    $get_terms = "SELECT * FROM terms ORDER BY term_id DESC";
                    $run_terms = mysqli_query($con, $get_terms);

                    if (mysqli_num_rows($run_terms) == 0) {
                        echo "<div class='col-md-12 text-center text-muted'><h4>No terms added yet.</h4></div>";
                    } else {
                        while ($row_terms = mysqli_fetch_assoc($run_terms)) {
                            $term_id = $row_terms['term_id'];
                            $term_title = $row_terms['term_title'];
                            $term_desc = substr(strip_tags($row_terms['term_desc']), 0, 250);
                        ?>
                            <div class="col-lg-4 col-md-6 mb-4">
                                <div class="card border-primary shadow-sm">
                                    <div class="card-header bg-primary text-white text-center">
                                        <strong><?php echo htmlspecialchars($term_title); ?></strong>
                                    </div>
                                    <div class="card-body">
                                        <p class="card-text"><?php echo nl2br($term_desc); ?>...</p>
                                    </div>
                                    <div class="card-footer text-center">
                                        <button class="btn btn-danger btn-sm" onclick="confirmDelete(<?php echo $term_id; ?>)">
                                            <i class="fa fa-trash"></i> Delete
                                        </button>
                                        <a href="index.php?edit_term=<?php echo $term_id; ?>" class="btn btn-warning btn-sm">
                                            <i class="fa fa-pencil"></i> Edit
                                        </a>
                                    </div>
                                </div>
                            </div>
                        <?php
                        }
                    }
                    ?>
                </div>
            </div>
        </div>
    </div>
</div>
