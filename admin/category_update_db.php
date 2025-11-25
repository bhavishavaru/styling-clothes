<?php
session_start();

if (isset($_SESSION['uname'])) {
    include_once('includes/config.php');
    
    if ($_SERVER['REQUEST_METHOD'] == 'POST') {
        // Extract and sanitize inputs
        $id = intval($_POST['id']); // id should be integer for safety
        $catname = mysqli_real_escape_string($conn, $_POST['catname']);
        $catdescription = mysqli_real_escape_string($conn, $_POST['catdescription']);
        
        // Set default filename as old image name (if exists)
        $filename = isset($_POST['oldimage']) ? $_POST['oldimage'] : '';
        $uploadDir = "../images/categories/";

        // Check if a new image file is uploaded
        if (isset($_FILES['image']) && $_FILES['image']['error'] == 0) {
            // Create unique filename
            $filename = time() . "_" . basename($_FILES['image']['name']);
            $path = $uploadDir . $filename;

            // Move uploaded file to destination folder
            if (move_uploaded_file($_FILES['image']['tmp_name'], $path)) {
                // Delete old image if it exists and is different from new image
                if (!empty($_POST['oldimage']) && $_POST['oldimage'] != $filename && file_exists($uploadDir . $_POST['oldimage'])) {
                    unlink($uploadDir . $_POST['oldimage']);
                }
            } else {
                $_SESSION['error'] = "File upload failed.";
                header("Location: category.php");
                exit();
            }
        }

        // Prepare update query
        $qry = "UPDATE categories SET catname='$catname', catdescription='$catdescription', image='$filename' WHERE id=$id";

        // Execute query and check for errors
        if (mysqli_query($conn, $qry)) {
            $_SESSION['success'] = "Category updated successfully.";
        } else {
            $_SESSION['error'] = "Category update failed: " . mysqli_error($conn);
        }

        header("Location: category.php");
        exit();

    } else {
        $_SESSION['error'] = "Invalid request method.";
        header("Location: category.php");
        exit();
    }

} else {
    $_SESSION['error'] = "You are not authorized to access this page without login.";
    header("Location: index.php");
    exit();
}
?>
