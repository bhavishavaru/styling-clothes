<?php
session_start();
if (isset($_SESSION['uname'])) {
    include_once('includes/config.php');
    extract($_POST);
    $filename = time() . "_" . $_FILES['image']['name'];
    $path = "../images/sliders/" . $filename;
    // $catdescription = mysqli_real_escape_string($conn, $_POST['catdescription']);
    if (move_uploaded_file($_FILES['image']['tmp_name'], $path)) {
        $qry = "INSERT INTO slider (name, button_link, image,image2) VALUES ('".$name."', '".$button_link."', '".$filename."','".$filename."')";
        mysqli_query($conn,$qry) or exit("categiry fail".mysqqli_error($conn));
        $_SESSION['error'] = "slide added successfully";
         header("location:slider.php");
        
    } else {
        $_SESSION['error'] = "File upload failed";
         header("location:slider.php");
    }

    
} else {
    $_SESSION['error'] = "You are not authorized to access this page without login.";
    header("location:index.php");
    exit();
}
?>
