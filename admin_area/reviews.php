<div class="row">
    <div class="col-lg-12">
        <ol class="breadcrumb">
            <li class="active">
                <i class="fa fa-dashboard"></i> Dashboard / Reviews
            </li>
        </ol>
    </div>
</div>

<div class="row">
    <div class="col-lg-12">
        <div class="panel panel-default">
            <div class="panel-heading">
                <h3 class="panel-title"><i class="fa fa-star"></i> Product Reviews</h3>
            </div>
            <div class="panel-body">
                <p>This page will display customer reviews for each product.</p>

                <!-- Example Table -->
                <table class="table table-bordered table-hover">
                    <thead>
                        <tr>
                            <th>Review ID</th>
                            <th>Product Name</th>
                            <th>Customer</th>
                            <th>Rating</th>
                            <th>Comment</th>
                            <th>Date</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php
                        $get_reviews = "SELECT * FROM reviews ORDER BY review_id DESC";
                        $run_reviews = mysqli_query($con, $get_reviews);
                        while ($row_review = mysqli_fetch_array($run_reviews)) {
                            $review_id = $row_review['review_id'];
                            $product_id = $row_review['product_id'];
                            $customer_name = $row_review['customer_name'];
                            $rating = $row_review['rating'];
                            $comment = $row_review['comment'];
                            $date = $row_review['date'];

                            $get_product = "SELECT product_title FROM products WHERE product_id='$product_id'";
                            $run_product = mysqli_query($con, $get_product);
                            $row_product = mysqli_fetch_array($run_product);
                            $product_title = $row_product['product_title'];
                        ?>
                            <tr>
                                <td><?php echo $review_id; ?></td>
                                <td><?php echo $product_title; ?></td>
                                <td><?php echo $customer_name; ?></td>
                                <td><?php echo $rating; ?> ⭐</td>
                                <td><?php echo $comment; ?></td>
                                <td><?php echo $date; ?></td>
                            </tr>
                        <?php } ?>
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</div>
