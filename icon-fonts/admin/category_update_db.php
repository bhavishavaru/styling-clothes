<?php
session_start();
if (isset($_SESSION['uname'])) {
    include_once('includes/config.php');
    extract($_POST);
    $catdescription = mysqli_real_escape_string($conn, $_POST['catdescription']);
   if($_FILES['image']['error']==0){
     $filename = time() . "_" . $_FILES['image']['name'];
     $path = "../images/categories/" . $filename;
     $catdescription = mysqli_real_escape_string($conn, $_POST['catdescription']);
      if (move_uploaded_file($_FILES['image']['tmp_name'], $path)) {
      $qry = "UPDATE categories SET catname='$catname', catdescription='$catdescription', image='$filename' WHERE id=$id";


        mysqli_query($conn,$qry) or exit("categiry fail".mysqqli_error($conn));
        $_SESSION['error'] = "Category update successfully";
         header("location:category.php");
        
        } else {
        $_SESSION['error'] = "File upload failed";
         header("location:category.php");
        }

    } else {
       
       $qry = "UPDATE categories SET catname='$catname', catdescription='$catdescription', image='$filename' WHERE id=$id";

        mysqli_query($conn,$qry) or exit("categiry fail".mysqqli_error($conn));
        $_SESSION['error'] = "Category updatte successfully";
         header("location:category.php");
        
    }

}else{
$_SESSION['error'] = "You are not authorized to access this page without login.";
header("location:index.php");
exit(); 
}
?>


