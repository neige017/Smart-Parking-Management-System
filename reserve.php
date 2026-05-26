<?php
include "config.php";

if ($_SERVER["REQUEST_METHOD"] == "POST") {

    $user_id = $_POST['user_id'];
    $slot_id = $_POST['slot_id'];

    // check if slot is available
    $check = "SELECT * FROM parking_slots WHERE id='$slot_id' AND status='Available'";
    $result = $conn->query($check);

    if ($result->num_rows > 0) {

        // reserve slot
        $update = "UPDATE parking_slots SET status='Reserved' WHERE id='$slot_id'";
        $conn->query($update);

        // save reservation
        $insert = "INSERT INTO reservations (user_id, slot_id)
                   VALUES ('$user_id', '$slot_id')";
        $conn->query($insert);

        echo "Reservation successful";

    } else {
        echo "Slot not available";
    }
}
?>