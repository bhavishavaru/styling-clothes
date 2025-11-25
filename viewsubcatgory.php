<?php
if (isset($_POST['add_to_cart'])) {
    $product_name = $_POST['product_name'];
    $product_price = $_POST['product_price'];
    $product_image = $_POST['product_image'];
    $product_quantity = $_POST['product_quantity'];

    $select_cart = mysqli_query($conn, "SELECT * FROM cart WHERE name='$product_name' AND user_id='$user_id'") or die('query failed');

    if (mysqli_num_rows($select_cart) > 0) {
        $message[] = 'product already added to cart';
    } else {
        mysqli_query($conn, "INSERT INTO cart (user_id, name, price, image, quantity) VALUES ('$user_id', '$product_name', '$product_price', '$product_image', '$product_quantity')") or die(mysqli_error($conn));
        $message[] = 'product added to cart';
    }
}

if (isset($_POST['update_cart'])) {
    $update_quantity = $_POST['cart_quantity'];
    $update_id = $_POST['cart_id'];
    mysqli_query($conn, "UPDATE `cart` SET quantity='$update_quantity' WHERE id='$update_id'") or die('query failed');
    $message[] = 'cart quantity updated successfully';
}

if (isset($_GET['remove'])) {
    $remove_id = $_GET['remove'];
    mysqli_query($conn, "DELETE FROM `cart` WHERE id='$remove_id'") or die('query failed');
    header('location:shopcart.php');
    exit;
}

if (isset($_GET['delete_all'])) {
    mysqli_query($conn, "DELETE FROM `cart` WHERE user_id='$user_id'") or die('query failed');
    header('location:shopcart.php');
    exit;
}
?>




<!DOCTYPE html>
<html lang="zxx">
<head>
	<title>INSTYLR | Fashion HTML Template</title>
	<link rel="stylesheet" href="css/style.css">
	<meta charset="UTF-8">
	<meta name="description" content="Instyle Fashion HTML Template">
	<meta name="keywords" content="instyle, fashion, html">
	<meta name="viewport" content="width=device-width, initial-scale=1.0">
	<!-- Favicon -->
	<link href="img/favicon.ico" rel="shortcut icon"/>

	<?php
    include_once('includes/style.php');
    ?>

	<!--[if lt IE 9]>
		<script src="https://oss.maxcdn.com/html5shiv/3.7.2/html5shiv.min.js"></script>
		<script src="https://oss.maxcdn.com/respond/1.4.2/respond.min.js"></script>
	<![endif]-->

