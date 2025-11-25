<?php
session_start();
if (isset($_SESSION['uname'])) {
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <title>Edit category</title>

  <!-- Add your styles -->
  <?php include_once('includes/style.php'); ?>
</head>
<body class="hold-transition sidebar-mini layout-fixed">
<div class="wrapper">

  <!-- Preloader -->
  <div class="preloader flex-column justify-content-center align-items-center">
    <img class="animation__shake" src="dist/img/AdminLTELogo.png" alt="AdminLTELogo" height="60" width="60">
  </div>

  <!-- Navbar & Sidebar -->
  <?php include_once('includes/header.php'); ?>
  <?php include_once('includes/sidebar.php'); ?>

  <!-- Content Wrapper -->
  <div class="content-wrapper">
    <!-- Page Header -->
    <div class="content-header">
      <div class="container-fluid">
        <div class="row mb-2">
          <div class="col-sm-6"><h1 class="m-0">Edit category</h1></div>
          <div class="col-sm-6">
            <ol class="breadcrumb float-sm-right">
              <li class="breadcrumb-item"><a href="homepage.php">Home</a></li>
              <li class="breadcrumb-item"><a href="category.php">category</a></li>
              <li class="breadcrumb-item active">Edit category</li>
            </ol>
          </div>
        </div>
      </div>
    </div>

    <!-- Main Content -->
    <section class="content">
      <div class="container-fluid">
        <div class="row">
          <div class="col-md-12">
            <div class="card card-primary">
              <div class="card-header"><h3 class="card-title">category Edit</h3></div>

              <?php
              include_once('includes/config.php');

              $id = isset($_REQUEST['id']) ? intval($_REQUEST['id']) : die("Invalid ID");
              $qry = "SELECT * FROM categories WHERE id = $id";
              $result = mysqli_query($conn, $qry) or die("Query failed: " . mysqli_error($conn));
              $row = mysqli_fetch_assoc($result);
              ?>

              <form action="category_update_db.php" method="post" enctype="multipart/form-data">
                <div class="card-body">
                  

                  

                  <div class="form-group">
                    <label for="productName">category Name</label>
                    <input type="text" class="form-control" id="productName" name="catname" value="<?php echo htmlspecialchars($row['catname']); ?>" required>
                    <input type="hidden" name="id" value="<?php echo (int)$row['id']; ?>">
                  </div>

                  <div class="form-group">
                    <label for="productDesc">category Description</label>
                    <textarea name="catdescription" id="productDesc" class="form-control" rows="4" required><?php echo htmlspecialchars($row['catdescription']); ?></textarea>
                  </div>

                  <div class="form-group">
                    <label for="newImage">Select New Image</label>
                    <div class="input-group">
                      <div class="custom-file">
                        <input type="file" class="custom-file-input" id="newImage" name="image">
                        <label class="custom-file-label" for="newImage">Choose file</label>
                      </div>
                    </div>
                  </div>

                  <div class="form-group">
                    <label>Old Image</label><br>
                    <input type="hidden" name="oldimage" value="<?php echo htmlspecialchars($row['image']); ?>">
                    <?php
                      $imagePath = "../images/categories/" . $row['image'];
                      if (!empty($row['image']) && file_exists($imagePath)) {
                          echo '<img src="' . $imagePath . '" width="200px" alt="Old Image">';
                      } else {
                          echo '<p class="text-danger">Image not found.</p>';
                      }
                    ?>
                  </div>

                </div>

                <div class="card-footer">
                  <button type="submit" class="btn btn-primary">Update Product</button>
                </div>
              </form>

            </div>
          </div>
        </div>
      </div>
    </section>
  </div>

  <?php include_once('includes/footer.php'); ?>
  <aside class="control-sidebar control-sidebar-dark"></aside>
</div>

<!-- Scripts -->
<?php include_once('includes/script.php'); ?>
<script src="plugins/bs-custom-file-input/bs-custom-file-input.min.js"></script>
<script>
  $(function () {
    bsCustomFileInput.init(); // for custom file input label
  });
</script>
</body>
</html>
<?php
} else {
  $_SESSION['error'] = "You are not authorized to access the page without login.";
  header("location: index.php");
}
?>
