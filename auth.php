<?php
include 'db.php';

// --- REGISTRATION LOGIC ---
if(isset($_POST['register'])) {
    $u = mysqli_real_escape_string($conn, $_POST['username']);
    $p = password_hash($_POST['password'], PASSWORD_DEFAULT);
    $r = $_POST['role'];
    
    $query = "INSERT INTO users (username, password, role) VALUES ('$u', '$p', '$r')";
    
    if(mysqli_query($conn, $query)) {
        // Redirect to index but add a 'section' trigger in the URL
        header("Location: index.php?status=registered#login");
        exit();
    }
}

// --- LOGIN LOGIC ---
if(isset($_POST['login'])) {
    $u = mysqli_real_escape_string($conn, $_POST['username']);
    $p = $_POST['password'];
    
    $res = mysqli_query($conn, "SELECT * FROM users WHERE username='$u'");
    $row = mysqli_fetch_assoc($res);
    
    if($row && password_verify($p, $row['password'])) {
        $_SESSION['user_id'] = $row['id'];
        $_SESSION['role'] = $row['role'];
        $_SESSION['username'] = $row['username'];

        // ROUTING FIX: Check role before redirecting
        if($row['role'] == 'admin') {
            header("Location: admin_dashboard.php");
        } else {
            header("Location: dashboard.php");
        }
        exit();
    } else {
        header("Location: index.php?status=error#login");
        exit();
    }
}
?>