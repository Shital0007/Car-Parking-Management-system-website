<?php
session_start();
include('include/dbconnection.php');

$email = $_SESSION['email'];  // User email from login

// Fetch active or booked reservations
$sql = "SELECT r.*, s.type FROM reservation r 
        JOIN slot s ON r.slot_no = s.slot_no 
        WHERE r.email = ? AND (r.status = 'active' OR r.status = 'booked')";
$stmt = $conn->prepare($sql);
$stmt->bind_param("s", $email);
$stmt->execute();
$result = $stmt->get_result();
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>My Reservations</title>
    <link rel="stylesheet" href="css/styles.css">
    <style>
        .reservation-container {
            display: flex;
            flex-direction: column;
            gap: 20px;
            max-width: 600px;
            margin: 20px auto;
        }
        .reservation-box {
            border: 1px solid #333;
            padding: 20px;
            margin: 20px 0px;
            width: 600px;
            box-shadow: 2px 2px 8px rgba(0,0,0,0.2);
            border-radius: 8px;
            text-align: center;
        }
        .reservation-box h3{
                font-size: 28px;
                padding: 0px;
        }
         .reservation-box p{
                font-size: 20px;
                padding: 4px;
        }
        .reservation-box button {
            margin-top: 10px;
            padding: 12px 25px;
            background-color: #dc3545;
            color: white;
            font-size: 18px;
            border: none;
            border-radius: 5px;
            cursor: pointer;
        }
        h1{
            text-align: center;
            padding: 20px;
        }
    </style>
</head>
<body>
  <?php include('include/header.php');?>
    <h1>My Reservation</h1>

    <div class="reservation-container">
        <h3>Current Reservation</h3>
        <hr>
    <?php
    if ($result->num_rows > 0) {
        while ($row = $result->fetch_assoc()) {
            echo "<div class='reservation-box'>";
            echo "<h3>Slot No: " . htmlspecialchars($row['slot_no']) . "</h3>";
            echo "<p>Type: " . htmlspecialchars($row['type']) . "</p>";
            echo "<p>Car's Plate Number: " . htmlspecialchars($row['vehicle_no']) . "</p>";
            echo "<p>Car's Modul Name: " . htmlspecialchars($row['vehicle_model']) . "</p>";
            echo "<p>In-Time: " . htmlspecialchars($row['in_time']) . "</p>";
            echo "<p>Out-Time: " . htmlspecialchars($row['out_time']) . "</p>";
            echo "<p>Status: " . htmlspecialchars($row['status']) . "</p>";

            // Allow cancel only for active/booked reservations
            echo "<form action='cancel-reservation.php' method='post'>";
            echo "<input type='hidden' name='reservation_id' value='" . htmlspecialchars($row['reservation_id']) . "'>";
            echo "<button type='submit'>Cancel Reservation</button>";
            echo "</form>";

            echo "</div>";
        }?>
       
<?php
    } else {
        echo "<div class='reservation-box'>";
        echo "<p>Currently, You have no any reservation</p>";
        echo "</div>";

    }
    $stmt->close();
    $conn->close();
    ?>
    
    </div>
    <br>
    <br>
    <br>
    <br>
    <br>
    <br>
    <?php include('include/footer.php');?>
</body>
</html>
