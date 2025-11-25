<?php
include_once('includes/config.php');
session_start();

if (!isset($_SESSION['user_id'])) {
    header('location:login1.php');
    exit;
}

$user_id = (int)$_SESSION['user_id'];

// User info fetch karo
$user_query = mysqli_query($conn, "SELECT name, email FROM user_form WHERE id = '$user_id'") or die(mysqli_error($conn));
$user = mysqli_fetch_assoc($user_query);

$order_placed = false;
$order_message = '';
$order_html = '';

if (isset($_POST['proceed_checkout'])) {
    $grand_total = (float)$_POST['grand_total'];
    $place = isset($_POST['city']) ? mysqli_real_escape_string($conn, $_POST['city']) : 'Not specified';

    $query = "SELECT quantity, productname, image, productprice FROM cart WHERE user_id = '$user_id'";
    $result = mysqli_query($conn, $query) or die('Query failed: ' . mysqli_error($conn));

    if (mysqli_num_rows($result) == 0) {
        $order_message = "<p>Your cart is empty!</p>";
    } else {
        $order_items = [];

        // Prepare order summary HTML
        $order_html .= "<h2>Thank you, " . htmlspecialchars($user['name']) . "! Your order has been placed.</h2>";
        $order_html .= "<p><strong>Email:</strong> " . htmlspecialchars($user['email']) . "</p>";
        $order_html .= "<p><strong>Delivery Place:</strong> " . htmlspecialchars($place) . "</p>";
        $order_html .= "<h3>Order Summary:</h3>";
        $order_html .= "<div class='order-summary'>";

        while ($item = mysqli_fetch_assoc($result)) {
            $name = htmlspecialchars($item['productname']);
            $qty = (int)$item['quantity'];
            $image = htmlspecialchars($item['image']);
            $price = number_format($item['productprice'], 2);
            $image_path = "images/products/" . $image;

            $order_items[] = "$name (x$qty)";

            $order_html .= "<div class='product-item' style='display:flex; align-items:center; margin-bottom:15px;'>
                                <img src='{$image_path}' alt='{$name}' style='height:80px; margin-right:15px; border-radius:8px;'>
                                <div class='product-details'>
                                    <strong>{$name}</strong><br>
                                    Quantity: {$qty}<br>
                                    Price: \${$price}
                                </div>
                            </div>";
        }

        $order_html .= "<div class='total-amount' style='font-weight:bold; margin-top:20px;'>Total Amount: $" . number_format($grand_total, 2) . "</div>";
        $order_html .= "<a href='index.php' style='display:inline-block; margin-top:20px; text-decoration:none; color:#007bff;'>Go back to home</a>";
        $order_html .= "</div>";

        $items_text = mysqli_real_escape_string($conn, implode(', ', $order_items));
        $order_date = date('Y-m-d H:i:s');
        $user_name = mysqli_real_escape_string($conn, $user['name']);
        $user_email = mysqli_real_escape_string($conn, $user['email']);

        // Insert order with user_name and user_email added
        $insert_order_query = "
            INSERT INTO orders(user_id, user_name, user_email, items, total_amount, order_date, delivery_place)
            VALUES('$user_id', '$user_name', '$user_email', '$items_text', '$grand_total', '$order_date', '$place')
        ";

        if (mysqli_query($conn, $insert_order_query)) {
            // Clear cart
            mysqli_query($conn, "DELETE FROM cart WHERE user_id = '$user_id'") or die('Failed to clear cart');
            $order_placed = true;
        } else {
            $order_message = 'Order insert failed: ' . mysqli_error($conn);
        }
    }
} else {
    $order_message = "<p>No checkout request detected.</p>";
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8" />
    <title>Checkout</title>
    <link rel="stylesheet" href="css/style.css" />
</head>
<body>

<?php
if ($order_placed) {
    echo $order_html;
} else {
    echo $order_message;
}
?>

</body>
</html>
