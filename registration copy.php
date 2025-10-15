<!-- registration.php -->
 <?php
 session_start();
  include('include/dbconnection.php');
  if ($_SERVER['REQUEST_METHOD'] == 'POST') {
   $name       = $_POST['name'] ?? '';
    $email      = $_POST['email'] ?? '';
    $phone_no   = $_POST['phone_no'] ?? '';
    $password   = $_POST['password'] ?? '';
    $created_at = $_POST['created_at'] ?? '';
     $check_sql = "SELECT * FROM user WHERE email='$email' OR password='$password'";
    $result = $conn->query($check_sql);

    if ($result->num_rows > 0) {
        // Duplicate found
        echo "<script>alert('Email or phone number is already registered!'); window.location='registration.php';</script>";
    } else {
    $sql = "INSERT INTO user(name,email,phone_no,password,created_at) 
            VALUES ('$name','$email','$phone_no','$password','$created_at')";

    if ($conn->query($sql) === TRUE) {
        header("Location: login.php");
        exit();
    } else {
        echo "Error: " . $sql . "<br>" . $conn->error;
    }
    
}
  }
 
 ?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>User Registration</title>
  <style>
  body {
      font-family: Arial, sans-serif;
      background-image:url('images/IMAGES9.jpg');
      background-size:cover;
      justify-content:center;
      padding: 30px 35%;
    }

    .form-container {
      background: #fff;
      padding: 30px;
      border-radius: 12px;
      box-shadow: 0px 4px 12px rgba(0,0,0,0.2);
      width: 400px;
      height: 500px;
      
    }

    .form-container h2 {
      text-align: center;
      margin-bottom: 20px;
      color: #333;
    }

    .form-group {
      margin-bottom: 15px;
    }

    label {
      display: block;
      margin-bottom: 6px;
      font-weight: bold;
      color: #444;
    }

    input, textarea {
      width: 94%;
      padding: 10px;
      border: none;
      border-bottom: 1px solid blue;
      border-radius: 0px;
      font-size: 14px;
    }

    input:focus, textarea:focus {
      border-color: #007bff;
      outline: none;
    }

    .btn {
      width: 100%;
      padding: 12px;
      background: #007bff;
      border: none;
      margin-top: 10px;
      border-radius: 8px;
      color: white;
      font-size: 16px;
      cursor: pointer;
      transition: 0.3s;
    }

    .btn:hover {
      background: #0056b3;
    }
   
  </style>
</head>
<body>

  <div class="form-container">
    <h2>Registration</h2>
    <form action="registration.php" method="post">

      <div class="form-group">
        <label for="fullName">Full Name</label>
        <input type="text" id="fullName" name="name" required>
      </div>

      <div class="form-group">
        <label for="email">Email Address</label>
        <input type="email" id="email" name="email" required>
      </div>

       <div class="form-group">
        <label for="phone">Phone Number</label>
        <input type="tel" id="phone" name="phone_no" pattern="[0-9]{10}" required>
      </div>

      <div class="form-group">
        <label for="password">Password</label>
        <input type="password" id="password" name="password" required>
      </div>

        <div class="form-group">
        <label for="regsdate">Registration Date</label>
        <input type="date" id="created_at" name="created_at" required>
      </div>


      <button type="submit" class="btn">Register</button>
    </form>
  </div>

</body>
</html>
