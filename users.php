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
    width: 98%;
    margin: 30px 10px;
    background-color:white;
    box-shadow: #e4e2e2ff 2px 3px 2px 2px;
   }
  .box hr{
    width: 95%;
    margin-left: 20px;
  }
   .box h3{
    font-size: 22px;
    padding: 10px 20px;
    
   }
    .box table th{
    padding:10px 20px;
    padding-left:50px;
    font-size:20px;
    color:black;
  }
    p{
   padding:8px 20px;
   font-size:22px;
    font-weight:600;
  }
  a{
    justify-content: space-between;
    
  }

  .box table td{
    padding:10px 20px;
    padding-left:40px;
   
    font-size:16px;
    
  }
  .delete-btn{
  background-color:red ;
  border-radius: 5px;
  border-style:none;
  color: white;
  font-size:18px;
  padding:5px 15px;
  
  text-decoration:none;
  
 }
   </style>
</head>
<body>
  <?php include_once("include/dbconnection.php");?>
  <?php include_once('include/sidebar.php');?>
 <?php 
 
  $sql = "SELECT  *FROM user ORDER BY user_id ASC";

$result = $conn->query($sql);
if (!$result) {
    echo "SQL Error: " . $conn->error;
    exit();
}
$cnt=1;

  ?>
  <!-- Content -->
  <div class="content">
    <h3>Manage Users</h3>
          
    <div class="box">
      <p>User List</p>
        <hr>
          <table>
            <tr>
              <th>S.No</th>
              <th>Name</th>
              <th>Contact Number</th>
              <th>Email</th>
              <th>Action</th>
           
              
            </tr>
            <?php while($row = $result->fetch_assoc()) {
         
          ?>
<tr>
    <td><?php echo $cnt; ?></td>
    <td><?php echo $row['name'];?></td>
    <td><?php echo $row['phone_no'];?></td>
    <td><?php echo $row['email'];?></td>
   

    <td>
       <form action="user-delete.php" method="POST" onsubmit="return confirm('Are you sure you want to delete this record ?');">
                    <input type="hidden" name="user_id" value="<?php echo $row['user_id']; ?>">
                    <button type="submit" class="delete-btn">Delete</button>
                </form>
    </td>
<?php $cnt++; } ?>
          </table>
    

    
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
