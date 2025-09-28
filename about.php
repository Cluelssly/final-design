<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0"/>
  <title>About Us - Our Values</title>
  <style>
    body {
      margin: 0;
      font-family: 'Segoe UI', sans-serif;
      background-color: #ffffff;
      color: #333;
    }

    .section {
      display: flex;
      min-height: 100vh;
    }

    .left-panel {
      background-color: #fff3cd;
      flex: 0.35;
      clip-path: polygon(0 0, 80% 0, 100% 100%, 0% 100%);
    }

    .right-panel {
      flex: 0.65;
      padding: 60px 40px;
    }

    .tag {
      font-size: 0.9rem;
      text-transform: uppercase;
      color: #555;
      margin-bottom: 10px;
      display: flex;
      align-items: center;
      gap: 10px;
    }

    .tag::before {
      content: '';
      width: 8px;
      height: 8px;
      background: #2e51ff;
      border-radius: 50%;
    }

    h1 {
      font-size: 2.2rem;
      margin: 0 0 10px;
    }

    p.description {
      font-size: 1rem;
      line-height: 1.6;
      max-width: 500px;
      margin-bottom: 40px;
    }

    .values {
      display: flex;
      gap: 30px;
      flex-wrap: wrap;
    }

    .value-box {
      text-align: center;
      flex: 1;
      min-width: 150px;
    }

    .value-icon {
      background: #2e51ff;
      width: 80px;
      height: 80px;
      margin: 0 auto 15px;
      border-radius: 50%;
      display: flex;
      align-items: center;
      justify-content: center;
      color: #fff;
      font-size: 2.4rem;
    }

    .value-title {
      font-weight: bold;
      margin-bottom: 8px;
    }

    .value-text {
      font-size: 0.9rem;
      color: #555;
    }

    @media (max-width: 768px) {
      .section {
        flex-direction: column;
      }
      .left-panel {
        clip-path: none;
        height: 200px;
      }
      .right-panel {
        padding: 30px 20px;
      }
      .values {
        flex-direction: column;
        align-items: center;
      }

      .navbar {
        position: static;
        justify-content: center;
        margin-bottom: 30px;
      }
    }

    .navbar {
      position: absolute;
      top: 20px;
      right: 40px;
      display: flex;
      align-items: center;
      gap: 30px;
      font-size: 1.1rem;
      font-weight: 500;
      z-index: 1000;
    }

    .dropdown {
      position: relative;
    }

    .dropdown .nav-item {
      cursor: pointer;
      padding: 5px 10px;
    }

    .dropdown-content {
      opacity: 0;
      visibility: hidden;
      position: absolute;
      top: 40px;
      left: 50%;
      transform: translateX(-50%) translateY(-10px);
      background-color: #fff3cd;
      min-width: 160px;
      box-shadow: 0px 8px 16px rgba(0,0,0,0.2);
      padding: 10px 0;
      border-radius: 10px;
      z-index: 99;
      transition: all 0.3s ease;
    }

    .dropdown-content a {
      color: black;
      padding: 10px 20px;
      text-decoration: none;
      display: block;
      font-weight: 500;
    }

    .dropdown-content a:hover {
      background-color: #ffe680;
    }

    .dropdown:hover .dropdown-content {
      opacity: 1;
      visibility: visible;
      transform: translateX(-50%) translateY(0);
    }

    .back-arrow {
      position: absolute;
      top: 20px;
      left: 30px;
      font-size: 1.95rem;
      color: black;
      text-decoration: none;
      z-index: 1001;
      font-weight: bold;
      transition: color 0.3s ease;
    }

    .back-arrow:hover {
      color: #2e51ff;
    }
  </style>
</head>
<body>

  <!-- Back Arrow -->
  <a href="FRUITZYDRINK.php" class="back-arrow">←</a>

  <!-- Navbar -->
  <div class="navbar">
    <div class="dropdown">
      <span class="nav-item">EXPLORE</span>
      <div class="dropdown-content">
        <a href="about.php">About Us</a>
        <a href="contacts.php">Contact Us</a>
      </div>
    </div>
  </div>

  <div class="section">
    <div class="left-panel"></div>
    <div class="right-panel">
      <div class="tag">ABOUT US</div>
      <h1>WHO ARE WE?</h1>
      <p class="description">
        Fruitzy is an e-commerce platform committed to offering premium-quality, organic, and freshly made fruit and vegetable juices.
        We partner with local farmers and suppliers to ensure every product is natural, nutritious, and sustainably sourced.
        With our user-friendly online shop, secure checkout, and fast delivery, we bring health and freshness directly to your home.
      </p>

      <h2>OUR VALUES</h2>
      <div class="values">
        <div class="value-box">
          <div class="value-icon">🌟</div>
          <div class="value-title">Clean & Healthy Living</div>
          <div class="value-text">We believe everyone deserves access to fresh, nutritious products that support a healthy lifestyle.</div>
        </div>
        <div class="value-box">
          <div class="value-icon">🤝</div>
          <div class="value-title">Fast & Reliable Delivery</div>
          <div class="value-text">We make sure your items arrive fresh and on time, every time.</div>
        </div>
        <div class="value-box">
          <div class="value-icon">💡</div>
          <div class="value-title">Sustainability</div>
          <div class="value-text">We care about the planet. That’s why we use eco-friendly packaging and support local farms.</div>
        </div>
      </div>
    </div>
  </div>

</body>
</html>
