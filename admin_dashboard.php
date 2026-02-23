<?php
session_start();
if (!isset($_SESSION['email']) || $_SESSION['email'] !== 'admin@gmail.com') {
    echo "<script>alert('Access Denied!'); window.location.href='signin.html';</script>";
    exit();
}

require "db.php";
?>

<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Admin Dashboard</title>
<link rel="stylesheet" href="style.css"> <!-- Use your previous CSS or adapt it -->
<style>
body { font-family: Arial,sans-serif; background:#111; color:white; margin:0; padding:0;}
header { background: linear-gradient(90deg,#ff0000,#550000); padding:20px; text-align:center;}
table { width:90%; margin:auto; border-collapse: collapse; margin-top:30px;}
th, td { padding:12px; border:1px solid #ff0000; text-align:center;}
th { background:#ff0000; color:#fff;}
a { color:#ff1a1a; text-decoration:none; font-weight:bold;}
a:hover { text-decoration:underline;}
button { padding:6px 12px; background:#ff0000; color:white; border:none; cursor:pointer; border-radius:6px;}
button:hover { background:#b30000; }
.logout { position:absolute; top:20px; right:20px; padding:10px 15px; background:#000; color:white; border:2px solid #ff0000; border-radius:8px; text-decoration:none;}
.logout:hover { background:#111;}
</style>
</head>
<body>

<header>
<h1>Admin Dashboard</h1>
<a href="logout.php" class="logout">Logout</a>
</header>

<h2 style="text-align:center; margin-top:20px;">Registered Users</h2>

<table>
<tr>
<th>ID</th>
<th>Full Name</th>
<th>Email</th>
<th>Action</th>
</tr>

<?php
$sql = "SELECT * FROM user_credentials";
$result = mysqli_query($conn, $sql);

while($row = mysqli_fetch_assoc($result)) {
    echo "<tr>";
    echo "<td>{$row['id']}</td>";
    echo "<td>{$row['fullname']}</td>";
    echo "<td>{$row['email']}</td>";
    echo "<td>
            <a href='update_user.php?id={$row['id']}'>Edit</a> | 
            <a href='delete_user.php?id={$row['id']}' onclick='return confirm(\"Are you sure?\")'>Delete</a>
          </td>";
    echo "</tr>";
}
?>

</table>

</body>
</html>