</head>
<body>
	<?php
     
                include_once('includes/config.php');
                $settingqry = "SELECT * FROM sitesettings";
                $settingresult = mysqli_query($conn, $settingqry) or exit("settings  query failed: " . mysqli_error($conn));
                $settingrow = mysqli_fetch_array($settingresult);
                                         
	?>
	<!-- Page Preloder -->
	
	<!-- Header section -->
	    <?php
    include_once('includes/header.php');
    ?>
	<!-- Header section end-->

	
	<!-- Hero section end-->

	<!-- Intro section -->
	<!-- <section class="intro-section spad">
		<div class="container">
			<div class="row">
				<div class="col-lg-5">
					<img src="img/intro-img.jpg" alt="">
				</div>
				<div class="col-lg-7 intro-text">
					<span>Aenean quis velit pulvinar,</span>
					<h2>"I firmly believe that with the right footwear one can rule the world."</h2>
					<p>Aenean quis velit pulvinar, pellentesque neque vel, laoreet orci. Suspendisse potenti. Donec congue vel justo eget malesuada. In arcu justo, sagittis consequat pulvinar quis, pretium quis massa. Vestibulum nec nibh eu nisi rutrum iaculis. Pellentesque placerat sit amet leo in vestibu-lum. Suspendisse quam neque, rutrum vel scelerisque eu</p>
					<a href="#" class="site-btn sb-dark">Read More <i class="fa fa-angle-double-right"></i></a>
				</div>
			</div>
		</div>
	</section> -->
	<!-- Intro section end-->
	 <!-- start Categories -->
	  <div class="categories-shop py-5">
    <div class="container">
       <div class="row">
        <div class="col-lg-9 intro-text">
					<h1>BRANDS,</span></h1>
					<h2>"I firmly believe that with the right footwear one can rule the world."</h2>
					<p>Aenean quis velit pulvinar, pellentesque neque vel, laoreet orci. Suspendisse potenti. Donec congue vel justo eget malesuada. In arcu justo, sagittis consequat pulvinar quis, pretium quis massa. Vestibulum nec nibh eu nisi rutrum iaculis. Pellentesque placerat sit amet leo in vestibu-lum. Suspendisse quam neque, rutrum vel scelerisque eu</p>
       </div> 
    </div>
        <div class="row">
            <?php
            // $catid=$_REQUEST['id'];
			
        if (isset($_GET['catid']) && is_numeric($_GET['catid'])) {
    $catid = (int) $_GET['catid'];
} else {
    die("Invalid category ID.");
}


            $subcatqry = "SELECT * FROM subcategories WHERE catid='".$catid."' ORDER BY id DESC ";
            $subcatresult = mysqli_query($conn, $subcatqry) or exit("Category query failed: " . mysqli_error($conn));
            while($subcatrow = mysqli_fetch_array($subcatresult)){
            ?>
            <div class="col-lg-4 col-md-7">
  <a href="viewproduct.php?catid=<?php echo $catid; ?>&subcatid=<?php echo $subcatrow['id']; ?>"
     class="portfolio-item">
    
    <div class="portfolio-image">
      <img src="images/subcategories/<?php echo htmlspecialchars($subcatrow['image']); ?>" 
           alt="<?php echo htmlspecialchars($subcatrow['subcatname']); ?>">
      <h4><?php echo htmlspecialchars($subcatrow['subcatname']); ?></h4>
    </div>

    <!-- <button class="category-btn">
	<?php echo htmlspecialchars($subcatrow['subcatname']); ?>
    </button> -->
	<a href="viewproduct.php?catid=<?php echo $catid; ?>&subcatid=<?php echo $subcatrow['id']; ?>" class="category-btn">
    <?php echo htmlspecialchars($subcatrow['subcatname']); ?>
</a>


  </a>
</div>



            <?php } ?>
        </div>
    </div>
</div>


	<!-- Portfolio section -->
	<section class="portfolio-section">
    <div class="container">
        <div class="row">

            <div class="col-lg-4 col-md-7 portfolio-item">
                <!-- <a href="portfolio.html"> -->
                    <img src="img/portfolio/1.jpg" alt="Portfolio Image 1" class="img-fluid">
                <!-- </a> -->
            </div>

            <div class="col-lg-3 col-md-5 portfolio-item">
                <!-- <a href="portfolio.html"> -->
                    <img src="img/portfolio/2.jpg" alt="Portfolio Image 2" class="img-fluid">
                <!-- </a> -->
            </div>

            <div class="col-lg-5 col-md-12 portfolio-item">
                <!-- <a href="portfolio.html"> -->
                    <img src="img/portfolio/3.jpg" alt="Portfolio Image 3" class="img-fluid">
                <!-- </a> -->
            </div>

            <div class="col-lg-6 col-md-12 portfolio-item">
                <!-- <a href="portfolio.html"> -->
                    <img src="img/portfolio/4.jpg" alt="Portfolio Image 4" class="img-fluid">
                <!-- </a> -->
            </div>

            <div class="col-lg-3 col-sm-6 portfolio-item">
                <!-- <a href="portfolio.html"> -->
                    <img src="img/portfolio/5.jpg" alt="Portfolio Image 5" class="img-fluid">
                <!-- </a> -->
                <!-- <a href="portfolio.html"> -->
                    <img src="img/portfolio/7.jpg" alt="Portfolio Image 7" class="img-fluid mt-3">
                <!-- </a> -->
            </div>

            <div class="col-lg-3 col-sm-6 portfolio-item">
                <!-- <a href="portfolio.html"> -->
                    <img src="img/portfolio/6.jpg" alt="Portfolio Image 6" class="img-fluid">
                <!-- </a> -->
                <!-- <a href="portfolio.html"> -->
                    <img src="img/portfolio/8.jpg" alt="Portfolio Image 8" class="img-fluid mt-3">
                <!-- </a> -->
            </div>

            <div class="col-lg-3 col-sm-6 portfolio-item">
                <!-- <a href="portfolio.html"> -->
                    <img src="img/portfolio/9.jpg" alt="Portfolio Image 9" class="img-fluid">
                <!-- </a> -->
            </div>

            <div class="col-lg-3 col-sm-6 portfolio-item">
                <!-- <a href="portfolio.html"> -->
                    <img src="img/portfolio/10.jpg" alt="Portfolio Image 10" class="img-fluid">
                <!-- </a> -->
                <!-- <a href="portfolio.html"> -->
                    <img src="img/portfolio/11.jpg" alt="Portfolio Image 11" class="img-fluid mt-3">
                <!-- </a> -->
            </div>

            <div class="col-lg-6 col-md-12 portfolio-item">
                <!-- <a href="portfolio.html"> -->
                    <img src="img/portfolio/12.jpg" alt="Portfolio Image 12" class="img-fluid">
                <!-- </a> -->
            </div>

        </div>
    </div>
