<?php
session_start();
if (!isset($_SESSION['uname'])) {
  $_SESSION['error'] = "You are not authorized to access the page without login";
  header("location:index.php");
  exit();
}

include_once('db_connect.php');

$id = $_GET['id'];
$query = "SELECT * FROM slider WHERE id = $id";
$result = mysqli_query($conn, $query);
$row = mysqli_fetch_assoc($result);
?>

<?php include_once('includes/header.php'); ?>
<?php include_once('includes/sidebar.php'); ?>

<!-- Content Wrapper -->
<div class="content-wrapper">
  <div class="content-header">
    <div class="container-fluid">
      <h1>Edit Slider</h1>
    </div>
  </div>

  <section class="content">
    <div class="container-fluid">
      <div class="card card-warning">
        <div class="card-header">
          <h3 class="card-title">Edit Slide</h3>
        </div>

        <form action="slider_update_db.php" method="post" enctype="multipart/form-data">
          <input type="hidden" name="id" value="<?php echo $row['id']; ?>">

          <div class="card-body">
            <div class="form-group">
              <label>Title</label>
              <input type="text" name="name" class="form-control" value="<?php echo htmlspecialchars($row['name']); ?>" required>
            </div>

            <div class="form-group">
              <label>Button Link</label>
              <input type="text" name="button_link" class="form-control" value="<?php echo htmlspecialchars($row['button_link']); ?>">
            </div>

            <div class="form-group">
              <label>Current Image 1</label><br>
              <img src="uploads/<?php echo $row['image']; ?>" width="100"><br><br>
              <label>Upload New Image 1 (optional)</label>
              <input type="file" name="image" class="form-control">
              <input type="hidden" name="old_image" value="<?php echo $row['image']; ?>">
            </div>

            <div class="form-group">
              <label>Current Image 2</label><br>
              <img src="uploads/<?php echo $row['image2']; ?>" width="100"><br><br>
              <label>Upload New Image 2 (optional)</label>
              <input type="file" name="image2" class="form-control">
              <input type="hidden" name="old_image2" value="<?php echo $row['image2']; ?>">
            </div>
          </div>

          <div class="card-footer">
            <button type="submit" class="btn btn-success">Update Slide</button>
            <a href="slider.php" class="btn btn-secondary">Cancel</a>
          </div>
        </form>
      </div>
    </div>
  </section>
</div>

<?php include_once('includes/footer.php'); ?>
<?php include_once('includes/script.php'); ?>
