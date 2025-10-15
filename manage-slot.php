<?php
include('include/dbconnection.php');

$query = "SELECT * FROM slot ORDER BY slot_no";
$result = $conn->query($query);
?>

<!DOCTYPE html>
<html>
<head>
    <title>Manage Slots</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="css/style.css">
</head>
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
  height: 40px;
  width: 180px;
  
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
<body>
     <?php include_once("include/dbconnection.php");?>
  <?php include_once('include/sidebar.php'); ?>
  <div class="content">
    <h3>Manage Parking Slots</h3>
    <div class="container">
    <table  cellpadding="8">
        <thead>
            <tr>
                <th>Slot No</th>
                <th>Type</th>
                <th>Status</th>
                <th>Change Status</th>
            </tr>
        </thead>
        <tbody>
            <?php while ($row = $result->fetch_assoc()): ?>
                <tr>
                    <td><?= htmlspecialchars($row['slot_no']) ?></td>
                    <td><?= htmlspecialchars($row['type']) ?></td>
                    <td><?= htmlspecialchars($row['status']) ?></td>
                    <td>
                        <form method="post" action="manage-slots.php">
                            <input type="hidden" name="slot_no" value="<?= htmlspecialchars($row['slot_no']) ?>">
                            <button type="submit" class="view-btn">
                                <?= ($row['status'] === 'available') ? 'Mark Booked' : 'Mark Available' ?>
                            </button>
                        </form>
                    </td>
                </tr>
            <?php endwhile; ?>
        </tbody>
    </table>
</div>
</div>
</body>
</html>

<?php
$conn->close();
?>
