<?php
session_start();
include 'db_connect.php';

// make sure session cart exists
if (!isset($_SESSION['cart']) || !is_array($_SESSION['cart'])) {
    $_SESSION['cart'] = [];
}

// Handle order submission
if ($_SERVER['REQUEST_METHOD'] == 'POST' && isset($_POST['order'])) {
    $customer = $_POST['customer_name'];  // later replace with logged-in session
    $product  = $_POST['product_name'];
    $quantity = (int)$_POST['quantity'];

    $prices = [
        "Orange" => 131,
        "Strawberry" => 150,
        "Mango" => 140,
        "Carrots" => 150,
        "Lettuce" => 145,
        "Cucumber" => 145,
    ];
    $price = isset($prices[$product]) ? $prices[$product] : 0;
    $total = $price * $quantity;

    $sql = "INSERT INTO orders (customer_name, product_name, quantity) 
            VALUES ('$customer', '$product', '$quantity')";

    if (mysqli_query($conn, $sql)) {
        // add to session cart (this is what cart.php will read)
        $_SESSION['cart'][] = [
            'product' => $product,
            'qty' => $quantity,
            'price' => $price,
            'total' => $total
        ];
        $_SESSION['success'] = "Added to cart: {$product} (x{$quantity})";
        // NOTE: NO redirect to cart.php — user stays on the shop page
    } else {
        $_SESSION['error'] = "Error: " . mysqli_error($conn);
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0"/>
  <title>Fruitzy - Shop</title>
  <link rel="stylesheet" href="product.css" />
  <style>
    /* ================== GLOBAL ================== */
:root {
  --bg:#e6e6e6;
  --card:#ffffff;
  --muted:#777;
  --accent:#f5f5f5;
  --shadow:0 8px 18px rgba(0,0,0,0.12);
  --radius:12px;
  --border:#e8e8e8;
}

* {margin:0;padding:0;box-sizing:border-box;}
body,html {
  min-height:100%;
  font-family:'Helvetica Neue',Arial,sans-serif;
  background:var(--bg);
  color:#222;
  display:flex;
  flex-direction:column;
}
main {flex:1;}

/* ================== NAVBAR ================== */
.navbar {
  display:flex;
  justify-content:space-between;
  align-items:center;
  padding:18px 36px;
  background:var(--card);
  border-radius:var(--radius);
  box-shadow:var(--shadow);
  margin:20px auto;
  width:90%;
  max-width:1100px;
}
.logo {font-size:1.6rem;font-weight:bold;}
.logo span {
  display:block;
  font-size:0.8rem;
  color:var(--muted);
}
.navbar nav a {
  margin:0 15px;
  text-decoration:none;
  color:#333;
  font-size:1.1rem;
  font-weight:500;
}
.navbar nav a:hover {color:#000;}

/* ================== SEARCH ================== */
.search-container {position:relative;display:inline-block;}
.search-icon {font-size:1.3rem;cursor:pointer;}
.search-box {
  display:none;
  position:absolute;
  top:30px;
  right:0;
  background:var(--card);
  padding:10px;
  border-radius:var(--radius);
  box-shadow:var(--shadow);
}
.search-box input {
  padding:6px;
  width:200px;
  font-size:0.95rem;
  border:1px solid var(--border);
  border-radius:6px;
}
.search-container:hover .search-box {display:block;}

/* ================== CART ================== */
.cart-container {position:relative;display:inline-block;margin-left:20px;}
.cart-icon {font-size:1.4rem;cursor:pointer;}
.cart-dropdown {
  display:none;
  position:absolute;
  top:30px;
  right:0;
  background:var(--card);
  color:#333;
  padding:14px;
  width:280px;
  border-radius:var(--radius);
  box-shadow:var(--shadow);
}
.cart-container:hover .cart-dropdown {display:block;}
.cart-item {
  display:flex;
  justify-content:space-between;
  margin-bottom:8px;
  font-size:0.9rem;
}
.total {
  font-weight:bold;
  margin-top:10px;
  text-align:right;
}

/* ================== PRODUCT PAGE ================== */
.product-page {
  display:flex;
  align-items:center;
  justify-content:space-between;
  padding:40px 50px;
  background:var(--card);
  border-radius:var(--radius);
  box-shadow:var(--shadow);
  margin:20px auto;
  width:90%;
  max-width:1100px;
}
.arrow {
  background:none;
  border:none;
  font-size:2rem;
  cursor:pointer;
  color:#333;
}
.arrow:hover {color:#000;}
.info {max-width:40%;}
.juice-name {font-size:2rem;font-weight:700;margin-bottom:18px;}
.juice-desc {font-size:1rem;line-height:1.5;color:var(--muted);margin-bottom:24px;}
.controls {display:flex;align-items:center;gap:18px;margin-bottom:20px;}
.price {font-size:1.2rem;font-weight:600;}

/* ================== QUANTITY ================== */
.quantity {
  display:flex;
  align-items:center;
  border:1px solid var(--border);
  border-radius:6px;
  overflow:hidden;
}
.quantity button {
  padding:6px 12px;
  border:none;
  background:var(--accent);
  font-size:1.1rem;
  cursor:pointer;
}
.quantity input {
  width:40px;
  text-align:center;
  font-size:1rem;
  border:none;
  background:#fff;
}

/* ================== BUTTONS ================== */
.buy-btn {
  background:#111;
  color:#fff;
  border:none;
  padding:12px 24px;
  font-weight:600;
  font-size:1rem;
  border-radius:6px;
  cursor:pointer;
  transition:background 0.3s;
}
.buy-btn:hover {background:#333;}

/* ================== SIGN OUT ================== */
.signout-wrapper {
  position:fixed;
  bottom:30px;
  right:30px;
  z-index:1000;
}
.signout-btn {
  display:inline-block;
  background:#fff;
  border:1px solid var(--border);
  padding:10px 22px;
  border-radius:6px;
  font-size:0.95rem;
  font-weight:600;
  cursor:pointer;
  box-shadow:var(--shadow);
  text-decoration:none; /* remove underline */
  color:#000;
  transition:background 0.3s;
}
.signout-btn:hover {
  background:var(--accent);
}

/* ================== IMAGE ================== */
.juice-image img {max-width:340px;border-radius:var(--radius);}

/* ================== FOOTER ================== */
footer {
  background:var(--card);
  color:#333;
  text-align:center;
  padding:18px;
  font-size:0.9rem;
  border-top:1px solid var(--border);
  margin-top:20px;
}
footer a {color:#000;text-decoration:none;}
footer a:hover {text-decoration:underline;}
  </style>
</head>
<body>
  <header class="navbar">
    <div class="logo">FRUITZY <span>DRINKSLECIOUS</span></div>
    <nav>
      <a href="SHOP.php">Shop All</a>   
      <a href="FRUITS.php">Fruits</a>
      <a href="vege.php">Vegetables</a>
    </nav>

    <!-- search + cart -->
    <div style="display:flex;align-items:center;">
      <div class="search-container">
        <span class="search-icon">🔍</span>
        <div class="search-box">
          <input type="text" placeholder="Search product..." onkeyup="searchProduct(this.value)">
        </div>
      </div>
      <div class="cart-container">
        <!-- simple link to cart.php (no dropdown) -->
        <a href="cart.php" class="cart-icon" aria-label="Go to cart">🛒</a>
      </div>
    </div>
  </header>

  <!-- Minimal inline success/error notice (shows after add to cart) -->
  <?php if (!empty($_SESSION['success'])): ?>
    <div class="notice"><?= htmlspecialchars($_SESSION['success']); unset($_SESSION['success']); ?></div>
  <?php endif; ?>
  <?php if (!empty($_SESSION['error'])): ?>
    <div class="notice error"><?= htmlspecialchars($_SESSION['error']); unset($_SESSION['error']); ?></div>
  <?php endif; ?>

  <main class="product-page fade show" id="productContainer">
    <button class="arrow left" onclick="prevProduct()">&#8592;</button>
    <section class="info">
      <h1 class="juice-name" id="juiceName"></h1>
      <p class="juice-desc" id="juiceDesc"></p>
      <div class="controls">
        <span class="price" id="juicePrice"></span>
        <div class="quantity">
          <button class="minus" onclick="changeQty(-1)">-</button>
          <input type="text" id="qty" value="1" readonly />
          <button class="plus" onclick="changeQty(1)">+</button>
        </div>
      </div>

      <!-- order form -->
      <form id="orderForm" method="POST">
        <input type="hidden" name="order" value="1">
        <input type="hidden" name="customer_name" value="Guest">
        <input type="hidden" id="productName" name="product_name">
        <input type="hidden" id="productQty" name="quantity">
        <button type="button" class="buy-btn" onclick="submitOrder()">Buy</button>
      </form>
    </section>
    <section class="juice-image">
      <img id="juiceImage" alt="Juice Image" />
    </section>
    <button class="arrow right" onclick="nextProduct()">&#8594;</button>
  </main>

  <div class="signout-wrapper">
    <a href="FRUITZYDRINK.php" class="signout-btn">Sign Out</a>
  </div>

  <footer>
    <p><strong>Fruitzy Drinkslecious</strong> &copy; 2025. All rights reserved.</p>
    <p>Freshly blended | Naturally sweet | <a href="contactus.html">Contact Us</a> | <a href="aboutus.html">About Us</a></p>
  </footer>

  <script>
    const products = [
      {name:"Orange",desc:"Carrot juice is loaded...",price:131,image:"orange.png"},
      {name:"Strawberry",desc:"Strawberry juice is rich...",price:150,image:"strawberry.png"},
      {name:"Mango",desc:"Mango juice is delicious...",price:140,image:"mango.png"},
      {name:"Carrots",desc:"Carrot juice is loaded...",price:150,image:"carrots.png"},
      {name:"Lettuce",desc:"Lettuce health benefits...",price:145,image:"lettuce.webp"},
      {name:"Cucumber",desc:"Cucumber juice is a fantastic...",price:145,image:"cocumber.png"},
    ];
    let current=0;

    function updateProduct() {
      const p=products[current];
      document.getElementById('juiceName').textContent=p.name;
      document.getElementById('juiceDesc').textContent=p.desc;
      document.getElementById('juicePrice').textContent="₱"+p.price;
      document.getElementById('juiceImage').src=p.image;
      document.getElementById('juiceImage').alt=p.name;
    }
    function nextProduct(){current=(current+1)%products.length;updateProduct();}
    function prevProduct(){current=(current-1+products.length)%products.length;updateProduct();}
    function changeQty(val){const input=document.getElementById('qty');let v=parseInt(input.value);v+=val;if(v<1)v=1;input.value=v;}
    function submitOrder(){const qty=document.getElementById('qty').value;const product=products[current];document.getElementById('productName').value=product.name;document.getElementById('productQty').value=qty;document.getElementById('orderForm').submit();}
    function searchProduct(query){
      query=query.toLowerCase();
      let idx=products.findIndex(p=>p.name.toLowerCase().includes(query));
      if(idx!==-1){current=idx;updateProduct();}
    }
    updateProduct();
  </script>
</body>
</html>
