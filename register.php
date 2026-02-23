<?php
require "db.php";

if ($_SERVER["REQUEST_METHOD"] == "POST") {

    $fullname = mysqli_real_escape_string($conn, $_POST['fullname']);
    $email = mysqli_real_escape_string($conn, $_POST['email']);
    $password = $_POST['password'];
    $confirm_password = $_POST['confirm_password'];

    // 1. Check if email already exists
    $check = "SELECT * FROM user_credentials WHERE email='$email' LIMIT 1";
    $result = mysqli_query($conn, $check);

    if (mysqli_num_rows($result) > 0) {
        echo "<script>alert('This Email is already in use'); window.location.href='register.html';</script>";
        exit;
    }

    // 2. Insert user
    $sql = "INSERT INTO user_credentials(fullname, email, password)
            VALUES ('$fullname', '$email', '$password')";

    if (mysqli_query($conn, $sql)) {
        echo "<script>alert('Registration Successful!'); window.location.href='signin.html';</script>";
    } else {
        echo "<script>alert('Error while registering!'); window.location.href='register.html';</script>";
    }
}
?>
