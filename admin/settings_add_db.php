<?php
session_start();
if (isset($_SESSION['uname'])) {
    include_once('includes/config.php');
    $selectsettings="select * from sitesettings";
    $settingResult= mysqli_query($conn,$selectsettings) or exit("setting select fail".mysqqli_error($conn));
    $settingCount=mysqli_num_rows($settingResult);
    $address = mysqli_real_escape_string($conn, $_POST['address']);
    extract($_POST);
    if($_FILES['image']['error']==0){
    $filename = time() . "_" . $_FILES['image']['name'];
    $path = "../images/logo/" . $filename;
    
     if (move_uploaded_file($_FILES['image']['tmp_name'], $path)) {
        if($settingCount>0){
            $qry = "update sitesettings set sitename='".$sitename."',address='".$address."',phoneno='".$phoneno."',email='".$email."' ,image='".$filename."')where id=1
            ";
        }else{
              $qry = "INSERT INTO sitesettings (sitename,address,phoneno,email, image) VALUES ('".$sitename."', '".$address."','".$phone."','".$email."', '".$filename."')";
        }
        // $qry = "INSERT INTO categories (catname, catdescription, image) VALUES ('".$sitename."', '".$address."','".$phone."','".$email."', '".$filename."')";
        mysqli_query($conn,$qry) or exit("categiry fail".mysqqli_error($conn));
        $_SESSION['error'] = "Category added successfully";
         header("location:category_add.php");
        
    } else {
        $_SESSION['error'] = "File upload failed";
         header("location:settings.php");
    }
   }else{
    if($settingCount>0){
            $qry = "update sitesettings set sitename='".$sitename."',address='".$address."',phoneno='".$phoneno."',email='".$email."'where id=1
            ";
        }else{
             $qry = "INSERT INTO sitesettings (sitename,address,phoneno,email, image) VALUES ('".$sitename."', '".$address."','".$phone."','".$email."', '".$filename."')";   
        }
        
        mysqli_query($conn,$qry) or exit("categiry fail".mysqqli_error($conn));
        $_SESSION['error'] = "Category added successfully";
         header("location:settings.php");
   }
    
} else {
    $_SESSION['error'] = "You are not authorized to access this page without login.";
    header("location:index.php");
    exit();
}
?>
