<?php
session_start();
if (isset($_SESSION['uname'])) {
    include_once('includes/config.php');
    extract($_POST);
    $filename = time() . "_" . $_FILES['image']['name'];
    $path = "../images/products/" . $filename;
    $producttdescription = mysqli_real_escape_string($conn, $_POST['productdescription']);
    
    if (move_uploaded_file($_FILES['image']['tmp_name'], $path)) {
        // $qry = "insert into  products (catid,subcatid,productname, productdescription,productprice ,image) VALUES ('".$catid."','".$subcatid."','".$productname."', '".$productdescription."','".$productprice."', '".$filename."')";
        $qry = "INSERT INTO products (catid, subcatid, productname, productdescription, productprice, image) 
        VALUES ('".$catid."', '".$subcatid."', '".$productname."', '".$productdescription."', '".$productprice."', '".$filename."')";

        mysqli_query($conn, $qry) or exit("subCategory insert failed".mysqli_error($conn)); 
        $_SESSION['error'] = "products added successfully";
        header("location:product_add.php");
        
            
        
    } else {
        $_SESSION['error'] = "File upload failed";
        header("location:product_add.php");
        
    }

    
} else {
    $_SESSION['error'] = "You are not authorized to access this page without login.";
    header("location:index.php");
    exit();
}
?>
