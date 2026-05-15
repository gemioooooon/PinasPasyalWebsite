<?php 
include 'db.php'; 
// Security Check: Only admins allowed
if(!isset($_SESSION['role']) || $_SESSION['role'] !== 'admin') { 
    header("Location: index.php"); 
    exit(); 
}

// 1. Handle Deletion (Permanent removal from database)
if(isset($_GET['delete'])) {
    $id = mysqli_real_escape_string($conn, $_GET['delete']);
    mysqli_query($conn, "DELETE FROM bookings WHERE id=$id");
    header("Location: admin_dashboard.php?msg=deleted");
    exit();
}

// 2. Handle Confirmation (Updating status to Confirmed)
if(isset($_GET['confirm'])) {
    $id = mysqli_real_escape_string($conn, $_GET['confirm']);
    mysqli_query($conn, "UPDATE bookings SET status='Confirmed' WHERE id=$id");
    header("Location: admin_dashboard.php?msg=updated");
    exit();
}

// 3. Fetch All Bookings with Passenger Names
$result = mysqli_query($conn, "SELECT bookings.*, users.username 
                               FROM bookings 
                               JOIN users ON bookings.user_id = users.id 
                               ORDER BY booking_date DESC");
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Admin Control | Passenger Manifest</title>
    <link rel="stylesheet" href="style.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
</head>
<body style="background:#001530;">

    <nav class="navbar">
        <a href="#" class="logo">ADMIN<span>CONTROL</span></a>
        <ul class="nav-links">
            <li><a href="logout.php"><i class="fas fa-sign-out-alt"></i> Logout</a></li>
        </ul>
    </nav>

    <div id="deleteModal" class="modal-overlay">
        <div class="modal-box delete-confirm">
            <div class="modal-icon" style="color: #dc3545;"><i class="fas fa-exclamation-triangle"></i></div>
            <h2>Remove Record?</h2>
            <p>Are you sure you want to permanently delete this booking from the manifest?</p>
            <div style="display: flex; gap: 15px; justify-content: center;">
                <button onclick="closeDeleteModal()" class="btn-cancel">Go Back</button>
                <a id="confirmDeleteBtn" href="#" class="btn-confirm-delete">Delete Permanently</a>
            </div>
        </div>
    </div>

    <div style="padding: 120px 8% 50px;">
        <div style="display:flex; justify-content:space-between; align-items:center; margin-bottom:30px;">
            <h1 style="color:white;">Passenger Manifest</h1>
            
            <?php if(isset($_GET['msg'])): ?>
                <div id="successToast" class="toast-notification">
                    <i class="fas fa-check-circle"></i> Action Processed Successfully
                </div>
            <?php endif; ?>
        </div>

        <table class="admin-table">
            <thead>
                <tr>
                    <th>Passenger</th>
                    <th>Destination</th>
                    <th>Price</th>
                    <th>Date</th>
                    <th>Status & Notes</th>
                    <th>Actions</th>
                </tr>
            </thead>
            <tbody>
                <?php while($row = mysqli_fetch_assoc($result)): ?>
                <tr>
                    <td><?php echo htmlspecialchars($row['username']); ?></td>
                    <td><?php echo htmlspecialchars($row['destination']); ?></td>
                    <td>₱<?php echo number_format($row['price'], 2); ?></td>
                    <td><?php echo date('M d, Y', strtotime($row['booking_date'])); ?></td>
                    <td>
                        <span class="status-pill <?php echo strtolower($row['status']); ?>">
                            <?php echo $row['status']; ?>
                        </span>
                        <?php if($row['status'] == 'Cancelled' && !empty($row['cancellation_reason'])): ?>
                            <div style="color:#aaa; font-size:0.75rem; margin-top:5px; max-width:200px;">
                                <strong>Reason:</strong> <?php echo htmlspecialchars($row['cancellation_reason']); ?>
                            </div>
                        <?php endif; ?>
                    </td>
                    <td>
                        <div class="action-btns">
                            <?php if($row['status'] !== 'Confirmed'): ?>
                                <a href="admin_dashboard.php?confirm=<?php echo $row['id']; ?>" class="btn-edit" title="Confirm Flight">
                                    <i class="fas fa-check"></i>
                                </a>
                            <?php endif; ?>
                            
                            <button onclick="openDeleteModal(<?php echo $row['id']; ?>)" class="btn-delete" title="Delete Record">
                                <i class="fas fa-trash"></i>
                            </button>
                        </div>
                    </td>
                </tr>
                <?php endwhile; ?>
            </tbody>
        </table>
    </div>

    <script>
        // HANDLE CUSTOM DELETE MODAL
        function openDeleteModal(id) {
            const confirmBtn = document.getElementById('confirmDeleteBtn');
            confirmBtn.href = "admin_dashboard.php?delete=" + id;
            document.getElementById('deleteModal').style.display = 'flex';
        }

        function closeDeleteModal() {
            document.getElementById('deleteModal').style.display = 'none';
        }

        // AUTO-HIDE TOAST LOGIC
        window.onload = function() {
            const toast = document.getElementById('successToast');
            if(toast) {
                setTimeout(() => {
                    toast.style.opacity = '0';
                    toast.style.transform = 'translateY(-20px)';
                    toast.style.transition = '0.5s ease';
                    
                    setTimeout(() => {
                        toast.style.display = 'none';
                        // Clean URL to prevent re-popups
                        window.history.replaceState({}, document.title, "admin_dashboard.php");
                    }, 500);
                }, 3000); 
            }
        };
    </script>
</body>
</html>