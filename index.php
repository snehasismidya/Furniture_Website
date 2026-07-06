<?php
// Include the database connection file
include "database.php";

// Fetch product data from the database
$sql = "SELECT * FROM products";
$result = mysqli_query($con, $sql);
?>
<?php
include('header.php');
?>

    <!-- Start Hero Section -->
			<div class="hero">
				<div class="container">
					<div class="row justify-content-between">
						<div class="col-lg-5">
							<div class="intro-excerpt">
								<h1>Modern Interior <span clsas="d-block">Design Studio</span></h1>
								<p class="mb-4">Donec vitae odio quis nisl dapibus malesuada. Nullam ac aliquet velit. Aliquam vulputate velit imperdiet dolor tempor tristique.</p>
								<p><a href="shop.php" class="btn btn-secondary me-2">Shop Now</a><a href="#" class="btn btn-white-outline">Explore</a></p>
							</div>
						</div>
						<div class="col-lg-7">
							<div class="hero-img-wrap">
								<img src="images/couch.png" class="img-fluid">
							</div>
						</div>
					</div>
				</div>
			</div>
		<!-- End Hero Section -->
        
		
		  <!-- Start Product Section -->
		  <div class="product-section">
        <div class="container">
            <div class="row">
				
					<!-- Start Column 1 -->
					<div class="col-md-12 col-lg-3 mb-5 mb-lg-0">
						<h2 class="mb-4 section-title">Crafted with excellent material.</h2>
						<p class="mb-4">Donec vitae odio quis nisl dapibus malesuada. Nullam ac aliquet velit. Aliquam vulputate velit imperdiet dolor tempor tristique. </p>
						<p><a href="shop.html" class="btn">Explore</a></p>
					</div> 
					<!-- End Column 1 -->


                <?php
                // Display product images dynamically
                if (mysqli_num_rows($result) > 0) {
                    while ($row = mysqli_fetch_assoc($result)) {
                ?>
                        <div class="col-12 col-md-4 col-lg-3 mb-5 mb-md-0">
                        <a class="product-item" href="shop_details.php?product_id=<?php echo $row['id']; ?>">
                                <img src="<?php echo $row['image_path']; ?>" class="img-fluid product-thumbnail">
                                <h3 class="product-title"><?php echo $row['product_name']; ?></h3>
                                <strong class="product-price">$<?php echo $row['price']; ?></strong>

                                <span class="icon-cross">
                                    <img src="images/cross.svg" class="img-fluid">
                                </span>
                            </a>
                        </div>
                <?php
                    }
                } else {
                    echo "No products found.";
                }
                ?>
            </div>
        </div>
    </div>
    <!-- End Product Section -->
        	<!-- Start Popular Product -->
<div class="popular-product">
    <div class="container">
        <div class="row">
            <?php
            // Fetch popular product data from the database
            $popular_sql = "SELECT * FROM popular_products";
            $popular_result = mysqli_query($con, $popular_sql);

            // Display popular product dynamically
            if (mysqli_num_rows($popular_result) > 0) {
                while ($row = mysqli_fetch_assoc($popular_result)) {
            ?>
                    <div class="col-12 col-md-6 col-lg-4 mb-4 mb-lg-0">
                        <div class="product-item-sm d-flex">
                            <div class="thumbnail">
                                <!-- Use the image_path column from the database -->
                                <img src="<?php echo $row['image_path']; ?>" alt="Image" class="img-fluid">
                            </div>
                            <div class="pt-3">
                                <!-- Use the product_name column from the database -->
                                <h3><?php echo $row['product_name']; ?></h3>
                                <!-- Use the description column from the database -->
                                <p><?php echo $row['description']; ?></p>
                                <p><a href="#">Read More</a></p>
                            </div>
                        </div>
                    </div>
            <?php
                }
            } else {
                echo "No popular products found.";
            }
            ?>
        </div>
    </div>
</div>
<!-- End Popular Product -->
<!-- Start Blog Section -->
<div class="blog-section">
    <div class="container">
        <div class="row mb-5">
            <div class="col-md-6">
                <h2 class="section-title">Recent Blog</h2>
            </div>
            <!-- <div class="col-md-6 text-start text-md-end">
                <a href="#" class="more">View All Posts</a>
            </div> -->
        </div>

        <div class="row">
            <?php
            // Fetch blog posts from the database
            $sql = "SELECT * FROM blog_posts ORDER BY publish_date DESC LIMIT 3"; // Assuming you want to display the 3 most recent posts
            $result = mysqli_query($con, $sql);

            if (mysqli_num_rows($result) > 0) {
                while ($row = mysqli_fetch_assoc($result)) {
            ?>
                    <div class="col-12 col-sm-6 col-md-4 mb-4 mb-md-0">
                        <div class="post-entry">
                            <a href="#" class="post-thumbnail"><img src="<?php echo $row['image_path']; ?>" alt="Image" class="img-fluid"></a>
                            <div class="post-content-entry">
                                <h3><a href="#"><?php echo $row['title']; ?></a></h3>
                                <div class="meta">
                                    <span>by <a href="#"><?php echo $row['author']; ?></a></span> <span>on <a href="#"><?php echo $row['publish_date']; ?></a></span>
                                </div>
                            </div>
                        </div>
                    </div>
            <?php
                }
            } else {
                echo "No blog posts found.";
            }
            ?>
        </div>
    </div>
</div>
<!-- End Blog Section -->

<?php

include('footer.php');
?>