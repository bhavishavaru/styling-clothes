<?php
session_start();
if (isset($_SESSION['uname'])) {
    include_once('includes/config.php');
    extract($_POST);
    $filename = time() . "_" . $_FILES['image']['name'];
    $path = "../images/categories/" . $filename;
    $catdescription = mysqli_real_escape_string($conn, $_POST['catdescription']);
    if (move_uploaded_file($_FILES['image']['tmp_name'], $path)) {
        $qry = "INSERT INTO categories (catname, catdescription, image) VALUES ('".$catname."', '".$catdescription."', '".$filename."')";
        mysqli_query($conn,$qry) or exit("categiry fail".mysqqli_error($conn));
        $_SESSION['error'] = "Category added successfully";
         header("location:category_add.php");
        
    } else {
        $_SESSION['error'] = "File upload failed";
         header("location:category_add.php");
    }

    
} else {
    $_SESSION['error'] = "You are not authorized to access this page without login.";
    header("location:index.php");
    exit();
}
?>
