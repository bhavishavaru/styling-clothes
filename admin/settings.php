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
            <h1 class="m-0">Site Settings</h1>
          </div><!-- /.col -->
          <div class="col-sm-6">
            <ol class="breadcrumb float-sm-right">
              <li class="breadcrumb-item"><a href="homepage.php">Home</a></li>
             
              <li class="breadcrumb-item active">Site Settingsgs</li>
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
                <h3 class="card-title">SITE SETTTINGS</h3>
              </div>
              <!-- /.card-header -->
              <!-- form start -->
                <?php
                include_once('includes/config.php');
                $qry = "SELECT * FROM sitesettings";
                $result = mysqli_query($conn, $qry) or exit("settings  query failed: " . mysqli_error($conn));
                $row = mysqli_fetch_array($result);
                ?>                           
              <form action="settings_add_db.php" method="post" enctype="multipart/form-data">
                <div class="card-body">
                 <div class="form-group">
                    <label for="exampleInputEmail1">Sitename</label>
                    <input type="text" class="form-control" id="sitename" name="sitename" placeholder="Enter sitename" value="<?php echo isset($row['sitename'])?$row['sitename']:"";?>">
                  </div>
                  <div class="form-group">
                    <label for="exampleInputPassword1">Address</label>
                    <textarea name="address" id="address" class="form-control"><?php echo isset($row['address'])?$row['address']:"";?></textarea>
                  </div>
                    <div class="form-group">
                    <label for="exampleInputEmail1">Phone no</label>
                    <input type="text" class="form-control" id="phoneno" name="phoneno" placeholder="Enter phone no" value="<?php echo isset($row['phoneno'])?$row['phoneno']:"";?>">
                  </div>
                  <div class="form-group">
                    <label for="exampleInputEmail1">Email</label>
                    <input type="text" class="form-control" id="email" name="email" placeholder="Enter email" value="<?php echo isset($row['email'])?$row['email']:"";?>">
                  </div>
                  <div class="form-group">
                    <label for="exampleInputFile">Select logo</label>
                    <div class="input-group">
                      <div class="custom-file">
                        <input type="file" class="custom-file-input" id="exampleInputFile" name="image">
                        <label class="custom-file-label" for="exampleInputFile">Choose file</label>
                      </div>
                      
                    </div>
                   
                  </div>
                   <?php
                    if(isset($row['image'])){
                    ?>
                   <div class="form-group">
                    
                    <input type="hidden" name="oldimage" value="<?php echo $row['image'];?>">
                    <img src="../images/logo/<?php echo $row['image']; ?>" alt="" width="200px">
                  </div>
                  <?php
                    }
                  ?>
                  
                </div>
                <!-- /.card-body -->

                <div class="card-footer">
                  <button type="submit" class="btn btn-primary">ADD</button>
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