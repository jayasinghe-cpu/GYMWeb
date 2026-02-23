<?php
session_start();
if (!isset($_SESSION['email']) || $_SESSION['email'] !== 'admin@gmail.com') {
    echo "<script>alert('Access Denied!'); window.location.href='signin.html';</script>";
    exit();
}

require "db.php";

if (isset($_GET['id'])) {
    $id = intval($_GET['id']);
    $res = mysqli_query($conn, "SELECT * FROM user_credentials WHERE id=$id");
    $user = mysqli_fetch_assoc($res);
}

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $fullname = mysqli_real_escape_string($conn, $_POST['fullname']);
    $email = mysqli_real_escape_string($conn, $_POST['email']);
    mysqli_query($conn, "UPDATE user_credentials SET fullname='$fullname', email='$email' WHERE id=$id");
    echo "<script>alert('User Updated'); window.location.href='admin_dashboard.php';</script>";
}

?>

<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Edit User</title>
<style>
body { background:#111; color:white; font-family:Arial,sans-serif; }
.container { width:400px; margin:auto; padding:50px; background:rgba(0,0,0,0.8); border-radius:15px; margin-top:50px;}
input { width:100%; padding:12px; margin:12px 0; border-radius:8px; border:1px solid #ff0000; background:#222; color:white;}
button { width:100%; padding:12px; background:#ff0000; border:none; border-radius:8px; color:white; font-weight:bold; cursor:pointer;}
button:hover { background:#b30000;}
</style>
</head>
<body>

<div class="container">
<h2>Edit User</h2>
<form method="POST">
    <input type="text" name="fullname" value="<?php echo $user['fullname']; ?>" required>
    <input type="email" name="email" value="<?php echo $user['email']; ?>" required>
    <button type="submit">Update</button>
</form>
</div>

</body>
</html>
