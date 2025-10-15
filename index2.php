<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0"/>
  <title>Public Page</title>

  <!-- Font Awesome for icons -->
  <script src="https://kit.fontawesome.com/a076d05399.js" crossorigin="anonymous"></script>

  <!-- Link to external CSS (optional) -->
  <link rel="stylesheet" href="css/style.css"/>

  <style>
    body {
      margin: 0;
      font-family: Arial, sans-serif;
    }

    .navbar {
      display: flex;
      justify-content: space-between;
      align-items: center;
      background-color: #333;
      padding: 15px 30px;
      color: white;
    }

    .logo {
      font-size: 24px;
    }

    .logo span {
      color: #00c3ff;
    }

    .nav-buttons {
      display: flex;
      align-items: center;
      gap: 10px;
    }

    .nav-buttons button {
      padding: 8px 15px;
      border: none;
      border-radius: 5px;
      background-color: #00c3ff;
      color: white;
      cursor: pointer;
      font-size: 16px;
    }

    .nav-buttons button:hover {
      background-color: #008ecc;
    }

    .admin-icon {
      cursor: pointer;
      background-color: white;
      color: #333;
      border: none;
      padding: 10px;
      border-radius: 5px;
      font-size: 18px;
    }

    .admin-icon:hover {
      color: #f0c040;
    }

    .hero {
      background: linear-gradient(rgba(0,0,0,0.6), rgba(0,0,0,0.6)),
                  url('images/PARKING.jfif') no-repeat center center/cover;
      color: white;
      height: 90vh;
      display: flex;
      align-items: center;
      justify-content: left;
      padding-left: 120px;
    }

    .hero-text {
      font-size: 5.3rem;
      font-family: Arial;
    }

    .about-section {
      display: flex;
      padding: 40px;
      gap: 30px;
      align-items: center;
    }

    .about-section img {
      width: 50%;
      border-radius: 10px;
    }

    .about-text {
      flex: 1;
      font-size: 18px;
      line-height: 1.6;
    }

    .contact-section {
      padding: 40px;
      display: flex;
      align-items: center;
      justify-content: space-between;
    }

    .contact-container {
      display: flex;
      gap: 30px;
      align-items: center;
    }

    .contact-info {
      font-size: 18px;
    }

    .contact-info p {
      margin: 8px 0;
    }

    .services-section {
      padding: 40px;
      text-align: center;
    }

    .services-container {
      display: flex;
      flex-wrap: wrap;
      justify-content: center;
      gap: 30px;
      margin-top: 20px;
    }

    .service-card {
      width: 220px;
      padding: 20px;
      border: 1px solid #ddd;
      border-radius: 8px;
      background-color: #f9f9f9;
    }

    .service-card img {
      width: 60px;
      margin-bottom: 15px;
    }

    footer {
      background-color: #222;
      color: white;
      padding: 30px;
      text-align: center;
    }

    footer .contact p {
      margin: 8px 0;
    }
  </style>
</head>
<body>

  <!-- Navbar -->
  <div class="navbar">
    <div class="logo"><span>Safe</span> Car Parking</div>
    <div class="nav-buttons">
      <button onclick="document.location='login.php'">Login</button>
      <button onclick="document.location='registration.php'">Register</button>

      <!-- Admin Icon -->
      <button id="admin-icon" class="admin-icon" title="Admin Login">
        <i class="fas fa-people"></i>
      </button>
    </div>
  </div>

  <!-- Hero Section -->
  <div class="hero">
    <div class="hero-text">
      Your <br>
      Space, <br>
      Your <br>
      Time.
    </div>
  </div>

  <!-- About Section -->
  <h2>About Us</h2>
  <div class="about-section">
    <img src="images/images5.jpg" alt="Parking System" />
    <div class="about-text">
      <p>
        * At Safe Parking, we specialize in building intelligent parking management systems to make urban parking hassle-free. <br><br>
        * Our system provides drivers with instant slot availability, online booking, quick entry and exit using parking number, and secure payment options. <br><br>
        * We serve shopping malls, airports, hospitals, corporate offices, residential complexes, and smart cities. <br><br>
        * Our vision is to contribute to smarter, greener, and safer cities by delivering world-class parking solutions that save time, reduce congestion, and improve the overall user experience.
      </p>
    </div>
  </div>

  <!-- Contact Section -->
  <div class="contact-section">
    <div class="contact-container">
      <div class="contact-info">
        <h2>Contact Us</h2>
        <p><i>📍</i> Safe Car Parking,<br>Kotecha chowk,<br>Kalawad Road,<br>Rajkot</p>
        <p><i>📞</i> +91 09876 12345</p>
        <p><i>✉️</i> safecar@parkingmgmt.com</p>
      </div>
      <img src="images/images6.jpg" alt="Parking System" style="width: 300px; border-radius: 10px;"/>
    </div>
  </div>

  <!-- Services Section -->
  <section class="services-section">
    <h1>Our Services</h1>
    <p>We provide smart, reliable and secure parking solutions to make vehicle management easy and efficient.</p>

    <div class="services-container">
      <div class="service-card">
        <img src="https://img.icons8.com/ios-filled/100/00c3ff/parking.png" alt="Smart Parking">
        <h3>Smart Parking</h3>
        <p>Find and book parking spaces in real-time with ease and convenience.</p>
      </div>

      <div class="service-card">
        <img src="https://img.icons8.com/ios-filled/100/00c3ff/security-checked.png" alt="Secure Parking">
        <h3>Secure Parking</h3>
        <p>24/7 CCTV surveillance and security measures for vehicle safety.</p>
      </div>

      <div class="service-card">
        <img src="images/images8.png" alt="Analytics">
        <h3>Parking Analytics</h3>
        <p>Get insights on parking usage, peak hours, and customer trends.</p>
      </div>

      <div class="service-card">
        <img src="https://img.icons8.com/ios-filled/100/00c3ff/customer-support.png" alt="Customer Support">
        <h3>24/7 Support</h3>
        <p>Dedicated customer support to resolve issues anytime, anywhere.</p>
      </div>
    </div>
  </section>

  <!-- Footer -->
  <footer>
    <h2>Safe Car Parking</h2>
    <p>
      Manage your parking spaces smartly with our advanced system.  
      Easy, fast, and efficient parking solutions.
    </p>

    <div class="contact">
      <p><i class="fas fa-map-marker-alt"></i> Kotecha chowk, Kalawad road, Rajkot.</p>
      <p><i class="fas fa-phone"></i> +91 09876 12345</p>
      <p><i class="fas fa-envelope"></i> safecar@parking.com</p>
    </div>

    <p class="copyright">
      © 2025 Safe Car Parking Management System | All Rights Reserved
    </p>
  </footer>

  <!-- JavaScript for Admin Icon -->
  <script>
    document.getElementById('admin-icon').addEventListener('click', function() {
      // Redirect to admin login page
      window.location.href = "login.php"; // Change to "admin-login.php" if needed
    });
  </script>
</body>
</html>
