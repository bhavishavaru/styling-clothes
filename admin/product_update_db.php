<?php
session_start();

if (!isset($_SESSION['uname'])) {
    $_SESSION['error'] = "You are not authorized to access this page without login.";
    header("Location: index.php");
    exit();
}

include_once('includes/config.php');

$id = isset($_POST['id']) ? intval($_POST['id']) : 0;
$catid = isset($_POST['catid']) ? intval($_POST['catid']) : 0;
$subcatid = isset($_POST['subcatid']) ? intval($_POST['subcatid']) : 0;
$productname = isset($_POST['productname']) ? trim($_POST['productname']) : '';
$productdescription = isset($_POST['productdescription']) ? trim($_POST['productdescription']) : '';
$productprice = isset($_POST['productprice']) ? floatval($_POST['productprice']) : 0;
$oldimage = isset($_POST['oldimage']) ? $_POST['oldimage'] : '';

if ($id <= 0 || $catid <= 0 || $subcatid <= 0 || $productname === '' || $productdescription === '' || $productprice <= 0) {
    $_SESSION['error'] = "Please fill all required fields with valid data.";
    header("Location: product_edit.php?id=$id");
    exit();
}

$imageToUpdate = $oldimage;
$uploadDir = "../images/products/";

if (isset($_FILES['image']) && $_FILES['image']['error'] === UPLOAD_ERR_OK) {
    $fileTmpPath = $_FILES['image']['tmp_name'];
    $fileName = $_FILES['image']['name'];
    $fileSize = $_FILES['image']['size'];

    // Validate extension
    $ext = strtolower(pathinfo($fileName, PATHINFO_EXTENSION));
    $allowed = ['jpg', 'jpeg', 'png', 'gif'];

    if (!in_array($ext, $allowed)) {
        $_SESSION['error'] = "Only JPG, JPEG, PNG, and GIF files are allowed.";
        header("Location: product_edit.php?id=$id");
        exit();
    }

    // Validate MIME type for extra security
    $finfo = finfo_open(FILEINFO_MIME_TYPE);
    $mimeType = finfo_file($finfo, $fileTmpPath);
    finfo_close($finfo);

    $allowedMimeTypes = ['image/jpeg', 'image/png', 'image/gif'];
    if (!in_array($mimeType, $allowedMimeTypes)) {
        $_SESSION['error'] = "Invalid file type uploaded.";
        header("Location: product_edit.php?id=$id");
        exit();
    }

    // Optional: File size limit (e.g. 2MB)
    $maxFileSize = 2 * 1024 * 1024;
    if ($fileSize > $maxFileSize) {
        $_SESSION['error'] = "File size must be less than 2MB.";
        header("Location: product_edit.php?id=$id");
        exit();
    }

    // Generate safe filename
    $newFileName = time() . "_" . bin2hex(random_bytes(8)) . "." . $ext;
    $destPath = $uploadDir . $newFileName;

    // Ensure upload directory exists
    if (!is_dir($uploadDir) && !mkdir($uploadDir, 0755, true)) {
        $_SESSION['error'] = "Failed to create upload directory.";
        header("Location: product_edit.php?id=$id");
        exit();
    }

    if (move_uploaded_file($fileTmpPath, $destPath)) {
        // Delete old image if exists and different from default/empty
        if (!empty($oldimage) && file_exists($uploadDir . $oldimage)) {
            unlink($uploadDir . $oldimage);
        }
        $imageToUpdate = $newFileName;
    } else {
        $_SESSION['error'] = "File upload failed.";
        header("Location: product_edit.php?id=$id");
        exit();
    }
}

// Use prepared statement to avoid SQL injection
$stmt = $conn->prepare("UPDATE products SET catid=?, subcatid=?, productname=?, productdescription=?, productprice=?, image=? WHERE id=?");

if ($stmt === false) {
    $_SESSION['error'] = "Database error: " . $conn->error;
    header("Location: product_edit.php?id=$id");
    exit();
}

$stmt->bind_param("iissdsi", $catid, $subcatid, $productname, $productdescription, $productprice, $imageToUpdate, $id);

if ($stmt->execute()) {
    $_SESSION['success'] = "Product updated successfully.";
} else {
    $_SESSION['error'] = "Update failed: " . $stmt->error;
}

$stmt->close();

header("Location: product_edit.php?id=$id");
exit();
?>
