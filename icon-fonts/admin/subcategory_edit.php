<?php
session_start();
if(isset($_SESSION['uname'])){
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <title>project2</title>

  <!-- add your style here -->
   <?php
   include_once('includes/style.php');
   ?>
  
</head>
<body class="hold-transition sidebar-mini layout-fixed">
<div class="wrapper">

  <!-- Preloader -->
  <div class="preloader flex-column justify-content-center align-items-center">
    <img class="animation__shake" src="dist/img/AdminLTELogo.png" alt="AdminLTELogo" height="60" width="60">
  </div>

 <!-- add navbar here -->
  <?php
  include_once('includes/header.php');
  ?>
  <!-- add Sidebar here -->
  <?php
  include_once('includes/sidebar.php');
  ?>

  <!-- Content Wrapper. Contains page content -->
 <div class="content-wrapper">
    <!-- Content Header (Page header) -->
    <div class="content-header">
      <div class="container-fluid">
        <div class="row mb-2">
          <div class="col-sm-6">
            <h1 class="m-0">Categories</h1>
          </div><!-- /.col -->
          <div class="col-sm-6">
            <ol class="breadcrumb float-sm-right">
              <li class="breadcrumb-item"><a href="homepage.php">Home</a></li>
              <li class="breadcrumb-item"><a href="subcategory.php">SubCategory</a></li>
              <li class="breadcrumb-item active">subcategory edit</li>
            </ol>
          </div><!-- /.col -->
        </div><!-- /.row -->
      </div><!-- /.container-fluid -->
    </div>
    <!-- /.content-header -->

    <!-- Main content -->
    <section class="content">
      <div class="container-fluid">
        <!-- Small boxes (Stat box) -->
        <div class="row">
          <div class="col-md-12">
             <div class="card card-primary">
              <div class="card-header">
                <h3 class="card-title">SUBCATEGORY EDIT</h3>
              </div>
              <!-- /.card-header -->
              <!-- form start -->
               <?php
              //  include_once('includes/config.php');
              //  $id=$_REQUEST['id'];
              //  $qry = "select * from categories where id=$id";
               
              //  $result = mysqli_query($conn, $qry) or exit("Category query failed: " . mysqli_error($conn));
              //  $row=mysqli_fetch_array($result);
              
            include_once('includes/config.php');


            $id = isset($_REQUEST['id']) ? intval($_REQUEST['id']) : die("Invalid ID");


            $qry = "SELECT * FROM subcategories WHERE id = $id";
            $result = mysqli_query($conn, $qry) or exit("Category query failed: " . mysqli_error($conn));


            $row = mysqli_fetch_array($result);
            
            
            $catqry = "SELECT * FROM categories";
            $catresult = mysqli_query($conn, $catqry) or exit("Category query failed: " . mysqli_error($conn));
               
              
            ?>

                 
              <form action="subcategory_update_db.php" method="post" enctype="multipart/form-data">
                <div class="card-body">
                  <div class="form-group">
                    <label for="exampleInputEmail1">select Category name</label>
                    <select name="catid" id="catid" class="form-control">
                      <option value=" " selected disabled>select category</option>
                    
                    <?php
                while ($catrow = mysqli_fetch_array($catresult)) {
               $selected = (isset($catid) && $catid == $catrow['id']) ? "selected" : "";
                 ?>
              <option value="<?php echo htmlspecialchars($catrow['id']); ?>" <?php echo $selected; ?>>
            <?php echo htmlspecialchars($catrow['catname']); ?>
           </option>
        <?php
        }  // Proper closing of the while loop
        ?>

                    
                    </select>
                  </div>
                  <div class="form-group">
                    <label for="exampleInputEmail1">SubCategory name</label>
                    <input type="text" class="form-control" id="subcatname" name="subcatname" placeholder="Enter subcategoryname" value="<?php echo $row['subcatname'];?>">
                    <input type="hidden" name="id" value="<?php echo $row['id'];?>">
                  </div>
                  <div class="form-group">
                  <label for="exampleInputPassword1">SubCategory Description</label>
                    <textarea name="subcatdescription" id="subcatdescription" class="form-control"><?php echo $row['subcatdescription']; ?></textarea>

                  </div>
                  <div class="form-group">
                    <label for="exampleInputFile">select Image</label>
                    <div class="input-group">
                      <div class="custom-file">
                        <input type="file" class="custom-file-input" id="exampleInputFile" name="image">
                        <label class="custom-file-label" for="exampleInputFile">Choose file</label>
                       
                      </div>
                    
                      
                    </div>
                  </div>
                   <div class="form-group">
                    <label for="exampleInputPassword1">OLD IMAGE</label>
                    <input type="hidden" name="oldimage" value="<?php echo $row['image'];?>">
                    <img src="../images/categories/<?php echo $row['image']; ?>" alt="" width="200px">
                  </div>
                  
                </div>
                <!-- /.card-body -->

                <div class="card-footer">
                  <button type="submit" class="btn btn-primary">update</button>
                </div>
              </form>
            </div>
                
              </div>
              <!-- /.card-header -->
              
          
        </div>
        <!-- /.row -->
        
      </div><!-- /.container-fluid -->
    </section>
    <!-- /.content -->
  </div>
  <!-- /.content-wrapper -->
  <!-- add your footer here -->
  <?php
  include_once('includes/footer.php');
  ?>
  <!-- Control Sidebar -->
  <aside class="control-sidebar control-sidebar-dark">
    <!-- Control sidebar content goes here -->
  </aside>
  <!-- /.control-sidebar -->
</div>
<!-- ./wrapper -->

<!-- jQuery -->
<!-- add script here -->
<?php
include_once('includes/script.php');
?>
</body>
</html>
<?php
}else{
  $_SESSION['error'] = "you are not authories to access the page without login";
  header("location:index.php");
}
?>