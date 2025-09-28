<?php
session_start();

// Remove item from cart
if (isset($_GET['remove'])) {
    $id = $_GET['remove'];
    unset($_SESSION['cart'][$id]);
    header("Location: cart.php");
    exit();
}

$total = 0;
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Shopping Cart</title>
  <style>
    body {
      font-family: Arial, sans-serif;
      background: #f5f5f5;
      margin: 0;
      padding: 0;
    }
    .container {
      display: flex;
      justify-content: space-between;
      width: 90%;
      margin: 30px auto;
    }
    .cart {
      width: 65%;
      background: #fff;
      padding: 20px;
      border-radius: 10px;
    }
    .summary {
      width: 30%;
      background: #eee;
      padding: 20px;
      border-radius: 10px;
      height: fit-content;
    }
    .cart h2, .summary h2 {
      margin-top: 0;
    }
    .cart-item {
      display: flex;
      justify-content: space-between;
      align-items: center;
      border-bottom: 1px solid #ddd;
      padding: 10px 0;
    }
    .cart-item:last-child {
      border-bottom: none;
    }
    .cart-item div {
      flex: 1;
    }
    .cart-item strong {
      font-size: 16px;
    }
    .cart-item a {
      color: red;
      text-decoration: none;
      font-size: 18px;
    }
    .summary p {
      font-size: 16px;
      margin: 10px 0;
    }
    .summary hr {
      margin: 15px 0;
    }
    .checkout {
      display: block;
      width: 100%;
      padding: 10px;
      background: black;
      color: white;
      border: none;
      border-radius: 5px;
      font-size: 16px;
      cursor: pointer;
    }
    .checkout:hover {
      background: #333;
    }
    .back-shop {
      display: inline-block;
      margin-top: 15px;
      text-decoration: none;
      color: #333;
      font-size: 14px;
    }
  </style>
</head>
<body>

<div class="container">
  <div class="cart">
    <h2>Shopping Cart</h2>
    <?php if (!empty($_SESSION['cart'])): ?>
        <?php foreach ($_SESSION['cart'] as $id => $item): 
            $itemTotal = $item['price'] * $item['qty'];
            $total += $itemTotal;
        ?>
            <div class="cart-item">
                <div>
                    <strong><?php echo htmlspecialchars($item['product']); ?></strong><br>
                    Quantity: <?php echo $item['qty']; ?>
                </div>
                <div>
                    ₱<?php echo number_format($itemTotal, 2); ?> 
                    <a href="cart.php?remove=<?php echo $id; ?>">✖</a>
                </div>
            </div>
        <?php endforeach; ?>
        <a class="back-shop" href="SHOP.php">← Continue Shopping</a>
    <?php else: ?>
        <p>Your cart is empty.</p>
        <a class="back-shop" href="SHOP.php">← Back to Shop</a>
    <?php endif; ?>
  </div>

  <div class="summary">
    <h2>Summary</h2>
    <p><strong>Items:</strong> ₱<?php echo number_format($total, 2); ?></p>
    <p><strong>Shipping:</strong> ₱10.00</p>
    <hr>
    <p><strong>Total Price:</strong> ₱<?php echo number_format($total + 10, 2); ?></p>
    <button class="checkout" onclick="checkoutOrder()">Checkout</button>
  </div>
</div>

<script>
function checkoutOrder() {
  alert("✅ Your order has been placed successfully!");
}
</script>

</body>
</html>
