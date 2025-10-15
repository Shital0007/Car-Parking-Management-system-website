<?php
session_start();
include('include/dbconnection.php');

$email = $_SESSION['email'];

// fetch user data (change table name if needed: regsuser/users)
$sql = "SELECT * FROM user WHERE email ='$email'";
$result = $conn->query($sql);

if ($result->num_rows > 0) {
    $row = $result->fetch_assoc();
} else {
    echo "No user data found!";
    exit();
}

$conn->close();
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Home Page</title>
    <link rel="stylesheet" href="css/styles.css">
    <style>
       .profile-container {
      max-width: 1000px;
      margin: 40px auto;
      padding: 20px;
    }

    .profile-header {
      text-align: center;
      margin-bottom: 30px;
    }

    .profile-header h2 {
      font-size: 28px;
      color: #2c3e50;
      margin: 5px;
      
    }

    .profile-header p {
      font-size: 14px;
      color: #7f8c8d;
    }

    .card {
      background: #fff;
      border-radius: 12px;
      box-shadow: 0 4px 15px rgba(0,0,0,0.08);
      margin-bottom: 25px;
      padding: 20px;
      transition: transform 0.2s;
    }

    .card:hover {
      transform: translateY(-3px);
    }

    .card h3 {
      margin: 0 0 15px 0;
      padding-bottom: 8px;
      border-bottom: 2px solid #4CAF50;
      color: #2c3e50;
    }

    .info {
      display: grid;
      grid-template-columns: 1fr 2fr;
      row-gap: 15px;
      column-gap: 20px;
    }

    .info label {
      font-weight: bold;
      color: #34495e;
      font-size: 20px;
    }

    .info p {
      margin: 0;
      font-size: 20px;
      color: #555;
    }

    table {
      width: 100%;
      border-collapse: collapse;
      margin-top: 10px;
    }

    table th, table td {
      border: 1px solid #ddd;
      padding: 10px;
      text-align: center;
      font-size: 20px;
    }

    table th {
      background: #4CAF50;
      color: white;
    }

    .buttons {
      text-align: center;
      margin-top: 20px;
    }

    .buttons button {
      background: #4CAF50;
      color: white;
      border: none;
      padding: 12px 20px;
      margin: 10px;
      border-radius: 8px;
      cursor: pointer;
      font-size: 15px;
      transition: background 0.3s;
    }

    .buttons button:hover {
      background: #388e3c;
    }

    @media (max-width: 700px) {
      .info {
        grid-template-columns: 1fr;
      }
    }

    </style>
   </head>
<body>
  <?php include_once('include/header.php');?>
       <div class="profile-container">

    <!-- Header -->
     <div class="profile-header">
      <h2>Welcome</h2>
     </div>

    <!-- Personal Info -->
    <div class="card">
    
      <h3>Personal Information</h3>
      <div class="info">
       
              
         <label>Name:</label><p><?php echo $row['name'];?></p>

        <label>Email:</label><p><?php echo $row['email'];?></p>
        
        <label>Phone:</label> <p><?php echo $row['phone_no']; ?></p>

         <label>Registration Date:</label> <p><?php echo $row['created_at']; ?></p>
      </div>
    </div>

    
   

       <!-- Buttons -->
    <div class="buttons">
  
      
      <button onclick="document.location='logout.php'">Logout</button>
    </div>

  </div>

  <?php include_once('include/footer.php');?>

</body>
</html>