<?php
include 'rconnect.php';

if (isset($_POST['signUp'])) {
    $first_name = $_POST['fName'];
    $last_name  = $_POST['lName'];
    $email      = $_POST['email'];
    $password   = $_POST['password'];

    // hash password
    $hashedPassword = password_hash($password, PASSWORD_DEFAULT);

    // check duplicate email
    $checkEmail = "SELECT * FROM users WHERE email='$email'";
    $result = $conn->query($checkEmail);

    if ($result->num_rows > 0) {
        echo "<p style='color:red;'>❌ Email Already Exists!</p>";
    } else {
        $insert = "INSERT INTO users (first_name, last_name, email, password) 
                   VALUES ('$first_name','$last_name','$email','$hashedPassword')";
        if ($conn->query($insert) === TRUE) {
            header("Location: login.php");
            exit();
        } else {
            echo "Error: " . $conn->error;
        }
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <title>Register</title>
  <style>
    body { font-family: Arial, sans-serif; background:#f5f5f5; }
    .form-box { width:300px; margin:100px auto; padding:20px; background:white; border-radius:8px; box-shadow:0 0 10px rgba(0,0,0,.1); }
    .form-box h2 { text-align:center; }
    .form-box input { width:100%; padding:10px; margin:8px 0; }
    .btn { background:#007bff; color:white; border:none; cursor:pointer; }
    .btn:hover { background:#0056b3; }
    a { display:block; text-align:center; margin-top:10px; }
  </style>
</head>
<body>
  <div class="form-box">
    <h2>Register</h2>
    <form method="post" action="">
      <input type="text" name="fName" placeholder="First Name" required>
      <input type="text" name="lName" placeholder="Last Name" required>
      <input type="email" name="email" placeholder="Email" required>
      <input type="password" name="password" placeholder="Password" required>
      <input type="submit" class="btn" value="Sign Up" name="signUp">
    </form>
    <a href="login.php">Already have an account? Login</a>
  </div>
</body>
</html>
