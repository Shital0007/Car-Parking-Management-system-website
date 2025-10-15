<?php
include 'include/dbconnection.php';
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $id=intval($_POST['user_id']);
    // Delete query
    $sql = "DELETE FROM user WHERE user_id='$id'";

    if ($conn->query($sql) === TRUE) {
        
       if ($conn->affected_rows > 0) {
        echo" <scripr>User deleted successfully!</script>";
         header("Location: users.php");
    } else {
        echo "No user found with ID = $id";
    }   
}
}
?>



