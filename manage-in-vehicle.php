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
    padding:10px 40px;
    font-size:20px;
    justify-content: space-between;
  }
     .container th{
    padding:10px 40px;
    font-size:20px;
    justify-content: space-between;
  }
  .container{
    width: 100%;
    margin: 10px;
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
  height: 35px;
  width: 60px;
  
 }

 .print-btn{
  background-color: rgb(247, 182, 2);
  border-radius: 5px;
  border-style:none;
  color: white;
  font-size:18px;
  height: 35px;
  width: 55px;
  
 }
 .delete-btn{
  background-color: red;
  border-radius: 5px;
  border-style:none;
  color: white;
  font-size:18px;
  height: 35px;
  width: 75px;
  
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
  <?php include_once('include/sidebar.php'); ?>
   <?php
    $sql = "SELECT * FROM slot ORDER BY slot_no ASC";
$result = $conn->query($sql);
if (!$result) {
    echo "SQL Error: " . $conn->error;
    exit();
}
 $cnt=1;
?>
  <!-- Content -->
   <div class="content">
      <h3>Manage Slots</h3>
           <div class="container">
           
     <hr>
     <table cellpadding="15">
      <tr>
       
        <th>Slot No</th>
        <th>Slot Type</th>
        <th>Status</th> 
        <th>Action</th> 
        
         
      <!-- To display all data in manage category -->
         <?php while($row = $result->fetch_assoc()) {
         
          ?>
         
<tr>
    
    <td><?php echo $row['slot_no'];?></td>
    <td><?php echo $row['type']; ?></td>
    <td><?php echo $row['status']; ?></td>
    
    <td>
     
         <form method="POST" action="view-in-vehicle.php" style="display:inline">
            <input type="hidden" name="id" value="<?php echo $row['id']; ?>">
            <input type="submit" value="Edit" class="view-btn">
            </form>
       
            <form method="POST" action="view-delete.php" onsubmit="return confirm('Are you sure you want to delete?');" style="display:inline">
            <input type="hidden" name="id" value="<?php echo $row['id']; ?>">
            <input type="submit" value="Delete" class="delete-btn">
            </form>
      <?php $cnt++; ?>
    </td>
</tr>

<?php }  ?>
 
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
