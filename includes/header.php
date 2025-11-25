<!-- Page Preloder -->
<div id="preloder">
    <div class="loader"></div>
</div>

<!-- Latest Font Awesome CDN -->
<link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.7.2/css/all.min.css" rel="stylesheet">



<!-- Header section -->
<header class="header-section">
    <nav class="navbar navbar-expand-md navbar-dark bg-dark site-navbar">
        <a class="navbar-brand site-logo" href="index.php">
            <img src="img/download.webp" class="logo" alt="">
            <div class="text-part">
                <h2><span>In</span>Style</h2>
                <p>Fashion Forward</p>
            </div>
        </a>

        <button class="navbar-toggler d-lg-none" type="button" data-toggle="collapse"
            data-target="#collapsibleNavId" aria-controls="collapsibleNavId" aria-expanded="false"
            aria-label="Toggle navigation">
            <span class="navbar-toggler-icon"></span>
        </button>

        <div class="collapse navbar-collapse" id="collapsibleNavId">
            <!-- Main menu -->
            <ul class="navbar-nav ml-auto mt-2 mt-lg-0">

                <li class="nav-item">
                    <a class="nav-link" href="index.php">Home</a>
                </li>

                <!-- Product Dropdown with Mega Menu -->
                <li class="nav-item dropdown">
                    <a class="nav-link dropdown-toggle" href="#" data-toggle="dropdown">Product</a>
                    <ul class="dropdown-menu megamenu p-4" role="menu">
                        <li>
                            <div class="row">
                                <?php
                                $catqry = "SELECT * FROM categories ORDER BY id DESC LIMIT 6";
                                $catresult = mysqli_query($conn, $catqry) or exit("Category query failed: " . mysqli_error($conn));

                                while ($catrow = mysqli_fetch_array($catresult)) {
                                    $subcatqry = "SELECT * FROM subcategories WHERE catid = '" . $catrow['id'] . "'";
                                    $subcatresult = mysqli_query($conn, $subcatqry) or exit("Subcategory query failed: " . mysqli_error($conn));
                                ?>
                                    <div class="col-4">
                                        <h6 class="title">
                                            <a href="viewproduct.php?catid=<?php echo $catrow['id']; ?>" style="text-decoration: none; color: inherit;">
                                                <?php echo htmlspecialchars($catrow['catname']); ?>
                                            </a>
                                        </h6>
                                        <div class="content">
                                            <ul class="list-unstyled">
                                                <?php while ($subcatrow = mysqli_fetch_array($subcatresult)) { ?>
												
                                                    <li>
                                                        <a href="viewproduct.php?catid=<?php echo $catrow['id']; ?>&subcatid=<?php echo $subcatrow['id']; ?>">
                                                            <?php echo htmlspecialchars($subcatrow['subcatname']); ?>
                                                        </a>
                                                    </li>
                                                <?php } ?>
                                            </ul>
                                        </div>
                                    </div>
                                <?php } ?>
                            </div>
                        </li>
                    </ul>
                </li>

                <!-- Other Static Menu Items -->
                
                 <li class="nav-item">
                    <a class="nav-link" href="about.php">about</a>
                </li>

                <!-- <li class="nav-item">
                    <a class="nav-link" href="portfolio.html">Portfolio</a>
                </li> -->

                <!-- Shop Dropdown -->
                <li class="nav-item dropdown">
                    <a class="nav-link dropdown-toggle" href="#" id="navbarDropdown" data-bs-toggle="dropdown">Shop</a>
                    <ul class="dropdown-menu" aria-labelledby="navbarDropdown">
                        <?php
                        $catqry = "SELECT * FROM categories ORDER BY id DESC";

                        $catresult = mysqli_query($conn, $catqry) or exit("Category query failed: " . mysqli_error($conn));
                        while ($catrow = mysqli_fetch_array($catresult)) {
                        ?>
                            <li>
                                <a class="dropdown-item" href="viewsubcatgory.php?catid=<?php echo urlencode($catrow['id']); ?>">
                                    <?php echo htmlspecialchars($catrow['catname']); ?>
                                </a>
                            </li>
                        <?php } ?>
                    </ul>
                </li>

               
              <div class="header-search">
             <input type="text" placeholder="Search..." class="search-input">
             <!-- <button class="search-btn"><i class="fa fa-search"></i></button> -->
            </div>


                <li class="nav-item">
                    <a class="nav-link" href="blog.php">Blog</a>
                </li>

                <li class="nav-item">
                    <a class="nav-link" href="contact.php">Contact</a>
                </li>
                <li class="nav-item">
                    <a class="nav-link" href="whishlist.php"><i class="fa-solid fa-heart"></i></a>
                </li>
                <li class="nav-item">
                    <a class="nav-link" href="shopcart1.php"><i  class="fa-solid fa-cart-plus"></i></a>
                </li>
            </ul>

            <!-- Social Icons -->
            <!-- <div class="social-links my-2 my-lg-0">
                <a href="#"><i class="fa fa-pinterest"></i></a>

                <a href="#"><i class="fa fa-facebook"></i></a>
                <a href="#"><i class="fa fa-twitter"></i></a>
                
            </div> -->
        </div>
    </nav>
</header>
<!-- Header section end -->