</section>

	<!-- Portfolio section end-->

	<!-- Blog section -->
	<section class="blog-section spad">
		<div class="container">
			<div class="blog-slider owl-carousel">
				<div class="blog-item">
					<div class="blog-thumb set-bg" data-setbg="img/blog/1.jpg">
						<div class="blog-date">
							<h2>20</h2>
							<p>Jan</p>									
						</div>
					</div>
					<div class="blog-head">
						<div class="blog-tags">fashion, event, lifestyle</div>
						<h2><a href="single-blog.html">Our fashion App</a></h2>
					</div>
					<p>Aenean quis velit pulvinar, pellentesque neque vel, laoreet orci. Suspendisse po-tenti. Donec congue vel justo eget malesuada. In arcu justo, sagittis consequat pulvinar quis, pretium quis massa. Vestibulum nec nibh eu nisi rutrum iaculis. Pellentesque placerat sit amet leo in vestibulum. Suspendisse quam neque, rutrum vel scelerisque eu.</p>
				</div>
				<div class="blog-item">
					<div class="blog-thumb set-bg" data-setbg="img/blog/2.jpg">
						<div class="blog-date">
							<h2>20</h2>
							<p>Jan</p>									
						</div>
					</div>
					<div class="blog-head">
						<div class="blog-tags">fashion, event, lifestyle</div>
						<h2><a href="single-blog.html">Our fashion App</a></h2>
					</div>
					<p>Aenean quis velit pulvinar, pellentesque neque vel, laoreet orci. Suspendisse po-tenti. Donec congue vel justo eget malesuada. In arcu justo, sagittis consequat pulvinar quis, pretium quis massa. Vestibulum nec nibh eu nisi rutrum iaculis. Pellentesque placerat sit amet leo in vestibulum. Suspendisse quam neque, rutrum vel scelerisque eu.</p>
				</div>
				<div class="blog-item">
					<div class="blog-thumb set-bg" data-setbg="img/blog/3.jpg">
						<div class="blog-date">
							<h2>20</h2>
							<p>Jan</p>									
						</div>
					</div>
					<div class="blog-head">
						<div class="blog-tags">fashion, event, lifestyle</div>
						<h2><a href="single-blog.html">Our fashion App</a></h2>
					</div>
					<p>Aenean quis velit pulvinar, pellentesque neque vel, laoreet orci. Suspendisse po-tenti. Donec congue vel justo eget malesuada. In arcu justo, sagittis consequat pulvinar quis, pretium quis massa. Vestibulum nec nibh eu nisi rutrum iaculis. Pellentesque placerat sit amet leo in vestibulum. Suspendisse quam neque, rutrum vel scelerisque eu.</p>
				</div>
			</div>
		</div>
	</section>
	<!-- Blog section end-->

	<!-- Back to top -->
	<div class="container">
		<div class="backtotop">
			<div class="up-btn" id="backTotop">UP</div>
		</div>
	</div>

	<!-- Footer section -->
	<?php
    include_once('includes/footer.php');
    ?>
	<!-- Footer section end -->
	
	
	<!--====== Javascripts & Jquery ======-->
	<?php
    include_once('includes/script.php');
    ?>
	</body>
</html>
