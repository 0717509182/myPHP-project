<?php
session_start();
include 'connect.php';

if (isset($_POST['signIn'])) {
    $email    = $_POST['email'];
    $password = $_POST['password'];

    $sql = "SELECT * FROM users WHERE email='$email'";
    $result = $conn->query($sql);

    if ($result->num_rows > 0) {
        $row = $result->fetch_assoc();

        if (password_verify($password, $row['password'])) {
            $_SESSION['email'] = $row['email'];
            header("Location: final.php");
            exit();
        } else {
            echo "<p style='color:red;'>❌ Incorrect Password!</p>";
        }
    } else {
        echo "<p style='color:red;'>❌ Email Not Found!</p>";
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <title>Login</title>
  <style>
    body { font-family: Arial, sans-serif; background:#f5f5f5; }
    .form-box { width:300px; margin:100px auto; padding:20px; background:white; border-radius:8px; box-shadow:0 0 10px rgba(0,0,0,.1); }
    .form-box h2 { text-align:center; }
    .form-box input { width:100%; padding:10px; margin:8px 0; }
    .btn { background:#28a745; color:white; border:none; cursor:pointer; }
    .btn:hover { background:#1e7e34; }
    a { display:block; text-align:center; margin-top:10px; }
  </style>
</head>
<body>
  <div class="form-box">
    <h2>Login</h2>
    <form method="post" action="">
      <input type="email" name="email" placeholder="Email" required>
      <input type="password" name="password" placeholder="Password" required>
      <input type="submit" class="btn" value="Login" name="signIn">
    </form>
    <a href="register.php">Don't have an account? Register</a>
  </div>
</body>
</html>
