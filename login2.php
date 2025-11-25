<?php
session_start();
include_once('includes/config.php');

if (!isset($_SESSION['user_id'])) {
    header('location:login1.php');
    exit;
}

$user_id = (int)$_SESSION['user_id'];

$user_query = mysqli_query($conn, "SELECT name, email FROM user_form WHERE id = '$user_id'") or die(mysqli_error($conn));
$user = mysqli_fetch_assoc($user_query);


$cart_total = 0;
$cart_query = mysqli_query($conn, "SELECT quantity, productprice FROM cart WHERE user_id = '$user_id'");
while ($row = mysqli_fetch_assoc($cart_query)) {
    $cart_total += $row['quantity'] * $row['productprice'];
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

<form method="post" action="checkout.php" class="checkout-form">
    <h2>Checkout</h2>

   <label for="username">Username</label>
<input type="text" id="username" name="username" value="<?php echo htmlspecialchars($user['name']); ?>" required>

<label for="email">Email</label>
<input type="email" id="email" name="email" value="<?php echo htmlspecialchars($user['email']); ?>" required>

    <label for="city">City <span class="required">*</span></label>
    <input type="text" id="city" name="city" placeholder="Enter your city" required>

    <!-- Hidden input for grand total -->
    <input type="hidden" name="grand_total" value="<?php echo number_format($cart_total, 2, '.', ''); ?>">

    <button type="submit" name="proceed_checkout">Place Order</button>
</form>

</body>
</html>
