<?php
include_once('includes/config.php');
session_start();


if (!isset($_SESSION['wishlist'])) {
    $_SESSION['wishlist'] = [];
}

if (isset($_GET['id'])) {
    $product_id = (int)$_GET['id'];

    if (!in_array($product_id, $_SESSION['wishlist'])) {
        $_SESSION['wishlist'][] = $product_id;
    }

    header("Location: whishlist.php");
    exit;
}



// Check login status
$loggedIn = isset($_SESSION['user_id']);
$user_id = $loggedIn ? $_SESSION['user_id'] : null;

// Handle Add to Cart
if (isset($_POST['add_to_cart'])) {
    if (!$loggedIn) {
        header("Location: register.php");
        exit;
    }

    $product_name = mysqli_real_escape_string($conn, $_POST['product_name']);
    $product_description = mysqli_real_escape_string($conn, $_POST['product_description']);
    $product_price = (float) $_POST['product_price'];
    $product_image = mysqli_real_escape_string($conn, $_POST['product_image']);
    $product_quantity = (int) $_POST['product_quantity'];

    // Check if already in cart
    $stmt = $conn->prepare("SELECT * FROM cart WHERE productname = ? AND user_id = ?");
    $stmt->bind_param("si", $product_name, $user_id);
    $stmt->execute();
    $result = $stmt->get_result();

    if ($result->num_rows > 0) {
        $_SESSION['message'] = 'Product already in cart!';
    } else {
        $stmt = $conn->prepare("INSERT INTO cart(user_id, productname,productdescription, productprice, image, quantity) VALUES(?, ?,?, ?, ?, ?)");
        $stmt->bind_param("issdsi", $user_id, $product_name, $product_description, $product_price, $product_image, $product_quantity);

        $stmt->execute();

        $_SESSION['message'] = 'Product added to cart!';
    }

    header("Location: shopcart.php");
    exit;
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>INSTYLR | Shop</title>
    <link rel="stylesheet" href="css/style.css">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    

    <?php include_once('includes/style.php'); ?>
</head>
<body>
<?php include_once('includes/header.php'); ?>

<?php
// Get catid and subcatid
$catid = isset($_GET['catid']) && is_numeric($_GET['catid']) ? (int) $_GET['catid'] : 0;
$subcatid = isset($_GET['subcatid']) && is_numeric($_GET['subcatid']) ? (int) $_GET['subcatid'] : 0;

// Get subcategory or category title
if ($subcatid > 0) {
    $stmt = $conn->prepare("SELECT * FROM subcategories WHERE id = ?");
    $stmt->bind_param("i", $subcatid);
    $stmt->execute();
    $subcat = $stmt->get_result()->fetch_assoc();

    $title = htmlspecialchars($subcat['subcatname']);
    $desc = htmlspecialchars($subcat['subcatdescription']);
} else {
    $stmt = $conn->prepare("SELECT * FROM categories WHERE id = ?");
    $stmt->bind_param("i", $catid);
    $stmt->execute();
    $cat = $stmt->get_result()->fetch_assoc();

    $title = htmlspecialchars($cat['catname']);
    $desc = "All products in this category";
}
?>

<!-- Category/Subcategory Header -->
<div class="categories-shop py-5">
    <div class="container">
        <div class="row">
            <div class="col-lg-9 intro-text">
                <h1><?= $title ?></h1>
                <h2><?= $desc ?></h2>
            </div>
        </div>
    </div>
</div>

<!-- Product Grid -->
<div class="products py-4">
    <div class="container">
        <!-- <h2 class="heading">Products</h2> -->
        <div class="row">

            <?php
            // Get products only in selected category/subcategory
            if ($subcatid > 0) {
                $stmt = $conn->prepare("SELECT * FROM products WHERE catid = ? AND subcatid = ? ORDER BY id DESC");
                $stmt->bind_param("ii", $catid, $subcatid);
            } else {
                $stmt = $conn->prepare("SELECT * FROM products WHERE catid = ? ORDER BY id DESC");
                $stmt->bind_param("i", $catid);
            }

            $stmt->execute();
            $products = $stmt->get_result();

            if ($products->num_rows > 0) {
                while ($product = $products->fetch_assoc()) {
            ?>
                <div class="col-md-3 mb-4">
                    <form method="post" action="">
                        <div class="card">
                            <img src="images/products/<?= htmlspecialchars($product['image']) ?>" class="card-img-top" alt="">
                            <div class="card-body">
                               <h5 class="card-title product-name"><?= htmlspecialchars($product['productname']) ?></h5>
                               <h5 class="card-title product-description"><?= htmlspecialchars($product['productdescription']) ?></h5>
                               <p class="card-text product-price">$<?= number_format($product['productprice'], 2) ?></p>

                                
                                <input type="number" name="product_quantity" value="1" min="1" class="form-control mb-2">
                                <input type="hidden" name="product_image" value="<?= htmlspecialchars($product['image']) ?>">
                                <input type="hidden" name="product_name" value="<?= htmlspecialchars($product['productname']) ?>">
                                <input type="hidden" name="product_description" value="<?= htmlspecialchars($product['productdescription']) ?>">
                                <input type="hidden" name="product_price" value="<?= $product['productprice'] ?>">
                                <a href="add_whishlist.php?product_id=<?= $product['id'] ?>"><i class="fa-solid fa-heart"></i></a>

                                <button type="submit" name="add_to_cart" class="btn btn-primary w-100">Add to Cart</button>
                            </div>
                        </div>
                    </form>
                </div>
            <?php
                }
            } else {
                echo "<p class='text-center'>No products found in this category.</p>";
            }
            ?>

        </div>
    </div>
</div>

<!-- Footer -->
<?php include_once('includes/footer.php'); ?>
<?php include_once('includes/script.php'); ?>
</body>
</html>
