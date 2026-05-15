<?php
include 'db.php';
if(isset($_POST['register'])){
    $user = $_POST['username'];
    $pass = password_hash($_POST['password'], PASSWORD_DEFAULT);
    $role = $_POST['role'];
    mysqli_query($conn, "INSERT INTO users (username, password, role) VALUES ('$user', '$pass', '$role')");
    echo "<script>alert('Account created! Please login.'); window.location='index.php#auth-section';</script>";
}
?>