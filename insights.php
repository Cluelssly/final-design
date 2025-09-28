<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8" />
  <title>Fruitzy Products</title>
  <style>
    body {
      font-family: Arial, sans-serif;
      margin: 0;
      background: #f9f9f9;
    }

    /* Navbar */
    .navbar {
      background-color: #e8f46dff;
      padding: 15px 30px;
      display: flex;
      justify-content: space-between;
      align-items: center;
      box-shadow: 0 2px 5px rgba(0,0,0,0.1);
    }

    .navbar h2 {
      margin: 0;
      font-size: 1.5rem;
      color: #333;
    }

    .navbar a {
      text-decoration: none;
      color: #000000ff;
      font-weight: bold;
      margin-left: 20px;
    }

    h1 {
      text-align: center;
      margin: 30px 0 10px;
    }

    .container {
      display: flex;
      gap: 30px;
      flex-wrap: wrap;
      justify-content: center;
      padding: 0 30px 40px;
    }

    .section {
      flex: 1;
      min-width: 300px;
    }

    .controls {
      display: flex;
      justify-content: space-between;
      gap: 10px;
      margin-bottom: 20px;
      flex-wrap: wrap;
    }

    select {
      padding: 8px 12px;
      font-size: 16px;
      width: 100%;
    }

    label {
      display: block;
      margin-bottom: 5px;
      font-weight: bold;
    }

    .control-group {
      flex: 1;
      min-width: 140px;
    }

    .product-list {
      display: flex;
      flex-wrap: wrap;
      gap: 15px;
      justify-content: center;
    }

    .product {
      background: #fff;
      padding: 15px;
      border: 1px solid #ddd;
      border-radius: 10px;
      width: 160px;
      text-align: center;
      box-shadow: 0 2px 8px rgba(0,0,0,0.05);
    }

    .product img {
      max-width: 100%;
      height: 90px;
      object-fit: contain;
    }

    .price {
      font-weight: bold;
      color: green;
      margin: 5px 0;
    }

    .release-date {
      font-size: 0.75rem;
      color: #888;
    }

    h2 {
      text-align: center;
      margin-bottom: 15px;
    }
  </style>
</head>
<body>

  <!-- NAVBAR -->
  <div class="navbar">
    <div>
  <h2 style="margin: 0;">FRUITZY</h2>
  <p style="margin: 0; font-size: 0.8rem; color: #555;">DRINKSLECIOUS</p>
</div>

    <div>
      <a href="FRUITZYDRINK.php">Home</a>
      <a href="about.php">About Us</a>
      <a href="contacts.php">Contact </a>
    </div>
  </div>

  <h1>Fruitzy Products</h1>

  <div class="container">

    <!-- LEFT: Filtered Products -->
    <div class="section">
      <h2>Browse Products</h2>
      <div class="controls">
        <div class="control-group">
          <label for="category">Category:</label>
          <select id="category" onchange="updateProducts()">
            <option value="all">All</option>
            <option value="fruit">Fruits</option>
            <option value="vegetable">Vegetables</option>
          </select>
        </div>

        <div class="control-group">
          <label for="sort">Sort by:</label>
          <select id="sort" onchange="updateProducts()">
            <option value="low">Price: Low to High</option>
            <option value="high">Price: High to Low</option>
          </select>
        </div>
      </div>
      <div id="product-list" class="product-list"></div>
    </div>

    <!-- RIGHT: New Arrivals -->
    <div class="section">
      <h2>New Arrivals</h2>
      <div id="new-arrivals" class="product-list"></div>
    </div>

  </div>

  <script>
    const products = [
      { name: "Mango Blast", price: 59, image: "mango.png", category: "fruit", releaseDate: "2024-07-10" },
      { name: "Strawberry Pop", price: 79, image: "strawberry.png", category: "fruit", releaseDate: "2024-07-05" },
      { name: "Lemon Fresh", price: 49, image: "lemon.png", category: "fruit", releaseDate: "2024-06-25" },
      { name: "Cucumber Cool", price: 69, image: "cocumber.png", category: "vegetable", releaseDate: "2024-07-01" },
      { name: "Lettuce Fresh", price: 65, image: "lettuce.webp", category: "vegetable", releaseDate: "2024-07-12" },
      { name: "Carrot Juice", price: 75, image: "carrots.png", category: "vegetable", releaseDate: "2024-07-07" },
      { name: "Watermelon Splash", price: 55, image: "watermelon.png", category: "fruit", releaseDate: "2024-06-20" },
      { name: "Kiwi Kick", price: 60, image: "kiwi.png", category: "fruit", releaseDate: "2024-07-13" },
      { name: "Green Apple Zing", price: 70, image: "green apple.png", category: "fruit", releaseDate: "2024-07-04" },
      { name: "Tomato Twist", price: 45, image: "tomato.png", category: "vegetable", releaseDate: "2024-07-11" },
      { name: "Dragon Delight", price: 90, image: "dragon.png", category: "fruit", releaseDate: "2024-07-02" },
    ];

    function formatDate(dateStr) {
      const options = { year: "numeric", month: "short", day: "numeric" };
      return new Date(dateStr).toLocaleDateString("en-US", options);
    }

    function renderProducts(list, containerId, showDate = false) {
      const container = document.getElementById(containerId);
      container.innerHTML = "";

      if (list.length === 0) {
        container.innerHTML = "<p>No products found.</p>";
        return;
      }

      list.forEach(product => {
        const item = document.createElement("div");
        item.className = "product";
        item.innerHTML = `
          <img src="${product.image}" alt="${product.name}" />
          <h3>${product.name}</h3>
          <p class="price">₱${product.price}</p>
          ${showDate ? `<p class="release-date">Released: ${formatDate(product.releaseDate)}</p>` : ""}
        `;
        container.appendChild(item);
      });
    }

    function updateProducts() {
      const sort = document.getElementById("sort").value;
      const category = document.getElementById("category").value;

      let filtered = [...products];

      if (category !== "all") {
        filtered = filtered.filter(p => p.category === category);
      }

      filtered.sort((a, b) =>
        sort === "low" ? a.price - b.price : b.price - a.price
      );

      renderProducts(filtered, "product-list");
    }

    function renderNewArrivals() {
      const newArrivals = [...products];

      // Bubble sort by releaseDate (newest first)
      for (let i = 0; i < newArrivals.length - 1; i++) {
        for (let j = 0; j < newArrivals.length - i - 1; j++) {
          if (new Date(newArrivals[j].releaseDate) < new Date(newArrivals[j + 1].releaseDate)) {
            const temp = newArrivals[j];
            newArrivals[j] = newArrivals[j + 1];
            newArrivals[j + 1] = temp;
          }
        }
      }

      renderProducts(newArrivals.slice(0, 5), "new-arrivals", true);
    }

    // Initial render
    updateProducts();
    renderNewArrivals();
  </script>

</body>
</html>
