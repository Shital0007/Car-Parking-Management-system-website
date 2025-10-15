 <?php
    include('include/dbconnection.php');
    if ($_SERVER['REQUEST_METHOD'] === 'POST') {
        $vehicle_no = $_POST['vehicle_no'];

        // Join user and reservation tables
        $stmt = $conn->prepare("
            SELECT r.*, u.name, u.phone_no 
            FROM reservation r
            JOIN user u ON r.email = u.email
            WHERE r.vehicle_no = ?
        ");
        if (!$stmt) {
    die("Prepare failed: (" . $conn->errno . ") " . $conn->error);
}
        $stmt->bind_param("s", $vehicle_no);
        
        $stmt->execute();
        $result = $stmt->get_result();
    }
?>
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
    height: 50vh;
    box-shadow: #78797aff 2px 2px 2px 2px;
   }
   h3{
    padding-top:30px;
   }
   table tr td{
      font-weight: 400;
    }
   </style>
</head>
<body>
  <?php include_once("include/dbconnection.php");?>
  <?php include_once('include/sidebar.php');?>
 
  <!-- Content -->
  <div class="content">
    <h3>Reports</h3>
    <?php
      if ($result->num_rows > 0) {
            while ($row = $result->fetch_assoc()) {
                echo '<table class="table table-bordered mb-4">';
                echo '<tr><th>Field</th><th>Value</th></tr>';
                echo '<tr><td>Reservation ID</td><td>'.$row['reservation_id'].'</td></tr>';
                echo '<tr><td>Owner Name</td><td>'.$row['name'].'</td></tr>';
                echo '<tr><td>Phone No</td><td>'.$row['phone_no'].'</td></tr>';
                echo '<tr><td>Vehicle No</td><td>'.$row['vehicle_no'].'</td></tr>';
                echo '<tr><td>Model</td><td>'.$row['vehicle_model'].'</td></tr>';
                echo '<tr><td>Slot No</td><td>'.$row['slot_no'].'</td></tr>';
                echo '<tr><td>In Time</td><td>'.$row['in_time'].'</td></tr>';
                echo '<tr><td>Out Time</td><td>'.$row['out_time'].'</td></tr>';
                echo '<tr><td>Parking Charges</td><td>'.$row['parking_charges'].'</td></tr>';
                echo '<tr><td>Status</td><td>'.$row['status'].'</td></tr>';
                echo '</table>';
            }
        } else {
            echo '<div class="alert alert-warning">No reservation found for Vehicle No: '.$vehicle_no.'</div>';
        }

        $stmt->close();
    

    $conn->close();
    ?>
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
