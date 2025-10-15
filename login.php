<!-- login.php-->
 <?php
 session_start();
 
include('include/dbconnection.php');
if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $email = $_POST['email'] ?? '';
    $password = $_POST['password'] ?? '';

    // change table name to match your signup (regsuser OR users)
    $sql = "SELECT * FROM user WHERE email='$email' AND password='$password'";
    $result = $conn->query($sql);

    if ($result && $result->num_rows > 0) {
        // store session
        $_SESSION['email'] = $email;
        header("Location: home.php");
        exit();
    } else {
        $error = "Invalid Username or Password ❌";
    }
}

$conn->close();


?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Login Page</title>
  <style>
    body {
      font-family: Arial, sans-serif;
      background: linear-gradient(135deg, #1a1d20ff, #737677ff);
      display: flex;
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
      width: 350px;
      text-align: center;
    }

    .login-container h2 {
      margin-bottom: 25px;
      color: #333;
    }

    .form-group {
      margin-bottom: 20px;
      text-align: left;
    }

    label {
      font-weight: bold;
      display: block;
      margin-bottom: 5px;
      color: #444;
    }

    input {
      width: 90%;
      padding: 12px;
      border: none;
      border-bottom: 1px solid blue;
      border-radius: 0px;
      font-size: 16px;
    }

    input:focus {
      border-color: #007bff;
      outline: none;
    }

    .btn {
      width: 100%;
      padding: 12px;
      background: #007bff;
      border: none;
      border-radius: 8px;
      color: white;
      font-size: 16px;
      cursor: pointer;
      transition: 0.3s;
    }

    .btn:hover {
      background: #0056b3;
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

  <div class="login-container">
    <h2>Login</h2>
    <form action="login.php" method="post">

      <div class="form-group">
        <label for="username">Email</label>
        <input type="text" id="email" name="email" required>
      </div>

      <div class="form-group">
        <label for="password">Password</label>
        <input type="password"  id="password" name="password" required>
        <P style="color:BLUE">please enter  any 8 digit for password</P>
      </div>

      <button type="submit" class="btn">Login</button>

      <div class="extra-links">
        
        <p>Don't have an account? <a href="registration.php">Register</a></p>
      </div>
    </form>
  </div>

</body>
</html>
