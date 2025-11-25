<?php
session_start();
if (isset($_SESSION['uname'])) {
    include_once('includes/config.php');
    extract($_POST); // You asked to keep this (generally not recommended)

    $subcatdescription = mysqli_real_escape_string($conn, $_POST['subcatdescription']);
    $filename = $_POST['oldimage']; // Default to old image

    if ($_FILES['image']['error'] == 0) {
        $filename = time() . "_" . $_FILES['image']['name'];
        $path = "../images/subcategories/" . $filename;

        if (move_uploaded_file($_FILES['image']['tmp_name'], $path)) {
            // Optionally delete old image
            $oldPath = "../images/subcategories/" . $_POST['oldimage'];
            if (!empty($_POST['oldimage']) && file_exists($oldPath)) {
                unlink($oldPath);
            }

            $qry = "UPDATE subcategories SET subcatname='$subcatname', subcatdescription='$subcatdescription', image='$filename' WHERE id=$id";

            mysqli_query($conn, $qry) or exit("Category update failed: " . mysqli_error($conn));
            $_SESSION['error'] = "SubCategory updated successfully";
            header("location:subcategory.php");
            exit();

        } else {
            $_SESSION['error'] = "File upload failed";
            header("location:subcategory.php");
            exit();
        }

    } else {
        $qry = "UPDATE subcategories SET subcatname='$subcatname', subcatdescription='$subcatdescription', image='$filename' WHERE id=$id";

        mysqli_query($conn, $qry) or exit("Category update failed: " . mysqli_error($conn));
        $_SESSION['error'] = "SubCategory updated successfully";
        header("location:subcategory.php");
        exit();
    }

} else {
    $_SESSION['error'] = "You are not authorized to access this page without login.";
    header("location:index.php");
    exit(); 
}
?>
