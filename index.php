<?php
session_start();
if(isset($_GET['logout'])){
    session_destroy();
    header('location:index.php');
    exit;
}
?>




<!DOCTYPE html>
<html lang="zxx">
<head>
	<title>INSTYLR | Fashion HTML Template</title>
	<meta charset="UTF-8">
	<meta name="description" content="Instyle Fashion HTML Template">
	<meta name="keywords" content="instyle, fashion, html">
	<meta name="viewport" content="width=device-width, initial-scale=1.0">
	<!-- Favicon -->
	<link href="img/favicon.ico" rel="shortcut icon"/>
	<link rel="stylesheet" href="css/style.css">
	<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.7.2/css/all.min.css" integrity="sha512-Evv84Mr4kqVGRNSgIGL/F/aIDqQb7xQ2vcrdIwxfjThSH8CSR7PBEakCr51Ck+w+/U6swU2Im1vVX0SVk9ABhg==" crossorigin="anonymous" referrerpolicy="no-referrer" />

	<?php
    include_once('includes/style.php');
    ?>


		<script src="https://oss.maxcdn.com/html5shiv/3.7.2/html5shiv.min.js"></script>
		<script src="https://oss.maxcdn.com/respond/1.4.2/respond.min.js"></script>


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
<section class="hero-section">
		<div class="hero-slider owl-carousel">
			<?php
     
                include_once('includes/config.php');
                $sliderqry = "SELECT * FROM slider";
                $slidergresult = mysqli_query($conn, $sliderqry) or exit("settings  query failed: " . mysqli_error($conn));
                while ($sliderrow = mysqli_fetch_array($slidergresult)) {

                                         
	?>
			 <div class="hs-item set-bg" data-setbg="images/sliders/<?php echo $sliderrow['image']; ?>" data-hash="slide-2">
   
				
				<div class="container">
					<h2><?php echo $sliderrow['name'] ?></h2>
					<a href="<?php echo $sliderrow['button_link'] ?>" class="site-btn">Read More <i class="fa fa-angle-double-right"></i></a>
			   </div>
			  
				<div class="next-hs set-bg" data-setbg="img/slider/2.jpg">
					<a href="#slide-2" class="nest-hs-btn">Next</a>
				</div>
			</div>
			
			
			<!-- <div class="hs-item set-bg" data-setbg="img/slider/2.jpg" data-hash="slide-2">
				<div class="container">
					<h2>Style is forever</h2>
					<a href="#" class="site-btn">Read More <i class="fa fa-angle-double-right"></i></a>
				</div>
				<div class="next-hs set-bg" data-setbg="img/slider/1.jpg">
					<a href="#slide-1" class="nest-hs-btn">Next</a>
				</div>
			</div> -->
			<?php
				}
			?>
		</div>
		
	</section>
	<!-- Hero section end-->

	<!-- Hero section -->
	
	<!-- Hero section end-->

	<!-- Intro section -->
	<section class="intro-section spad">
		<div class="container">
			<div class="row">
				<div class="col-lg-5">
					<img src="img/portfolio/1b.jpg" alt="">
				</div>
				
				<div class="col-lg-7 intro-text">
					<span>Aenean quis velit pulvinar,</span>
					<h2>"I firmly believe that with the right footwear one can rule the world."</h2>
					<p>Aenean quis velit pulvinar, pellentesque neque vel, laoreet orci. Suspendisse potenti. Donec congue vel justo eget malesuada. In arcu justo, sagittis consequat pulvinar quis, pretium quis massa. Vestibulum nec nibh eu nisi rutrum iaculis. Pellentesque placerat sit amet leo in vestibu-lum. Suspendisse quam neque, rutrum vel scelerisque eu</p>
					<!-- <a href="#" class="site-btn sb-dark">Read More <i class="fa fa-angle-double-right"></i></a> -->
				</div>
			</div>
		</div>
	</section>
	<!-- Intro section end-->
	 <!-- start Categories -->
	  <div class="categories-shop py-5">
    <div class="container">
        <div class="row">
            <?php
            $homecatqry = "SELECT * FROM categories ORDER BY id DESC limit 6";
            $homecatresult = mysqli_query($conn, $homecatqry) or exit("Category query failed: " . mysqli_error($conn));
            while($homecatrow = mysqli_fetch_array($homecatresult)){
            ?>
          <div class="col-lg-4 col-md-7">
  <div class="portfolio-item" 
       onclick="window.location.href='viewsubcatgory.php?catid=<?php echo urlencode($homecatrow['id']); ?>'"
       style="cursor: pointer;">

    <div class="portfolio-image">
      <img src="images/categories/<?php echo htmlspecialchars($homecatrow['image']); ?>" 
           alt="<?php echo htmlspecialchars($homecatrow['catname']); ?>">
      <h4><?php echo htmlspecialchars($homecatrow['catname']); ?></h4>
    </div>
  </div>

  <!-- Separate button, no nesting -->
  <a href="viewsubcatgory.php?catid=<?php echo urlencode($homecatrow['id']); ?>" class="category-btn">
    <?php echo htmlspecialchars($homecatrow['catname']); ?>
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
