
<?php
include_once("include/dbconnection.php");

// Check if reservation_id is passed
if(isset($_POST['reservation_id'])){
    $reservation_id = $_POST['reservation_id'];

    // Fetch current parking charges and status
    $stmt = $conn->prepare("SELECT parking_charges, status FROM reservation WHERE reservation_id = ?");
    $stmt->bind_param("i", $reservation_id);
    $stmt->execute();
    $result = $stmt->get_result();
    $row = $result->fetch_assoc();

    $stmt->close();
} else {
    echo "<script>alert('No reservation selected!');window.location='manage-out-vehicle.php';</script>";
    exit();
}?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <title>Responsive Sidebar</title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
   <link rel="stylesheet" href="css/style.css">
   <style>
      .box{
    width: 100%;
    margin: 10px;
    height: 58vh;
    box-shadow: #78797aff 2px 3px 2px 2px;
   }
   h3{
    padding-top:30px;
   }
    p{
   padding:10px 10px;
   font-size:24px;
    font-weight:600;
  }


   input[type=number]{
    width: 30%;
    margin-top:25px ;
    margin-left:18px ;
    border-color:gray;
    padding: 8px 20px;
    border-radius:8px;
    font-size: 18px;
   }
   label{
    font-weight:600;
    padding-left:30px;
    padding-top:30px;
    font-size:22px;
   }
   button[type="submit"]{
    width: 100px;
    height: 40px;
    border-radius: 8px;
    font-size:18px;
    font-weight:500;
    margin:20px 45%;
    background-color: black;
    color: white;
   }
   select{
    width: 30%;
    margin-left:120px ;
    border:2px solid gray;
    padding: 8px 20px;
    border-radius:8px;
    font-size: 18px;
   }
   .place{
    margin:30px;
   }
   </style>
</head>
<body>
  <?php include_once("include/dbconnection.php");?>
  <?php include_once('include/sidebar.php');?>
 
  <!-- Content -->
  <div class="content">
    <h3>Manage Reservation</h3>
      <div class="box">
         <div class="place">
        <p>Update Reservation</p>
        <hr>
       <form method="POST" action="update.php">
   <input type="hidden" name="reservation_id" value="<?php echo $reservation_id; ?>">
    
    <label>Parking Charges:</label>
    <input type="number" name="parking_charges" value="<?php echo $row['parking_charges']; ?>" required><br><br>

    <label>Status:</label>
   <select name="status" required>
    <option value="active" <?php if($row['status'] == 'active') echo 'selected'; ?>>Active</option>
    <option value="booked" <?php if($row['status'] == 'booked') echo 'selected'; ?>>Booked</option>
    <option value="completed" <?php if($row['status'] == 'completed') echo 'selected'; ?>>Completed</option>
    <option value="cancelled" <?php if($row['status'] == 'cancelled') echo 'selected'; ?>>Cancelled</option>
</select>


    <button type="submit" name="update">Update</button>
</form>
     
      </div>               
      <br>
      <br> 
    
</div>

  <!-- Bootstrap JS -->
  <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>

  <!-- Toggle Sidebar Script -->
  <script>
    function toggleSidebar() {
      const sidebar = document.getElementById('sidebar');
      sidebar.classList.toggle('show');
    }
  </script>

</body>
</html>
