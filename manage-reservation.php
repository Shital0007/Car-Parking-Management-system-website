<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <title>Responsive Sidebar</title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
   <link rel="stylesheet" href="css/style.css">
   <style>
      .container td{
    padding:10px 10px;
    font-size:16px;
    justify-content: space-between;
  }
     .container th{
    padding:10px 10px;
    font-size:19px;
    justify-content: space-between;
  }
  .container{
    width: 100%;
    margin: 0px;
    background-color:white;
    box-shadow: #e4e3e2ff 2px 3px 2px 2px;
   }
   p{
   padding-left:10px;
   padding-top:10px;
   font-size:24px;
    font-weight:500;
  }

 .view-btn{
  background-color:BLUE;
  border-radius: 5px;
  border-style:none;
  color: white;
  font-size:18px;
  height: 30px;
  width: 55px;
  
 }

 .print-btn{
  background-color: rgb(247, 182, 2);
  border-radius: 5px;
  border-style:none;
  color: white;
  font-size:18px;
  height: 30px;
  width: 50px;
  
 }
 .delete-btn{
  background-color: red;
  border-radius: 5px;
  border-style:none;
  color: white;
  font-size:18px;
  height: 30px;
  width: 70px;
  
 }
 .container input[type="date"]{
    width: 55%;
    height: 40px;
    border-radius:12px ;
    margin-left:25%;
    color:white;
    font-family:serif;
    font-size:20px;
    margin-top:10px;
  }
   label{
    font-size: 18px;
    font-weight: 500;
    padding-left: 40px;
  }
  .head{
    text-align: left;
    
  }
   </style>
</head>
<body>
  <?php include_once("include/dbconnection.php");?>
  <?php include_once('include/sidebar.php');?>
   <?php
  $sql="SELECT r.*, u.name, u.phone_no 
    FROM reservation r
    JOIN user u ON r.email = u.email
    ORDER BY r.reservation_id DESC";
$result = $conn->query($sql);
if (!$result) {
    echo "SQL Error: " . $conn->error;
    exit();
}
 $cnt=1;
?>
  <!-- Content -->
   <div class="content">
      <h3>Manage Reservation</h3>
           <div class="container">
           
     <hr>
     <table cellpadding="15">
      <tr>
        <th>S.No</th>
        <th>Slot No.</th>
        <th>Ownername</th>
        <th>Phone</th>
        <th>Plate No.</th>
        <th>Entry Time</th>
        <th>Exit Time</th>
        
        <th>Action</th>
        
       
         
      <!-- To display all data in manage category -->
         <?php while($row = $result->fetch_assoc()) {
         
          ?>
         
<tr>
    <td><?php echo $cnt;?></td>
    <td><?php echo $row['slot_no'];?></td>
    <td><?php echo $row['name']; ?></td>
    <td><?php echo $row['phone_no']; ?></td>
    <td><?php echo $row['vehicle_no']; ?></td>
    <td><?php echo $row['in_time']; ?></td>
    <td><?php echo $row['out_time']; ?></td>
   
    
   <td>
<?php 
if($row['status'] == 'booked' || $row['status'] == 'active') {
?>
    <form method="POST" action="edit-reservation.php" style="display:inline">
        <input type="hidden" name="reservation_id" value="<?php echo $row['reservation_id']; ?>">
        <input type="submit" value="Edit" class="view-btn">
    </form>
   
    <form method="POST" action="res-delete.php" onsubmit="return confirm('Are you sure you want to delete?');" style="display:inline">
        <input type="hidden" name="reservation_id" value="<?php echo $row['reservation_id']; ?>">
        <input type="submit" value="Delete" class="delete-btn">
    </form>
<?php 
} else {
    // Show only status
    echo "<span style='color:black;'>" . ucfirst($row['status']) . "</span>";
}
?>
</td>

   
</tr>

<?php $cnt++; }  ?>

    </table>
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
