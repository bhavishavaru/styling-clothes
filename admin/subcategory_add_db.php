<?php
session_start();
if (isset($_SESSION['uname'])) {
    include_once('includes/config.php');
    extract($_POST);
    $filename = time() . "_" . $_FILES['image']['name'];
    $path = "../images/subcategories/" . $filename;
    $subcatdescription = mysqli_real_escape_string($conn, $_POST['subcatdescription']);
    
    if (move_uploaded_file($_FILES['image']['tmp_name'], $path)) {
        $qry = "insert into  subcategories (catid,subcatname, subcatdescription, image) VALUES ('".$catid."','".$subcatname."', '".$subcatdescription."', '".$filename."')";
        
        mysqli_query($conn, $qry) or exit("subCategory insert failed".mysqli_error($conn)); 
        $_SESSION['error'] = "subCategory added successfully";
        header("location:settings.php");
        
            
        
    } else {
        $_SESSION['error'] = "File upload failed";
        header("location:settings.php");
        
    }

    
} else {
    $_SESSION['error'] = "You are not authorized to access this page without login.";
    header("location:index.php");
    exit();
}
?>
