<?php
session_start();
include_once('includes/config.php');

if(isset($_SESSION['uname'])){

  // === Dynamic Counts ===
  $qry1 = mysqli_query($conn, "SELECT id FROM categories");
  $categories_count = mysqli_num_rows($qry1);

  $qry2 = mysqli_query($conn, "SELECT id FROM subcategories");
  $subcategories_count = mysqli_num_rows($qry2);

  $qry3 = mysqli_query($conn, "SELECT id FROM products");
  $product_count = mysqli_num_rows($qry3);

  $qry4 = mysqli_query($conn, "SELECT id FROM orders");
  $order_count = mysqli_num_rows($qry4);
  
  $qry5 = mysqli_query($conn, "SELECT id FROM contact_messages");
  $contact_count = mysqli_num_rows($qry5);
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <title>Dashboard | Dashboard</title>
  <?php include_once('includes/style.php'); ?>
</head>
<body class="hold-transition sidebar-mini layout-fixed">
<div class="wrapper">

  <!-- Preloader -->
  <div class="preloader flex-column justify-content-center align-items-center">
    <img class="animation__shake" src="dist/img/AdminLTELogo.png" alt="AdminLTELogo" height="60" width="60">
  </div>

  <!-- Navbar -->
  <?php include_once('includes/header.php'); ?>
  <!-- Sidebar -->
  <?php include_once('includes/sidebar.php'); ?>

  <!-- Content Wrapper -->
  <div class="content-wrapper">
    <!-- Content Header -->
    <div class="content-header">
      <div class="container-fluid">
        <div class="row mb-2">
          <div class="col-sm-6">
            <h1 class="m-0">Dashboard</h1>
          </div>
          <div class="col-sm-6">
            <ol class="breadcrumb float-sm-right">
              <li class="breadcrumb-item"><a href="#">Home</a></li>
              <li class="breadcrumb-item active">Dashboard</li>
            </ol>
          </div>
        </div>
      </div>
    </div>
    <!-- /.content-header -->

    <!-- Main content -->
    <section class="content">
      <div class="container-fluid">
        <div class="row">
          <!-- Category -->
          <div class="col-lg-3 col-6">
            <div class="small-box bg-info">
              <div class="inner">
                <h3><?php echo $categories_count; ?></h3>
                <p>Categoriers</p>
              </div>
              <div class="icon">
                <i class="fas fa-th-large"></i> <!-- 🟦 Category Icon -->
              </div>
              <a href="category.php" class="small-box-footer">More info <i class="fas fa-arrow-circle-right"></i></a>
            </div>
          </div>

          <!-- Subcategories -->
          <div class="col-lg-3 col-6">
            <div class="small-box bg-success">
              <div class="inner">
                <h3><?php echo $subcategories_count; ?></h3>
                <p>Subcategories</p>
              </div>
              <div class="icon">
                <i class="fas fa-layer-group"></i> <!-- 🟩 Subcategory Icon -->
              </div>
              <a href="subcategory.php" class="small-box-footer">More info <i class="fas fa-arrow-circle-right"></i></a>
            </div>
          </div>

          <!-- Places -->
          <div class="col-lg-3 col-6">
            <div class="small-box bg-warning">
              <div class="inner">
                <h3><?php echo $product_count; ?></h3>
                <p>product</p>
              </div>
              <div class="icon">
                <i class="fas fa-map-marker-alt"></i> <!-- 🟨 Place Icon -->
              </div>
              <a href="food.php" class="small-box-footer">More info <i class="fas fa-arrow-circle-right"></i></a>
            </div>
          </div>

          <!-- Gallery -->
          
            <div class="col-lg-3 col-6">
              <div class="small-box bg-danger">
                <div class="inner">
                  <h3><?php echo $order_count; ?></h3>
                  <p>order</p>
                </div>
                <div class="icon">
                  <i class="fas fa-images"></i> <!-- 🟥 Gallery Icon -->
                </div>
                <a href="order.php" class="small-box-footer">More info <i class="fas fa-arrow-circle-right"></i></a>
              </div>
            </div>

          <!-- Contact -->
          <div class="col-lg-3 col-6">
            <div class="small-box bg-primary">
              <div class="inner">
                <h3><?php echo $contact_count; ?></h3>
                <p>Contact</p>
              </div>
              <div class="icon">
                <i class="fas fa-address-book"></i> <!-- 🟦 Contact Icon -->
              </div>
              <a href="msg.php" class="small-box-footer">More info <i class="fas fa-arrow-circle-right"></i></a>
            </div>
          </div>

        </div>
      </div>
    </section>
    <!-- /.content -->
  </div>
  <!-- /.content-wrapper -->

  <?php include_once('includes/footer.php'); ?>

</div>
<!-- ./wrapper -->

<?php include_once('includes/script.php'); ?>
</body>
</html>
<?php
}else{
    $_SESSION['error']= "You are not authorized to access this page without login";
    header("location:index.php");
}
?>