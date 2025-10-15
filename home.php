<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Home Page</title>
    <link rel="stylesheet" href="css/styles.css">
     <style>
    .back{
      margin: 0;
      padding: 0;
      font-family: Arial, sans-serif;
      background: linear-gradient(rgba(0,0,0,0.6), rgba(0,0,0,0.6)),
                  url('https://images.unsplash.com/photo-1502877338535-766e1452684a') no-repeat center center/cover;
      color: white;
      height: 100vh;
      display: flex;
      justify-content: center;
      align-items: center;
      text-align: center;
    }

    .welcome-container {
      max-width: 850px;
      padding: 20px;
    }

    .welcome-container h1 {
      font-size: 50px;
      margin-bottom: 20px;
      text-transform: uppercase;
      letter-spacing: 2px;
    }
        .welcome-container h1 span {
      font-size: 50px;
      color: lawngreen;
      margin-bottom: 20px;
      text-transform: uppercase;
      letter-spacing: 2px;
    }

    .welcome-container p {
      font-size: 20px;
      color: #d1d5db;
      line-height: 1.6;
    }

   
  </style>
</head>
<body>
     <div class="navbar">
   
    <div class="logo"><span>Safe</span> Car Parking</div>
    <ul>
        <li><a href="home.php">Home</a></li>
        <li><a href="myprofile.php">My Profile</a></li>
        <li><a href="reservation.php">My reservation</a></li>
        <li><a href="available.php">Available Slots</a></li>
        <button onclick="document.location='index.php'">Logout</button>
    </ul>
      
    </div>
  </div>
  <div class="back">
    <div class="welcome-container">
    <h1>Welcome to <span>Safe </span> Car Parking</h1>
    <p>Efficient, reliable, and secure parking management system.<br>
       Simplifying your parking experience — anytime.</p>
  </div>
  </div>
  <?php include_once('include/footer.php');?>
</body>
</html>