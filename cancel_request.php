<?php include 'db.php'; 
$booking_id = $_GET['id'];
?>
<link rel="stylesheet" href="style.css">
<div class="card" style="max-width:500px; margin: 100px auto;">
    <h2>Cancel Appointment</h2>
    <form method="POST">
        <p>Why do you want to cancel your trip to this destination?</p>
        <textarea name="reason" rows="4" style="width:100%; border-radius:10px; padding:10px;" placeholder="Enter your reason here..." required></textarea><br><br>
        <button type="submit" name="submit_cancel" class="btn" style="background: #e84118; color:white;">Submit Cancellation</button>
        <a href="dashboard.php" class="btn">Go Back</a>
    </form>
</div>

<?php
if(isset($_POST['submit_cancel'])){
    $reason = mysqli_real_escape_string($conn, $_POST['reason']);
    mysqli_query($conn, "UPDATE bookings SET status='Cancelled', cancel_reason='$reason' WHERE id='$booking_id'");
    header("Location: dashboard.php");
}
?>