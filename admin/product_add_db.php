<?php
session_start();

if (!isset($_SESSION['uname'])) {
    $_SESSION['error'] = "You are not authorized to access this page without login.";
    header("Location: index.php");
    exit();
}

include_once('includes/config.php');

// Sanitize and validate input
$catid = isset($_POST['catid']) ? (int)$_POST['catid'] : 0;
$subcatid = isset($_POST['subcatid']) ? (int)$_POST['subcatid'] : 0;
$productname = isset($_POST['productname']) ? trim($_POST['productname']) : '';
$productdescription = isset($_POST['productdescription']) ? trim($_POST['productdescription']) : '';
$productprice = isset($_POST['productprice']) ? floatval($_POST['productprice']) : 0;

if ($catid <= 0 || $subcatid <= 0 || empty($productname) || empty($productdescription) || $productprice <= 0) {
    $_SESSION['error'] = "Please fill all required fields with valid values.";
    header("Location: product_add.php");
    exit();
}

// Check if file uploaded without errors
if (!isset($_FILES['image']) || $_FILES['image']['error'] !== UPLOAD_ERR_OK) {
    $_SESSION['error'] = "Please upload a valid image file.";
    header("Location: product_add.php");
    exit();
}

// Validate file type (image only)
$allowed_types = ['image/jpeg', 'image/png', 'image/gif'];
$finfo = finfo_open(FILEINFO_MIME_TYPE);
$file_mime = finfo_file($finfo, $_FILES['image']['tmp_name']);
finfo_close($finfo);

if (!in_array($file_mime, $allowed_types)) {
    $_SESSION['error'] = "Only JPG, PNG, and GIF image types are allowed.";
    header("Location: product_add.php");
    exit();
}

// Limit file size (optional) - example 2MB max
$maxFileSize = 2 * 1024 * 1024;
if ($_FILES['image']['size'] > $maxFileSize) {
    $_SESSION['error'] = "File size must be less than 2MB.";
    header("Location: product_add.php");
    exit();
}

// Prepare safe filename
$ext = strtolower(pathinfo($_FILES['image']['name'], PATHINFO_EXTENSION));
$filename = time() . "_" . bin2hex(random_bytes(8)) . "." . $ext;
$upload_dir = "../images/products/";
$upload_path = $upload_dir . $filename;

// Ensure upload directory exists
if (!is_dir($upload_dir) && !mkdir($upload_dir, 0755, true)) {
    $_SESSION['error'] = "Failed to create upload directory.";
    header("Location: product_add.php");
    exit();
}

// Move uploaded file
if (!move_uploaded_file($_FILES['image']['tmp_name'], $upload_path)) {
    $_SESSION['error'] = "File upload failed.";
    header("Location: product_add.php");
    exit();
}

// Use prepared statement to insert data
$stmt = $conn->prepare("INSERT INTO products (catid, subcatid, productname, productdescription, productprice, image) VALUES (?, ?, ?, ?, ?, ?)");
if ($stmt === false) {
    $_SESSION['error'] = "Database error: " . $conn->error;
    // Remove uploaded file on error
    unlink($upload_path);
    header("Location: product_add.php");
    exit();
}

// Bind params and execute
$stmt->bind_param("iissds", $catid, $subcatid, $productname, $productdescription, $productprice, $filename);

if ($stmt->execute()) {
    $_SESSION['success'] = "Product added successfully.";
} else {
    $_SESSION['error'] = "Failed to add product: " . $stmt->error;
    // Remove uploaded file on failure
    unlink($upload_path);
}

$stmt->close();

header("Location: product_add.php");
exit();
?>
