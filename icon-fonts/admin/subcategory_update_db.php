<?php
session_start();
if (isset($_SESSION['uname'])) {
    include_once('includes/config.php');
    extract($_POST);
    $subcatdescription = mysqli_real_escape_string($conn, $_POST['subcatdescription']);
   if($_FILES['image']['error']==0){
     $filename = time() . "_" . $_FILES['image']['name'];
     $path = "../images/subcategories/" . $filename;
    //  $subcatdescription = mysqli_real_escape_string($conn, $_POST['subcatdescription']);
      if (move_uploaded_file($_FILES['image']['tmp_name'], $path)) {
       $qry = "UPDATE subcategories SET subcatname='$subcatname', subcatdescription='$subcatdescription', image='$filename' WHERE id=$id";


        mysqli_query($conn,$qry) or exit("categiry fail".mysqqli_error($conn));
        $_SESSION['error'] = "SubCategory update successfully";
         header("location:subcategory.php");
        
        } else {
        $_SESSION['error'] = "File upload failed";
         header("location:subcategory.php");
        }

    } else {
        $qry = "UPDATE subcategories SET subcatname='$subcatname', subcatdescription='$subcatdescription', image='$filename' WHERE id=$id";


        mysqli_query($conn,$qry) or exit("categiry fail".mysqli_error($conn));
        $_SESSION['error'] = "SubCategory updatte successfully";
         header("location:subcategory.php");
        
    }

}else{
$_SESSION['error'] = "You are not authorized to access this page without login.";
header("location:index.php");
exit(); 
}
?>


