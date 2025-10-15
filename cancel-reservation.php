<?php
session_start();
include('include/dbconnection.php');

if (isset($_POST['reservation_id'])) {
    $reservation_id = $_POST['reservation_id'];

    // First, get the slot number of this reservation
    $stmt = $conn->prepare("SELECT slot_no FROM reservation WHERE reservation_id = ?");
    if (!$stmt) die("Prepare failed: " . $conn->error);

    $stmt->bind_param("i", $reservation_id);
    $stmt->execute();
    $stmt->bind_result($slot_no);
    $stmt->fetch();
    $stmt->close();

    if ($slot_no) {
        // Update reservation status to 'cancelled'
        $stmt = $conn->prepare("UPDATE reservation SET status = 'cancelled' WHERE reservation_id = ?");
        if (!$stmt) die("Prepare failed: " . $conn->error);
        $stmt->bind_param("i", $reservation_id);
        $stmt->execute();
        $stmt->close();

        // Update slot status to 'available'
        $stmt2 = $conn->prepare("UPDATE slot SET status = 'available' WHERE slot_no = ?");
        if (!$stmt2) die("Prepare failed: " . $conn->error);
        $stmt2->bind_param("i", $slot_no);
        $stmt2->execute();
        $stmt2->close();
    }
}

$conn->close();

// Redirect back to user's reservation page
header("Location: reservation.php");
exit();
?>
