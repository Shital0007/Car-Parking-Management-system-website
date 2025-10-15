<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Public page</title>

    <link rel="stylesheet" href="css/style.css">
    <style>
         .hero{
      margin: 0;
      padding: 0 0px;
      font-family: Arial, sans-serif;
      background: linear-gradient(rgba(0,0,0,0.6), rgba(0,0,0,0.6)),
                  url('images/PARKING.jfif') no-repeat center center/cover;
      color: white;
      height:90vh;
      display: flex;
    }

    .hero-text {
      /* transparent background for text */
      color: white;
      padding: 20px 40px;
      border-radius: 10px;
      font-size: 5.3rem;
      padding:70px 120px;
      font-family:arial ;
    }
  


    </style>
</head>
<body >
   <div class="navbar">
   
    <div class="logo"><span>Safe</span> Car Parking</div>
    <div class="nav-buttons">
      <button onclick="document.location='login.php'">Login</button>
      <button onclick="document.location='registration.php'">Register</button>
      <button onclick="document.location='../ADMIN/login.php'">Admin</button>
     
    </div>
  </div>
  
     <div class="hero">
    <div class="hero-text">
      Your <br>
      Space, <br>
      Your <br>
      Time.
    </div>
  </div>
   <h2>About Us</h2>
    <div class="about-section">
    <!-- Left Side Image -->
     
    <img src="images/images5.jpg" alt="Parking System">

    <!-- Right Side Text -->
    <div class="about-text">
     
      <p>
     *  At Safe Parking, we specialize in building intelligent parking management systems to make urban parking hassle-free. Our mission is to simplify vehicle parking through automation, real-time monitoring, and digital services. <br>
       
     *  Our system provides drivers with instant slot availability, online booking, quick entry and exit using parking number, and secure payment options. Parking lot owners benefit from efficient management, increased revenue, and improved safety. <br>
       
     *  We serve shopping malls, airports, hospitals, corporate offices, residential complexes, and smart cities. By leveraging IoT, AI, and cloud technologies, we are shaping the future of smart mobility and sustainable urban living. <br>
      

     *  Our vision is to contribute to smarter, greener, and safer cities by delivering world-class parking solutions that save time, reduce congestion, and improve the overall user experience.
      </p>
    </div>
  </div>
  
    <div class="contact-section">
    <!-- Left Side Image -->
    <div class="contact-container">
    
    <!-- Contact Information -->
    <div class="contact-info">
      <h2>Contact Us</h2>
      <p><i>📍</i>Safe Car Parking,
      <br>  Kotecha chowk,
      <br> Kalawad Road ,
      <br> Rajkot</p>
      <p><i>📞</i> +91 09876 12345</p>
      <p><i>✉️</i> safecar@parkingmgmt.com</p>
     
    </div>
    <img src="images/images6.jpg" alt="Parking System">

    <!-- Right Side Text -->
    
  </div>
  </div>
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
        <img src="images/images8.png"alt="Analytics">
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

    
      <footer>
    <h2>Safe Car parking</h2>
    <p>
      Manage your parking spaces smartly with our advanced system.  
      Easy, fast, and efficient parking solutions.
    </p>

    <div class="contact">
      <p><i class="fas fa-map-marker-alt"></i>Kotecha chowk,Kalawad road,Rajkot.</p>
      <p><i class="fas fa-phone"></i> +91 09876 12345</p>
      <p><i class="fas fa-envelope"></i> safecar@parking.com</p>
    </div>

    <p class="copyright">
      © 2025 safe car Parking Management System | All Rights Reserved
    </p>
  </footer>
<script src="https://kit.fontawesome.com/yourcode.js" crossorigin="anonymous"></script>
<script>
  document.getElementById('admin-icon').addEventListener('click', function() {
 
    // You could also redirect, open a modal, etc.
    window.location.href = "Admin/login.php";
  });
</script>
</body>
</html>