
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Home Page</title>
    <link rel="stylesheet" href="css/styles.css">
   <style>
    body {
      font-family: Arial, sans-serif;
     
      display: inline;
      justify-content: center;
      align-items: center;
      height: 100vh;
      margin: 0;
    }

    .login-container {
      background: #fff;
      padding: 40px;
      border-radius: 12px;
      box-shadow: 0px 4px 12px rgba(0,0,0,0.3);
      width: 400px;
      margin:30px 30px 30px 35%;
      text-align: center;
    }

    .login-container h2 {
      margin-bottom: 25px;
      color: #333;
      font-size: 28px;
    }

    .form-group {
      margin-bottom: 20px;
      text-align: left;
    }

    label {
      font-weight: bold;
      display: block;
      font-size: 18px;
      margin-bottom: 5px;
      color: #444;
    }

    input {
      width: 100%;
      padding: 5px;
      border: none;
      border-bottom: 1px solid ;
      border-radius: 0px;
      font-size: 18px;
      font-family:serif;
    }

    input:focus {
      border-color: #007bff;
      outline: none;
    }

    .btn {
      width: 100%;
      padding: 12px;
      background: #22aa2dff;
      border: none;
      border-radius: 8px;
      color: white;
      font-size: 16px;
      cursor: pointer;
      transition: 0.3s;
    }

    .btn:hover {
      background: #176d2aff;
    }

    .extra-links {
      margin-top: 15px;
      font-size: 14px;
    }

    .extra-links a {
      color: #007bff;
      text-decoration: none;
    }

    .extra-links a:hover {
      text-decoration: underline;
    }
    
  </style>
</head>
<body>
  <?php include_once('include/header.php');?>
      <div class="login-container">
    <h2>Book Your Parking</h2><br>
    <form action="booking.php" method="post">
     
       <div class="form-group">
        <label for="number">Slot Number:</label>
        <input type="number" id="slot_no" name="slot_no" required>
       <p>Please enter slot number which you select ! </p>
      </div>
      
      <div class="form-group">
        <label for="email">Email:</label>
        <input type="text" id="email" name="email" required>
      </div>


      <div class="form-group">
        <label for="">Plate Number:</label>
        <input type="text"  id="plateno" name="plateno" required>
      </div>

       <div class="form-group">
        <label for="">Car's Modul:</label>
        <input type="text"  id="model" name="model" required>
      </div>

       <div class="form-group">
        <label for="">In-Time:</label>
        <input type="datetime-local"  id="in_time" name="in_time" required>
      </div>

       <div class="form-group">
        <label for="">Out-Time:</label>
        <input type="datetime-local"  id="out_time" name="out_time" required>
      </div><br>
      <button type="submit" name="book" class="btn">Book Now</button>

     
    </form>
  </div>
  <?php include_once('include/footer.php');?>
</body>
</html>