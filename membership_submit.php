<?php
session_start();
require "db.php";

// Must be logged in to register a membership
if (!isset($_SESSION['user'])) {
    echo "<script>alert('You must log in first!'); window.location.href='signin.html';</script>";
    exit;
}

// Get logged-in user's name
$fullname = $_SESSION['user'];

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    
    $age = intval($_POST['age']);
    $sex = $_POST['sex'];
    $weight = floatval($_POST['weight']);
    $height = floatval($_POST['height']);
    $plan = $_POST['selected_plan'];


    // OPTIONAL: Check if this user already registered
    $check = "SELECT * FROM member_info WHERE fullname='$fullname' LIMIT 1";
    $result = mysqli_query($conn, $check);

    if (mysqli_num_rows($result) > 0) {
        echo "<script>alert('You already have a membership registered!'); window.location.href='membership.html';</script>";
        exit;
    }

    // Insert new membership
    $sql = "INSERT INTO member_info(fullname, age, sex, weight, height, plan)
            VALUES ('$fullname', '$age', '$sex', '$weight', '$height', '$plan')";

    if (mysqli_query($conn, $sql)) {
        echo "<script>
                alert('Membership Registration Successful!');
                window.location.href='home.html';
              </script>";
    } else {
        echo "<script>alert('Database error!'); window.location.href='membership.html';</script>";
    }
}
?>
