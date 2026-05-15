<?php 
include 'db.php'; 
if(!isset($_SESSION['user_id'])) { header("Location: index.php"); exit(); }

$user_id = $_SESSION['user_id'];

// NEW: Fetch user's name for the personalized greeting
$user_query = mysqli_query($conn, "SELECT username FROM users WHERE id = '$user_id'");
$user_data = mysqli_fetch_assoc($user_query);
$display_name = $user_data['username']; // Change 'username' to 'full_name' if that is your column name

// Handle Cancellation Logic
if(isset($_POST['cancel_booking'])) {
    $booking_id = mysqli_real_escape_string($conn, $_POST['booking_id']);
    $reason = mysqli_real_escape_string($conn, $_POST['reason']);
    
    $sql = "UPDATE bookings SET status='Cancelled', cancellation_reason='$reason' WHERE id='$booking_id' AND user_id='$user_id'";
    mysqli_query($conn, $sql);
    header("Location: dashboard.php?msg=cancelled#trips");
    exit();
}

// Fetch User's Personal Bookings
$my_bookings = mysqli_query($conn, "SELECT * FROM bookings WHERE user_id='$user_id' ORDER BY booking_date DESC");
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Traveler Dashboard | PinasPasyal</title>
    <link rel="stylesheet" href="style.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
    <style>
        .tab-content { display: none; width: 100%; min-height: 80vh; }
        .active-tab { display: block; animation: fadeIn 0.5s ease; }
        
        /* HIGHLIGHT STYLING */
        .nav-links a.active-link { color: #FFD700 !important; font-weight: bold; border-bottom: 2px solid #FFD700; }

        .destination-grid {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(300px, 1fr));
            gap: 30px;
            padding: 20px 8%;
        }

        /* MODAL STYLES */
        .modal-overlay {
            display: none; position: fixed; top: 0; left: 0; width: 100%; height: 100%;
            background: rgba(0,0,0,0.85); z-index: 1000; justify-content: center; align-items: center;
        }
        .modal-box {
            background: #001f3f; border: 2px solid #FFD700; padding: 30px; border-radius: 15px;
            width: 400px; text-align: center; color: white; box-shadow: 0 0 20px rgba(255, 215, 0, 0.2);
        }
        .agreement-box {
            background: rgba(255,255,255,0.05); padding: 15px; border-radius: 8px; 
            margin: 20px 0; font-size: 0.9rem; text-align: left; border-left: 4px solid #FFD700;
        }
        .btn-confirm { background: #FFD700; color: #001530; border: none; padding: 10px 20px; border-radius: 5px; font-weight: bold; cursor: pointer; width: 100%; }
        .btn-confirm:disabled { background: #555; cursor: not-allowed; }
        
        @keyframes fadeIn { from { opacity: 0; } to { opacity: 1; } }
    </style>
</head>
<body style="background: #001530;">

    <nav class="navbar">
        <a href="#" class="logo">PINAS<span>PASYAL</span></a>
        <ul class="nav-links">
            <li><a href="javascript:void(0)" onclick="showTab('book')" id="nav-book" class="active-link">BOOK FLIGHT</a></li>
            <li><a href="javascript:void(0)" onclick="showTab('trips')" id="nav-trips">MY TRIPS</a></li>
            <li><a href="logout.php" style="color: #FFD700;"><i class="fas fa-sign-out-alt"></i> LOGOUT</a></li>
        </ul>
    </nav>

    <div id="bookModal" class="modal-overlay">
        <div class="modal-box">
            <h2 style="color:#FFD700;"><i class="fas fa-plane-departure"></i> Confirm Booking</h2>
            <p id="book_text" style="margin-top:10px;"></p>
            
            <div class="agreement-box">
                <input type="checkbox" id="pay_agreement" onchange="toggleBookBtn()">
                <label for="pay_agreement"> I agree to pay the total amount during <b>face-to-face confirmation</b> of the flight.</label>
            </div>

            <form action="process_booking.php" method="POST">
                <input type="hidden" name="destination" id="modal_dest">
                <input type="hidden" name="price" id="modal_price">
                <div style="display:flex; gap:10px;">
                    <button type="button" onclick="closeBookModal()" class="btn-cancel" style="flex:1; background:#333; color:white; border:none; border-radius:5px; cursor:pointer;">Back</button>
                    <button type="submit" name="select_flight" id="final_book_btn" class="btn-confirm" style="flex:1;" disabled>Confirm</button>
                </div>
            </form>
        </div>
    </div>

    <div id="cancelModal" class="modal-overlay">
        <div class="modal-box">
            <h2 style="color:#ff4d4d;"><i class="fas fa-times-circle"></i> Cancel Journey?</h2>
            <form action="dashboard.php" method="POST">
                <input type="hidden" name="booking_id" id="cancel_id">
                <textarea name="reason" required placeholder="Reason for cancellation..." style="width:100%; height:80px; margin:15px 0; padding:10px; border-radius:5px;"></textarea>
                <div style="display:flex; gap:10px;">
                    <button type="button" onclick="closeCancelModal()" style="flex:1; background:#333; color:white; border:none; border-radius:5px; padding:10px;">No</button>
                    <button type="submit" name="cancel_booking" style="flex:1; background:#ff4d4d; color:white; border:none; border-radius:5px; padding:10px;">Cancel Flight</button>
                </div>
            </form>
        </div>
    </div>

    <div id="tab-book" class="tab-content active-tab" style="padding-top: 120px;">
        <div class="dashboard-header" style="color: white; text-align: center; margin-bottom:40px;">
            <h1>Welcome, <?php echo htmlspecialchars($display_name); ?></h1>
            <p>Your journey begins here. Select your destination.</p>
        </div>
        
        <div class="destination-grid">
            <?php
            $destinations = [
                ['name' => 'Boracay, Aklan', 'price' => 4500, 'img' => 'boracay.png', 'desc' => 'Relax on the world-famous powdery white sands.'],
                ['name' => 'El Nido, Palawan', 'price' => 6200, 'img' => 'elnido.png', 'desc' => 'Crystal clear lagoons and limestone cliffs.'],
                ['name' => 'Siargao, Surigao', 'price' => 5800, 'img' => 'siargao.png', 'desc' => 'The surfing capital with breathtaking views.'],
                ['name' => 'Cebu City, Cebu', 'price' => 3800, 'img' => 'cebu.png', 'desc' => 'Experience the Queen City of the South.'],
                ['name' => 'Chocolate Hills, Bohol', 'price' => 4200, 'img' => 'bohol.png', 'desc' => 'Visit the unique geological formations.'],
                ['name' => 'Basco, Batanes', 'price' => 8500, 'img' => 'batanes.png', 'desc' => 'The breathtaking Northern tip of the country.']
            ];

            foreach($destinations as $dest): ?>
            <div class="dest-card">
                <div class="dest-img" style="background-image: url('img/<?php echo $dest['img']; ?>');">
                    <div class="price-tag">₱<?php echo number_format($dest['price']); ?></div>
                </div>
                <div class="dest-info">
                    <h3><?php echo $dest['name']; ?></h3>
                    <p><?php echo $dest['desc']; ?></p>
                    <button type="button" class="btn-select" 
                            onclick="openBookModal('<?php echo $dest['name']; ?>', '<?php echo $dest['price']; ?>')">
                        Select Flight
                    </button>
                </div>
            </div>
            <?php endforeach; ?>
        </div>
    </div>

    <div id="tab-trips" class="tab-content" style="padding: 120px 8% 50px;">
        <h1 style="color:white; margin-bottom:30px;">My Booked Flights</h1>
        <?php if(mysqli_num_rows($my_bookings) > 0): ?>
        <table class="admin-table">
            <thead>
                <tr><th>Destination</th><th>Price</th><th>Date</th><th>Status</th><th>Action</th></tr>
            </thead>
            <tbody>
                <?php while($row = mysqli_fetch_assoc($my_bookings)): ?>
                <tr>
                    <td><?php echo $row['destination']; ?></td>
                    <td>₱<?php echo number_format($row['price'], 2); ?></td>
                    <td><?php echo date('M d, Y', strtotime($row['booking_date'])); ?></td>
                    <td><span class="status-pill <?php echo strtolower($row['status']); ?>"><?php echo $row['status']; ?></span></td>
                    <td>
                        <?php if($row['status'] == 'Confirmed'): ?>
                        <button onclick="openCancelModal(<?php echo $row['id']; ?>)" style="background:none; border:none; color:#ff4d4d; cursor:pointer;">Cancel</button>
                        <?php endif; ?>
                    </td>
                </tr>
                <?php endwhile; ?>
            </tbody>
        </table>
        <?php else: ?>
            <p style="color:gray;">No flights found.</p>
        <?php endif; ?>
    </div>

    <script>
        function openBookModal(name, price) {
            document.getElementById('modal_dest').value = name;
            document.getElementById('modal_price').value = price;
            document.getElementById('book_text').innerHTML = `Are you sure you want to book a flight to <b>${name}</b> for <b>₱${price}</b>?`;
            document.getElementById('bookModal').style.display = 'flex';
        }

        function closeBookModal() {
            document.getElementById('bookModal').style.display = 'none';
            document.getElementById('pay_agreement').checked = false;
            toggleBookBtn();
        }

        function toggleBookBtn() {
            document.getElementById('final_book_btn').disabled = !document.getElementById('pay_agreement').checked;
        }

        function showTab(tabName) {
            document.querySelectorAll('.tab-content').forEach(t => t.style.display = 'none');
            document.getElementById('tab-' + tabName).style.display = 'block';
            document.querySelectorAll('.nav-links a').forEach(a => a.classList.remove('active-link'));
            document.getElementById('nav-' + tabName).classList.add('active-link');
        }

        function openCancelModal(id) {
            document.getElementById('cancel_id').value = id;
            document.getElementById('cancelModal').style.display = 'flex';
        }

        function closeCancelModal() {
            document.getElementById('cancelModal').style.display = 'none';
        }
    </script>
</body>
</html>