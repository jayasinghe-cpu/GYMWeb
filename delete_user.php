<?php
session_start();
if (!isset($_SESSION['email']) || $_SESSION['email'] !== 'admin@gmail.com') {
    echo "<script>alert('Access Denied!'); window.location.href='signin.html';</script>";
    exit();
}

require "db.php";

if (isset($_GET['id'])) {
    $id = intval($_GET['id']);
    mysqli_query($conn, "DELETE FROM user_credentials WHERE id=$id");
    echo "<script>alert('User Deleted'); window.location.href='admin_dashboard.php';</script>";
}
?>
