<?php
session_start();
if (!isset($_SESSION['uname'])) {
    $_SESSION['error'] = "You are not authorized to access the page without login.";
    header("Location: index.php");
    exit();
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="utf-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1" />
  <title>Product Add</title>
  <?php include_once('includes/style.php'); ?>
</head>
<body class="hold-transition sidebar-mini layout-fixed">
<div class="wrapper">

  <!-- Preloader -->
  <div class="preloader flex-column justify-content-center align-items-center">
    <img class="animation__shake" src="dist/img/AdminLTELogo.png" alt="AdminLTELogo" height="60" width="60" />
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
            <h1 class="m-0">Add Product</h1>
          </div>
          <div class="col-sm-6">
            <ol class="breadcrumb float-sm-right" aria-label="breadcrumb">
              <li class="breadcrumb-item"><a href="homepage.php">Home</a></li>
              <li class="breadcrumb-item"><a href="product.php">Products</a></li>
              <li class="breadcrumb-item active" aria-current="page">Add Product</li>
            </ol>
          </div>
        </div>
      </div>
    </div>

    <!-- Main Content -->
    <section class="content" role="main">
      <div class="container-fluid">
        <div class="row">
          <div class="col-md-12">

            <!-- Show session messages -->
            <?php if (isset($_SESSION['error'])): ?>
              <div class="alert alert-danger alert-dismissible fade show" role="alert">
                <?php echo htmlspecialchars($_SESSION['error']); unset($_SESSION['error']); ?>
                <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
              </div>
            <?php endif; ?>

            <?php if (isset($_SESSION['success'])): ?>
              <div class="alert alert-success alert-dismissible fade show" role="alert">
                <?php echo htmlspecialchars($_SESSION['success']); unset($_SESSION['success']); ?>
                <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
              </div>
            <?php endif; ?>

            <div class="card card-primary">
              <div class="card-header">
                <h3 class="card-title">PRODUCT ADD</h3>
              </div>

              <?php
              include_once('includes/config.php');

              $qry = "SELECT id, catname FROM categories ORDER BY catname ASC";
              $result = mysqli_query($conn, $qry);
              if (!$result) {
                  exit("Category query failed: " . mysqli_error($conn));
              }
              ?>

              <form action="product_add_db.php" method="post" enctype="multipart/form-data" novalidate>
                <div class="card-body">

                  <!-- Category Select -->
                  <div class="form-group">
                    <label for="catid">Select Category <span class="text-danger">*</span></label>
                    <select name="catid" id="catid" class="form-control" required aria-required="true" aria-describedby="catidHelp">
                      <option value="" disabled selected>Select category</option>
                      <?php while ($row = mysqli_fetch_assoc($result)): ?>
                        <option value="<?php echo (int)$row['id']; ?>"><?php echo htmlspecialchars($row['catname']); ?></option>
                      <?php endwhile; ?>
                    </select>
                    <small id="catidHelp" class="form-text text-muted">Please select the product category.</small>
                  </div>

                  <!-- Subcategory Select -->
                  <div class="form-group">
                    <label for="subcatid">Select Subcategory <span class="text-danger">*</span></label>
                    <select name="subcatid" id="subcatid" class="form-control" required aria-required="true" aria-describedby="subcatidHelp">
                      <option value="" disabled selected>Select category first</option>
                    </select>
                    <small id="subcatidHelp" class="form-text text-muted">Subcategories load after selecting category.</small>
                  </div>

                  <!-- Product Name -->
                  <div class="form-group">
                    <label for="productname">Product Name <span class="text-danger">*</span></label>
                    <input type="text" class="form-control" id="productname" name="productname" placeholder="Enter product name" required aria-required="true" />
                  </div>

                  <!-- Product Description -->
                  <div class="form-group">
                    <label for="productdescription">Product Description <span class="text-danger">*</span></label>
                    <textarea name="productdescription" id="productdescription" class="form-control" rows="4" placeholder="Enter product description" required aria-required="true"></textarea>
                  </div>

                  <!-- Product Price -->
                  <div class="form-group">
                    <label for="productprice">Product Price <span class="text-danger">*</span></label>
                    <input type="number" min="0" step="0.01" class="form-control" id="productprice" name="productprice" placeholder="Enter product price" required aria-required="true" />
                  </div>

                  <!-- Image Upload -->
                  <div class="form-group">
                    <label for="image">Select Image <span class="text-danger">*</span></label>
                    <div class="input-group">
                      <div class="custom-file">
                        <input type="file" class="custom-file-input" id="image" name="image" accept="image/*" required aria-required="true" />
                        <label class="custom-file-label" for="image">Choose file</label>
                      </div>
                    </div>
                  </div>

                </div>
                <div class="card-footer">
                  <button type="submit" class="btn btn-primary">Add Product</button>
                </div>
              </form>
            </div>

          </div>
        </div>
      </div>
    </section>
  </div>

  <!-- Footer -->
  <?php include_once('includes/footer.php'); ?>

  <!-- Control Sidebar -->
  <aside class="control-sidebar control-sidebar-dark"></aside>

</div>

<?php include_once('includes/script.php'); ?>

<script src="plugins/bs-custom-file-input/bs-custom-file-input.min.js"></script>
<script>
  $(function () {
    bsCustomFileInput.init();
  });

  // Load subcategories dynamically
  $('#catid').on('change', function () {
    const catid = $(this).val();
    if (catid) {
      $.ajax({
        url: 'getsubcat.php',
        type: 'GET',
        data: { id: catid },
        cache: false,
        success: function (data) {
          $('#subcatid').html(data);
        },
        error: function () {
          alert('Failed to load subcategories.');
          $('#subcatid').html('<option value="" disabled selected>Select category first</option>');
        }
      });
    } else {
      $('#subcatid').html('<option value="" disabled selected>Select category first</option>');
    }
  });
</script>

</body>
</html>
