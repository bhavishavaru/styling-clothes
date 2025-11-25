<?php
session_start();
if (isset($_SESSION['uname'])) {
    include_once('includes/config.php');
    extract($_POST);
    $productdescription = mysqli_real_escape_string($conn, $_POST['$productdescription']);
   if($_FILES['image']['error']==0){
     $filename = time() . "_" . $_FILES['image']['name'];
     $path = "../images/products/" . $filename;
     $productdescription = mysqli_real_escape_string($conn, $_POST['$productdescription']);
      if (move_uploaded_file($_FILES['image']['tmp_name'], $path)) {
      $qry = "UPDATE products SET productname='$productname', productdescription='$productdescription', image='$filename' WHERE id=$id";


        mysqli_query($conn,$qry) or exit("categiry fail".mysqqli_error($conn));
        $_SESSION['error'] = "Category update successfully";
         header("location:product.php");
        
        } else {
        $_SESSION['error'] = "File upload failed";
         header("location:product.php");
        }

    } else {
       
       $qry = "UPDATE products SET productname='$productname', productdescription='$productdescription', image='$filename' WHERE id=$id";

        mysqli_query($conn,$qry) or exit("categiry fail".mysqqli_error($conn));
        $_SESSION['error'] = "Category updatte successfully";
         header("location:product.php");
        
    }

}else{
$_SESSION['error'] = "You are not authorized to access this page without login.";
header("location:index.php");
exit(); 
}
?>


