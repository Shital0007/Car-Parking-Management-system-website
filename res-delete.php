<?php
include 'include/dbconnection.php';

if ($_SERVER["REQUEST_METHOD"] == "POST" && isset($_POST['reservation_id'])) {
    $id = intval($_POST['reservation_id']);
    
    $sql = "DELETE FROM reservation WHERE reservation_id = $id";
    if ($conn->query($sql) === TRUE) {
        echo "Record deleted successfully.";
    } else {
        echo "Error deleting record: " . $conn->error;
    }
}
header("Location:manage-reservation.php");
exit();
?>