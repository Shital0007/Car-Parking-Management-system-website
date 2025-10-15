<?php
include('include/dbconnection.php');

$sql = "SELECT * FROM slot";  // Fetch all slots
$result = $conn->query($sql);
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Parking Slots</title>
    <link rel="stylesheet" href="css/styles.css">
    <style>
        .slot-container {
            display: flex;
            flex-wrap: wrap;
            gap: 30px;
        }
        .slot-box {
            border: 1px solid #333;
            padding: 50px;
            width: 220px;
            height: 220px;
            margin-right: 8px;
            margin-left: 15px;
            text-align: center;
            background:linear-gradient(rgba(86, 224, 44, 0),rgba(255, 255, 255, 0));
            box-shadow: 2px 2px 8px rgba(0,0,0,0.2);
            border-radius: 8px;
        }
        .slot-box button {
            margin-top: 10px;
            padding: 10px 30px;
            background-color: #28a745;
            color: white;
           font-size: 18px;
            border: none;
            border-radius: 5px;
            cursor: pointer;
           
        }
        .slot-box h3{
          font-size: 22px;
        }
         .slot-box p{

          font-size: 20px;
          padding: 5px 20px;
         }
        .slot-box button:disabled {
            background-color: #ccc;
            cursor: not-allowed;
            
        }
        h1{
          text-align: center;
          padding: 20px;
        }

    </style>
</head>
<body>
  <?php include('include/header.php');?><br>
    <h1>Available Parking Slots</h1><br>
    <div class="slot-container">
        <?php
        if ($result->num_rows > 0) {
            while ($row = $result->fetch_assoc()) {
                echo "<div class='slot-box'>";
                echo "<h3>Slot No: " . htmlspecialchars($row['slot_no']) . "</h3>";
                echo "<p>Type: " . htmlspecialchars($row['type']) . "</p>";
                echo "<p> " . htmlspecialchars($row['status']) . "</p>";

                // Disable button if slot is already booked
                if ($row['status'] == 'booked') {
                    echo "<button disabled>Booked</button>";
                } else {
                    echo "<form action='register.php' method='post'>";
                    echo "<input type='hidden' name='slot_no' value='" . htmlspecialchars($row['slot_no']) . "'>";
                    echo "<button type='submit'>Book</button>";
                    echo "</form>";
                }

                echo "</div>";
            }
        } else {
            echo "<p>No slots found.</p>";
        }
        $conn->close();
        ?>
    </div>
    <br>
    <?php include('include/footer.php');?>
</body>
</html>
