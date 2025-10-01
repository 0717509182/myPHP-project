<?php
session_start();
include 'connect.php';

if (!isset($_SESSION['email'])) {
    header("Location: login.php");
    exit();
}

$email = $_SESSION['email'];
$query = mysqli_query($conn, "SELECT * FROM users WHERE email='$email'");
$row   = mysqli_fetch_assoc($query);
?>

<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <title>Home</title>

</head>
<body>
  <h2>Welcome, <?php echo $row['first_name'] . " " . $row['last_name']; ?> 👋</h2>
  <a href="findex.php">HOME</a>
</body>
</html>
