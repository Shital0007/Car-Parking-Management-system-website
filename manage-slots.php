<?php
include('include/dbconnection.php');

if (isset($_POST['slot_no'])) {
    $slot_no = $_POST['slot_no'];

    // Get current status
    $stmt = $conn->prepare("SELECT status FROM slot WHERE slot_no = ?");
    $stmt->bind_param("i", $slot_no);
    $stmt->execute();
    $result = $stmt->get_result();
    $slot = $result->fetch_assoc();

    if ($slot) {
        $new_status = ($slot['status'] === 'available') ? 'booked' : 'available';

        // Update the slot status
        $update_stmt = $conn->prepare("UPDATE slot SET status = ? WHERE slot_no = ?");
        $update_stmt->bind_param("si", $new_status, $slot_no);
        $update_stmt->execute();
        $update_stmt->close();
    }

    $stmt->close();
}

$conn->close();

// Redirect back after status update
header("Location: manage-slot.php");
exit;
?>
