<?php
include 'db.php';

if(isset($_POST['select_flight'])) {
    $user_id = $_SESSION['user_id'];
    $destination = mysqli_real_escape_string($conn, $_POST['destination']);
    $price = $_POST['price'];

    $query = "INSERT INTO bookings (user_id, destination, price, status) 
              VALUES ('$user_id', '$destination', '$price', 'Confirmed')";

    if(mysqli_query($conn, $query)) {
        // Redirect back with the destination name in the URL
        header("Location: dashboard.php?booked=" . urlencode($destination));
        exit();
    } else {
        echo "Error: " . mysqli_error($conn);
    }
}
?>