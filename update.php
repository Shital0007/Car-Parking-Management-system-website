<?php
include_once("include/dbconnection.php");

if(isset($_POST['update'])) {
    $reservation_id = $_POST['reservation_id'];
    $parking_charges = $_POST['parking_charges'];
    $status = $_POST['status'];

    // Prepare update statement
    $stmt = $conn->prepare("UPDATE reservation SET parking_charges = ?, status = ? WHERE reservation_id = ?");
    if(!$stmt){
        die("Prepare failed: (" . $conn->errno . ") " . $conn->error);
    }

    $stmt->bind_param("isi", $parking_charges, $status, $reservation_id);

    if($stmt->execute()){
        echo "<script>alert('Reservation updated successfully!');window.location='manage-reservation.php';</script>";
    } else {
        echo "<script>alert('Update failed: ".$stmt->error."');window.history.back();</script>";
    }

    $stmt->close();
}

$conn->close();
?>
