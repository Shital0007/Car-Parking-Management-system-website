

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


   input[type=text]{
    width: 80%;
    margin-top:25px;
    border-color:gray;
   }
   label{
    font-weight:600;
    padding-left:30px;
    padding-top:30px;
    font-size:20px;
   }
   .button[type=submit]{
    width: 100px;
    height: 40px;
    border-radius: 8px;
    font-size:18px;
    font-weight:500;
    margin:20px 45%;
    background-color: black;
    color: white;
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
    <h3>Reports</h3>
      <div class="box">
         <div class="place">
        <p>Search Using Plate Number</p>
        <hr>
          <form action="report_list.php" method="POST">

                                  
                                    <div class="row form-group">
                                        <div class="col col-md-3"><label  class=" form-control-label">Plate Number:</label></div>
                                        <div class="col-12 col-md-9"><input type="text" id="plateno"  name="vehicle_no" required  class="form-control" ></div>
                                    </div>
                                 
                                  
                                   
                                  
                                  <br>
                                   <button type="submit" name="search" class="button">Submit</button>
       
                                </form>
                            </div>
                         
                        
      </div> 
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
