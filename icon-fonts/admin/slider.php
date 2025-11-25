<?php
session_start();
if (!isset($_SESSION['uname'])) {
  $_SESSION['error'] = "You are not authorized to access the page without login";
  header("location:index.php");
  exit();
}

include_once('includes/header.php');
include_once('includes/sidebar.php');
include_once('db_connect.php');
?>

<!-- Content Wrapper -->
<div class="content-wrapper">
  <!-- Page Header -->
  <div class="content-header">
    <div class="container-fluid">
      <div class="row mb-2">
        <div class="col-sm-6"><h1 class="m-0">Slider</h1></div>
        <div class="col-sm-6">
          <ol class="breadcrumb float-sm-right">
            <li class="breadcrumb-item"><a href="homepage.php">Home</a></li>
            <li class="breadcrumb-item active">Slider</li>
            <li class="breadcrumb-item active"><a href="slider_edit.php">Edit</li>
          </ol>
        </div>
      </div>
    </div>
  </div>

  <!-- Main content -->
  <section class="content">
    <div class="container-fluid">
      <div class="row">

        <!-- Add Slide Form -->
        <div class="col-md-6">
          <div class="card card-primary">
            <div class="card-header"><h3 class="card-title">Add New Slide</h3></div>

            <form action="slider_add_db.php" method="post" enctype="multipart/form-data">
              <div class="card-body">

                <div class="form-group">
                  <label for="title">Title</label>
                  <input type="text" name="name" id="title" class="form-control" placeholder="Enter slide title" required>
                </div>

                <div class="form-group">
                  <label for="link">Button Link</label>
                  <input type="text" name="button_link" id="link" class="form-control" placeholder="Enter button link URL">
                </div>

                <div class="form-group">
                  <label for="image1">Select Image 1</label>
                  <div class="custom-file">
                    <input type="file" name="image" class="custom-file-input" id="image1" required>
                    <label class="custom-file-label" for="image1">Choose file</label>
                  </div>
                </div>

                <div class="form-group">
                  <label for="image2">Select Image 2</label>
                  <div class="custom-file">
                    <input type="file" name="image2" class="custom-file-input" id="image2">
                    <label class="custom-file-label" for="image2">Choose file (optional)</label>
                  </div>
                </div>

              </div>
              <div class="card-footer">
                <button type="submit" class="btn btn-primary">Add Slide</button>
              </div>
            </form>
          </div>
        </div>

        <!-- Slide List -->
        <div class="col-md-6">
          <div class="card card-info">
            <div class="card-header"><h3 class="card-title">Existing Slides</h3></div>
            <div class="card-body table-responsive p-0" style="max-height: 500px;">
              <table class="table table-bordered table-striped">
                <thead>
                  <tr>
                    <th>Title</th>
                    <th>Image</th>
                    <th>Link</th>
                    <th>Action</th>
                  </tr>
                </thead>
                <tbody>
                  <?php
                  $result = mysqli_query($conn, "SELECT * FROM slider ORDER BY id DESC");
                  while ($row = mysqli_fetch_assoc($result)) {
                  ?>
                    <tr>
                      <td><?php echo htmlspecialchars($row['name']); ?></td>
                      <td>
                        <?php if (!empty($row['image'])): ?>
                          <img src="uploads/<?php echo $row['image']; ?>" width="60">
                        <?php endif; ?>
                      </td>
                      <td><?php echo htmlspecialchars($row['button_link']); ?></td>
                      <td>
                        <a href="slider_edit.php?id=<?php echo $row['id']; ?>" class="btn btn-sm btn-primary">Edit</a>
                      </td>
                    </tr>
                  <?php } ?>
                </tbody>
              </table>
            </div>
          </div>
        </div>

      </div>
    </div>
  </section>
</div>

<?php include_once('includes/footer.php'); ?>
<?php include_once('includes/script.php'); ?>

<!-- JS to show selected file name -->
<script>
  $(document).ready(function () {
    bsCustomFileInput.init();
  });
</script>
