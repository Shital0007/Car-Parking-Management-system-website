<?php
include('include/dbconnection.php');

if (isset($_POST['book'])) {
    $slot_no    = $_POST['slot_no'];
    $email      = $_POST['email'];
    $vehicle_no = $_POST['plateno'];
    $model      = $_POST['model'];
    $intime     = $_POST['in_time'];
    $outtime    = $_POST['out_time'];

    $stmt = $conn->prepare("INSERT INTO reservation(slot_no, email, vehicle_no, vehicle_model, in_time, out_time, status) 
        VALUES (?, ?, ?, ?, ?, ?, 'booked')");

    if(!$stmt) die("Prepare failed: " .$conn->error);

    $stmt->bind_param("isssss", $slot_no, $email, $vehicle_no, $model, $intime, $outtime);

    if ($stmt->execute()) {
        // Update slot status
        $conn->query("UPDATE slot SET status='booked' WHERE slot_no=$slot_no");

        // Stylish alert using SweetAlert2
        echo "
        <html>
        <head>
        <script src='https://cdn.jsdelivr.net/npm/sweetalert2@11'></script>
        </head>
        <body>
        <script>
            Swal.fire({
                title: 'Booking Successful!',
                text: 'Your Slot $slot_no has been booked.',
                icon: 'success',
                confirmButtonText: 'OK',
                timer: 5000
            }).then((result) => {
                window.location.href='available.php';
            });
        </script>
        </body>
        </html>";
        exit;
    } else {
        echo "Error: " . $stmt->error;
    }

    $stmt->close();
    $conn->close();
}
?>
