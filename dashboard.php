<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <title>Responsive Sidebar</title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
   <link rel="stylesheet" href="css/style.css">
   <style>
    .card
    {
        width: 260px;
        font-size: 24px;
        height: 250px;
    }

   </style>
</head>
<body>
  <?php include_once("include/dbconnection.php");?>
  <?php include_once('include/sidebar.php');?>
 
  <!-- Content -->
  <div class="content">
    <h3>Dashboard</h3>
 

    <div class="container my-5">
  <div class="row g-4">
    <!-- Card 1 -->
     <?php
$result = $conn->query("SELECT COUNT(reservation_id) AS total FROM reservation");
$row = $result->fetch_assoc();
$conn->close();
?>
    <div class="col-md-6 col-lg-3">

      <div class="card text-white bg-primary h-100">
        <div class="card-body">
          <h5 class="card-title">Total Reservation</h5>
          <p class="card-text"><?php echo $row['total'];?></p>
        </div>
      </div>
    </div>
  
    <!-- Card 2 -->
          <?php
//todays Vehicle Entries
include('include/dbconnection.php');
 $query=mysqli_query($conn,"select slot_no from slot where status='available'");
$total=mysqli_num_rows($query);
 ?>
    <div class="col-md-6 col-lg-3">
      <div class="card text-white bg-success h-100">
        <div class="card-body">
          <h5 class="card-title">Available Slots</h5>
          <p class="card-text"><?php echo $total ?></p>
        </div>
      </div>
    </div>

    <!-- Card 3 -->
         <?php
//Last Sevendays Vehicle Entries
include('include/dbconnection.php');
 $query3=mysqli_query($conn,"select slot_no from slot where status='booked'");
$total=mysqli_num_rows($query3);
 ?>
    <div class="col-md-6 col-lg-3">
      <div class="card text-white bg-warning h-100">
        <div class="card-body">
          <h5 class="card-title">Booked Slots</h5>
          <p class="card-text"><?php echo $total ?></p>
        </div>
      </div>
    </div>

    <!-- Card 4 -->
           <?php
//Last Sevendays Vehicle Entries
include('include/dbconnection.php');
 $query2=mysqli_query($conn,"select user_id from user");
$total=mysqli_num_rows($query2);
 ?>
    <div class="col-md-6 col-lg-3">
      <div class="card text-white bg-danger h-100">
        <div class="card-body">
          <h5 class="card-title">Total Users</h5>
          <p class="card-text"><?php echo $total ?></p>
        </div>
      </div>
    </div>
   </div>
    <!-- Card 5 -->
        <?php
//total Registered Users
include('include/dbconnection.php');
 $query=mysqli_query($conn,"select reservation_id from reservation where status='active'");
$total=mysqli_num_rows($query);
 ?>
     <br>
    <div class="col-md-6 col-lg-3">
      <div class="card text-white bg-secondary h-100">
        <div class="card-body">
          <h5 class="card-title">Active Reservation</h5>
          <p class="card-text"><?php echo $total ?></p>
        </div>
      </div>
    </div>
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
