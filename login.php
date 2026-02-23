<?php
require "db.php";

if ($_SERVER["REQUEST_METHOD"] == "POST") {

    $email = mysqli_real_escape_string($conn, $_POST['email']);
    $password = $_POST['password'];

    // Fetch user
    $sql = "SELECT * FROM user_credentials WHERE email='$email' LIMIT 1";
    $result = mysqli_query($conn, $sql);

    if (mysqli_num_rows($result) == 1) {
        $row = mysqli_fetch_assoc($result);

        if ($password === $row['password']) {
            session_start();
            $_SESSION['user'] = $row['fullname'];
            $_SESSION['email'] = $row['email'];

            // Check for admin
            if ($email === "admin@gmail.com") {
                echo "<script>alert('Welcome Admin!'); window.location.href='admin_dashboard.php';</script>";
            } else {
                echo "<script>alert('Login Successful!'); window.location.href='home.html';</script>";
            }

        } else {
            echo "<script>alert('Incorrect Password!'); window.location.href='signin.html';</script>";
        }
    } else {
        echo "<script>alert('Email not found!'); window.location.href='signin.html';</script>";
    }
}
?>
