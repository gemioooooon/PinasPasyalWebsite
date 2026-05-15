<?php
include 'db.php';
if(isset($_POST['login'])){
    $user = $_POST['username'];
    $pass = $_POST['password'];
    $res = mysqli_query($conn, "SELECT * FROM users WHERE username='$user'");
    $row = mysqli_fetch_assoc($res);
    if($row && password_verify($pass, $row['password'])){
        $_SESSION['user_id'] = $row['id'];
        $_SESSION['role'] = $row['role'];
        header("Location: " . ($row['role'] == 'admin' ? "admin.php" : "dashboard.php"));
    } else {
        echo "<script>alert('Wrong username or password'); window.location='index.php#auth-section';</script>";
    }
}
?>