<?php
session_start();
include('includes/config.php');

$user_id = $_SESSION['user_id'] ?? null;
if (!$user_id) {
    header('location:login1.php');
    exit;
}

// Add to cart
if (isset($_POST['add_to_cart'])) {
    $n = mysqli_real_escape_string($conn, $_POST['product_name']);
    $p = floatval($_POST['product_price']);
    $i = mysqli_real_escape_string($conn, $_POST['product_image']);
    $q = max(1, intval($_POST['product_quantity']));

    $res = mysqli_query($conn, "SELECT * FROM cart WHERE name='$n' AND user_id=$user_id");
    if (mysqli_num_rows($res) > 0) {
        $r = mysqli_fetch_assoc($res);
        mysqli_query($conn, "UPDATE cart SET quantity = quantity + $q WHERE id=" . $r['id']);
    } else {
        mysqli_query($conn, "INSERT INTO cart (user_id, name, price, image, quantity) VALUES ($user_id, '$n', $p, '$i', $q)");
    }
    header("Location: shopcart.php");
    exit;
}

// Update quantity
if (isset($_POST['update_cart'])) {
    $id = intval($_POST['cart_id']);
    $q = max(1, intval($_POST['cart_quantity']));
    mysqli_query($conn, "UPDATE cart SET quantity=$q WHERE id=$id AND user_id=$user_id");
    header("Location: shopcart.php");
    exit;
}

// Remove single item
if (isset($_GET['remove'])) {
    $id = intval($_GET['remove']);
    mysqli_query($conn, "DELETE FROM cart WHERE id=$id AND user_id=$user_id");
    header("Location: shopcart.php");
    exit;
}

// Delete all items
if (isset($_GET['delete_all'])) {
    mysqli_query($conn, "DELETE FROM cart WHERE user_id=$user_id");
    header("Location: shopcart.php");
    exit;
}

// Fetch cart items
$cart = mysqli_query($conn, "SELECT * FROM cart WHERE user_id=$user_id");
?>
<!DOCTYPE html>
<html lang="en"><head>
  <meta charset="UTF-8"><title>Your Cart</title>
  <link href="css/style.css" rel="stylesheet">
</head><body>

<h1>Your Shopping Cart</h1>

<?php if (mysqli_num_rows($cart) > 0): ?>
  <table border="1" cellpadding="10">
    <tr>
      <th>Image</th><th>Name</th><th>Price</th><th>Qty</th><th>Total</th><th>Action</th>
    </tr>
    <?php $grand = 0; ?>
    <?php while ($r = mysqli_fetch_assoc($cart)): ?>
      <?php $st = $r['price'] * $r['quantity']; $grand += $st; ?>
      <tr>
        <td><img src="images/products/<?=htmlspecialchars($r['image'])?>" height="80"></td>
        <td><?=htmlspecialchars($r['name'])?></td>
        <td>₹<?=number_format($r['price'], 2)?></td>
        <td>
          <form method="post">
            <input type="hidden" name="update_cart" value="1">
            <input type="hidden" name="cart_id" value="<?=$r['id']?>">
            <input type="number" name="cart_quantity" value="<?=$r['quantity']?>" min="1" style="width:50px">
            <button type="submit">Update</button>
          </form>
        </td>
        <td>₹<?=number_format($st, 2)?></td>
        <td><a href="?remove=<?=$r['id']?>" onclick="return confirm('Remove this item?')">Remove</a></td>
      </tr>
    <?php endwhile; ?>
    <tr>
      <td colspan="4" style="text-align:right">Grand Total:</td>
      <td colspan="2">₹<?=number_format($grand, 2)?></td>
    </tr>
  </table>
  <p><a href="?delete_all" onclick="return confirm('Clear all items?')">Delete All Items</a></p>
  <p><a href="checkout.php" class="<?= $grand ? '' : 'disabled' ?>">Proceed to Checkout</a></p>
<?php else: ?>
  <p>Your cart is empty.</p>
<?php endif; ?>

<p><a href="category.php?catid=1">Continue Shopping</a></p>
</body></html>
