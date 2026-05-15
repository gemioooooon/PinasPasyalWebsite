<?php include 'db.php'; ?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>PinasPasyal | Welcome</title>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
    <link rel="stylesheet" href="style.css">
    <style>
        /* Active Link Highlight */
        .nav-links li a.active-link {
            color: #FFD700 !important;
            border-bottom: 2px solid #FFD700;
            padding-bottom: 5px;
            text-shadow: 0 0 10px rgba(255, 215, 0, 0.5);
        }
        /* Ensure sections are hidden by default to prevent flashing */
        section { display: none; }
        section.active { display: flex; }
    </style>
</head>
<body>
    <div id="loader"><div class="spinner"></div></div>

    <header>
        <nav class="navbar">
            <a href="javascript:void(0)" onclick="showSection('home')" class="logo">PINAS<span>PASYAL</span></a>
            <ul class="nav-links">
                <li><a href="javascript:void(0)" id="nav-home" onclick="showSection('home')">Home</a></li>
                <li><a href="javascript:void(0)" id="nav-register" onclick="showSection('register')">Register</a></li>
                <li><a href="javascript:void(0)" id="nav-login" onclick="showSection('login')">Login</a></li>
            </ul>
        </nav>
    </header>

    <section id="home" class="hero active">
        <h1>Explore the <span style="color:#FFD700">Islands</span></h1>
        <p>A premium travel experience across the Philippines.</p>
        <a href="javascript:void(0)" onclick="showSection('register')" class="btn-hero">
            <span>Start Journey</span>
            <i class="fas fa-plane airplane-icon"></i>
        </a>
    </section>

    <section id="register" class="auth-section">
        <div class="auth-container">
            <h2>Registration</h2>
            <form class="booking-form" method="POST" action="auth.php">
                <input type="text" name="username" placeholder="Username" required>
                <input type="password" name="password" placeholder="Password" required>
                <select name="role">
                    <option value="user">Traveler</option>
                    <option value="admin">Administrator</option>
                </select>
                <button type="submit" name="register" class="btn-submit">Sign Up</button>
            </form>
        </div>
    </section>

    <section id="login" class="auth-section">
        <div class="auth-container">
            <?php if(isset($_GET['status']) && $_GET['status'] == 'registered'): ?>
                <div style="background:rgba(0,255,0,0.2); padding:10px; border-radius:5px; margin-bottom:15px; font-size:0.8rem; color: #fff; text-align: center;">
                    Account Created! Please Login.
                </div>
            <?php endif; ?>
            <h2>Login</h2>
            <form class="booking-form" method="POST" action="auth.php">
                <input type="text" name="username" placeholder="Username" required>
                <input type="password" name="password" placeholder="Password" required>
                <button type="submit" name="login" class="btn-submit">Confirm Departure</button>
            </form>
        </div>
    </section>

    <script>
        function showSection(sectionId) {
            // Hide all sections
            document.querySelectorAll('section').forEach(s => {
                s.classList.remove('active');
                s.style.display = 'none';
            });

            // Show target section
            const target = document.getElementById(sectionId);
            if (target) {
                target.classList.add('active');
                target.style.display = 'flex';
            }

            // Update active state in Nav
            document.querySelectorAll('.nav-links a').forEach(link => {
                link.classList.remove('active-link');
            });
            const activeNav = document.getElementById('nav-' + sectionId);
            if(activeNav) activeNav.classList.add('active-link');
        }

        window.onload = function() {
            // Check for registration status or hashes to set initial section
            if(window.location.hash === "#login" || window.location.search.includes('status=registered')) {
                showSection('login');
            } else if(window.location.hash === "#register") {
                showSection('register');
            } else {
                showSection('home');
            }
            
            // Hide loader if you have one
            const loader = document.getElementById('loader');
            if(loader) loader.style.display = 'none';
        }
    </script>
</body>
</html>