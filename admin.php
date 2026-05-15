<?php include 'db.php'; 
// Security: Check if user is admin
if(!isset($_SESSION['role']) || $_SESSION['role'] != 'admin') {
    header("Location: index.php");
}
?>
<!DOCTYPE html>
<html>
<head>
    <title>Admin Panel - PinasPasyal</title>
    <link rel="stylesheet" href="style.css">
    <style>
        table { width: 100%; background: white; border-radius: 10px; overflow: hidden; border-collapse: collapse; }
        th, td { padding: 15px; text-align: left; border-bottom: 1px solid #ddd; }
        th { background-color: var(--primary); color: white; }
        .reason-text { font-style: italic; color: #666; font-size: 0.9rem; }
    </style>
</head>
<body>

<div class="navbar">
    <h2 style="color: var(--primary); margin:0;">PinasPasyal Admin</h2>
    <a href="logout.php" style="color: var(--dark); text-decoration:none;">Logout</a>
</div>

<div class="container">
    <h2 style="color: white;">Manage Travel Bookings</h2>
    
    <table>
        <tr>
            <th>Traveler ID</th>
            <th>Destination</th>
            <th>Travel Date</th>
            <th>Status</th>
            <th>Cancellation Reason</th>
            <th>Action</th>
        </tr>
        <?php
        $res = mysqli_query($conn, "SELECT * FROM bookings ORDER BY id DESC");
        while($row = mysqli_fetch_assoc($res)) {
            $statusColor = ($row['status'] == 'Confirmed') ? '#4cd137' : (($row['status'] == 'Cancelled') ? '#e84118' : '#fbc531');
            
            echo "<tr>
                <td>User #{$row['user_id']}</td>
                <td><strong>{$row['destination']}</strong></td>
                <td>{$row['travel_date']}</td>
                <td><span class='status-badge' style='background:$statusColor; color:white;'>{$row['status']}</span></td>
                <td class='reason-text'>" . ($row['cancel_reason'] ? $row['cancel_reason'] : 'N/A') . "</td>
                <td>";
                
            if($row['status'] == 'Pending') {
                echo "<a href='update_status.php?id={$row['id']}&status=Confirmed' class='btn' style='background:var(--accent); color:white; padding:5px 10px;'>Confirm</a>";
            }
            
            echo "</td></tr>";
        }
        ?>
    </table>
</div>
</body>
</html>