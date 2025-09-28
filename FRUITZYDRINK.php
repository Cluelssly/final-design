<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0"/>
  <title>FRUITZY - Drinkslecious</title>
  <link href="https://fonts.googleapis.com/css2?family=Playfair+Display:wght@700&family=Poppins:wght@400;600;700&display=swap" rel="stylesheet">
  <style>
    * {
      margin: 0;
      padding: 0;
      box-sizing: border-box;
    }
    body {
      font-family: 'Poppins', sans-serif;
      color: #333;
      overflow-x: hidden;
    }

    /* Navbar */
    .navbar {
      display: flex;
      justify-content: center;
      align-items: center;
      gap: 100px;
      font-size: 1.2rem;
      font-weight: 500;
      color: black;
      padding: 25px 0;
      background: #ffffff;
      position: relative;
      z-index: 10;
      border-bottom: 2px solid #000000ff;
    }
    .nav-item {
      cursor: pointer;
      padding: 6px 12px;
      text-decoration: none;
      color: #000000ff;
      font-weight: 600;
    }
    .nav-item:hover {
      color: #1b5e20;
    }

    /* Dropdown Base */
    .dropdown {
      position: relative;
    }
    .dropdown-content {
      opacity: 0;
      visibility: hidden;
      position: absolute;
      top: 40px;
      left: 50%;
      transform: translateX(-50%) translateY(-10px);
      background-color: #ffffff;
      min-width: 160px;
      box-shadow: 0px 8px 16px rgba(0,0,0,0.2);
      padding: 10px 0;
      border-radius: 10px;
      z-index: 99;
      transition: all 0.3s ease;
    }
    .dropdown-content a {
      display: block;
      padding: 8px 16px;
      color: #000000ff;
      text-decoration: none;
      font-weight: 500;
    }
    .dropdown-content a:hover {
      background-color: #e8f5e9;
    }
    .dropdown:hover .dropdown-content {
      opacity: 1;
      visibility: visible;
      transform: translateX(-50%) translateY(0);
    }

    /* Dropdown Products */
    .dropdown-products {
      opacity: 0;
      visibility: hidden;
      position: absolute;
      top: 45px;
      left: 50%;
      transform: translateX(-50%) translateY(-10px);
      background-color: #ffffff;
      padding: 25px;
      width: 600px;
      box-shadow: 0 10px 25px rgba(0, 0, 0, 0.2);
      border-radius: 16px;
      display: grid;
      grid-template-columns: repeat(3, 1fr);
      gap: 20px;
      z-index: 99;
      transition: all 0.3s ease;
    }
    .dropdown:hover .dropdown-products {
      opacity: 1;
      visibility: visible;
      transform: translateX(-50%) translateY(0);
    }
    .product {
      text-align: center;
      font-size: 0.9rem;
      color: #333;
    }
    .product img {
      width: 80px;
      height: 80px;
      object-fit: cover;
      border-radius: 10px;
      margin-bottom: 8px;
    }
    .product p {
      margin: 0;
      font-weight: 500;
      font-size: 0.85rem;
      line-height: 1.2;
    }

    /* Hero Section */
    .hero {
      width: 100%;
      min-height: 90vh;
      background: linear-gradient(to bottom right, #e8f46dff 70%, #6cf475ff 30%);
      display: flex;
      align-items: center;
      justify-content: space-between;
      padding: 60px;
      color: white;
      position: relative;
      overflow: hidden;
    }
    .hero-text {
      max-width: 50%;
      z-index: 2;
      opacity: 0;
      transform: translateX(-50px);
      animation: slideInLeft 1.2s ease forwards;
    }
    .hero-text h1 {
      font-size: 3.8rem;
      line-height: 1.2;
      font-weight: 700;
      color: #1b5e20;
    }
    .hero-text h1 span {
      color: white;
    }
    .hero-text p {
      margin: 20px 0;
      font-size: 1.2rem;
      color: #000000ff;
    }
    .cta {
      padding: 14px 32px;
      font-size: 1.1rem;
      font-weight: 600;
      background: #ffffffff;
      border: none;
      color: #000000ff;
      border-radius: 6px;
      cursor: pointer;
      transition: 0.3s;
    }
    .cta:hover {
      background: #9aff03ff;
    }

    .hero-img {
      width: 50%;
      text-align: right;
      z-index: 3;
      opacity: 0;
      transform: translateX(50px);
      animation: slideInRight 1.2s ease forwards 0.4s, floatUpDown 4s ease-in-out infinite 2s;
    }
    .hero-img img {
      width: 110%; /* Bigger image */
      max-width: 600px;
      border-radius: 16px;
    }

    /* Wave Effect */
    .wave {
      position: absolute;
      bottom: 0;
      left: 0;
      width: 100%;
      z-index: 1;
    }
    .wave svg {
      width: 100%;
      height: auto;
      display: block;
    }

    /* Animations */
    @keyframes slideInLeft {
      from {opacity: 0; transform: translateX(-50px);}
      to {opacity: 1; transform: translateX(0);}
    }
    @keyframes slideInRight {
      from {opacity: 0; transform: translateX(50px);}
      to {opacity: 1; transform: translateX(0);}
    }
    @keyframes floatUpDown {
      0%, 100% { transform: translateY(0); }
      50% { transform: translateY(-20px); }
    }
  </style>
</head>
<body>
  <!-- Navbar -->
  <div class="navbar">
    <div class="dropdown">
      <span class="nav-item">EXPLORE</span>
      <div class="dropdown-content">
        <a href="about.php">About Us</a>
        <a href="contacts.php">Contact Us</a>
      </div>
    </div>
    <a class="nav-item" href="insights.php">INSIGHTS</a>
    <div class="dropdown">
      <span class="nav-item">SHOP NOW</span>
      <div class="dropdown-products">
        <div class="product"><img src="orange.png" alt="Orange Juice"><p>Orange Juice</p></div>
        <div class="product"><img src="watermelon.png" alt="Watermelon Juice"><p>Watermelon Juice</p></div>
        <div class="product"><img src="carrots.png" alt="Carrot Juice"><p>Carrot Juice</p></div>
        <div class="product"><img src="lemon.png" alt="Lemon Juice"><p>Lemon Juice</p></div>
        <div class="product"><img src="mango.png" alt="Mango Juice"><p>Mango Juice</p></div>
        <div class="product"><img src="kiwi.png" alt="Kiwi Juice"><p>Kiwi Juice</p></div>
      </div>
    </div>
  </div>

  <!-- Hero Section -->
  <section class="hero">
    <div class="hero-text">
      <h1>Welcome to <br><span>FRUITZYDRINK</span></h1>
      <p>Fresh, delicious, and healthy juices made just for you. Quench your thirst with Fruitzy’s natural goodness.</p>
      <a href="user.php"><button class="cta">ORDER NOW</button></a>
    </div>
    <div class="hero-img">
      <img src="fruitzy.png" alt="Fruitzy Juice">
    </div>

    <!-- Wave -->
    <div class="wave">
      <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 1440 320">
        <path fill="#19c525ff" fill-opacity="1" d="M0,192L40,170.7C80,149,160,107,240,117.3C320,128,400,192,480,213.3C560,235,640,213,720,202.7C800,192,880,192,960,176C1040,160,1120,128,1200,138.7C1280,149,1360,203,1400,229.3L1440,256L1440,320L0,320Z"></path>
      </svg>
    </div>
  </section>
</body>
</html>
