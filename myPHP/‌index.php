<?php
echo "Hello from PHP!";
?>
<!DOCTYPE html>

<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet" href="index.css">
</head>
<body>
    <div class="container">
        <div class="form active" id="login-form">
            <form action="submit" method="post">
                <h2>
                    <input type="email" name="Email" placeholder="Email" required><br>
                    <input type="password" name="Password" placeholder="Password" required>
                    <button type="submit" name="Login">Login</button>
                    <p>Don't have an account?<a href="#" onclick="showForm('Register-form')">Register</a></p>
                </h2>
            </form>

        </div>
    </div>

    <div class="form" id="Register-form">
            <form action="submit" method="post">
                <h2>
                    <input type="text" name="Full Name" placeholder="Name" required><br>
                    <input type="email" name="Email" placeholder="Email" required><br>
                    <input type="password" name="Password" placeholder="Password" required>
                    <button type="submit" name="Register">Register</button>
                    <p>Already have an account?<a href="#" onclick="showForm('login-form')">Login</a></p>
                </h2>
            </form>

        </div>
    <script src="index.js"></script>
</body>
</html>