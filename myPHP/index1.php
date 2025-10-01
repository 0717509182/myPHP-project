
<!--session_start();

$errors = [
    'login' => $_SESSION['login_error']??'',
    'register' => $_SESSION['register_error']??''
];

$activeForm = $_SESSION['active_form']??'login';

session_unset();

function showError($error){
    return !empty($errors) ? "<p class= 'error-message'>$error</p>":'';
}

function isActiveForm($formName,$activeForm){
    return $formName===$activeForm ?'active':'';
}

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
        <div class="form-box <?= isActiveForm('login',$activeForm);?>" id="login-form">
            <form action="login_Register.php" method="post">
                <h2>Login</h2>
                <?= showError($errors['login']); ?>
                    <input type="email" name="Email" placeholder="Email" required><br>
                    <input type="password" name="Password" placeholder="Password" required>
                    <button type="submit" name="Login">Login</button>
                    <p>Don't have an account?<a href="#" onclick="showForm('Register-form')">Register</a></p>
                
            </form>

        </div>
    </div>

    <div class="form-box" <?= isActiveForm('register',$activeForm);?> id="register-form">
            <form action="login_Register.php" method="post">
                <h2>Register</h2>
                <?= showError($errors['register']); ?>
                    <input type="text" name="name" placeholder="Name" required><br>
                    <input type="email" name="email" placeholder="email" required><br>
                    <input type="password" name="Password" placeholder="Password" required>
                    <button type="submit" name="register">Register</button>
                    <p>Already have an account?<a href="#" onclick="showForm('login-form')">Login</a></p>
                
            </form>

        </div>
    <script src="index.js"></script>
</body>


</html>-->

<?php
/*session_start();

$errors = [
    'login' => $_SESSION['login_error'] ?? '',
    'register' => $_SESSION['register_error'] ?? ''
];

$activeForm = $_SESSION['active_form'] ?? 'login';

session_unset();

function showError($error) {
    return !empty($error) ? "<p class='error-message'>$error</p>" : '';
}

function isActiveForm($formName, $activeForm) {
    return $formName === $activeForm ? 'active' : '';
}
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
        <!-- Login Form -->
        <div class="form-box <?= isActiveForm('login-form',$activeForm);?>" id="login-form">
            <form action="login_Register.php" method="post">
                <h2>Login</h2>
                <?= showError($errors['login']); ?>
                <input type="email" name="Email" placeholder="Email" required><br>
                <input type="password" name="Password" placeholder="Password" required>
                <button type="submit" name="Login">Login</button>
                <p>Don't have an account? <a href="#" onclick="showForm('register-form')">login</a></p>
            </form>
        </div>

        <!-- Register Form -->
        <div class="form-box <?= isActiveForm('register-form',$activeForm);?>" id="register-form">
            <form action="login_Register.php" method="post">
                <h2>Register</h2>
                <?= showError($errors['register']); ?>
                <input type="text" name="name" placeholder="Name" required><br>
                <input type="email" name="email" placeholder="Email" required><br>
                <input type="password" name="Password" placeholder="Password" required>
                <button type="submit" name="register">Register</button>
                <p>Already have an account? <a href="#" onclick="showForm('login-form')">register</a></p>
            </form>
        </div>
    </div>
    <script src="index.js"></script>
</body>
</html>*/

//new


session_start();

$errors = [
    'login' => $_SESSION['login_error'] ?? '',
    'register' => $_SESSION['register_error'] ?? ''
];

$activeForm = $_SESSION['active_form'] ?? 'login';

// Clear errors after displaying them
unset($_SESSION['login_error'], $_SESSION['register_error'], $_SESSION['active_form']);

function showError($error) {
    return !empty($error) ? "<p class='error-message'>$error</p>" : '';
}

function isActiveForm($formName, $activeForm) {
    return $formName === $activeForm ? 'active' : '';
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login & Register</title>
    <link rel="stylesheet" href="index.css">
</head>
<body>
    <div class="container">
        <!-- Login Form -->
        <div class="form-box <?= isActiveForm('login', $activeForm); ?>" id="login-form">
            <form action="login_Register.php" method="post">
                <h2>Login</h2>
                <?= showError($errors['login']); ?>
                <input type="email" name="Email" placeholder="Email" required>
                <input type="password" name="Password" placeholder="Password" required>
                <button type="submit" name="Login">Login</button>
                <p>Don't have an account? <a href="#" onclick="showForm('register-form')">Register</a></p>
            </form>
        </div>

        <!-- Register Form -->
        <div class="form-box <?= isActiveForm('register', $activeForm); ?>" id="register-form">
            <form action="login_Register.php" method="post">
                <h2>Register</h2>
                <?= showError($errors['register']); ?>
                <input type="text" name="name" placeholder="Name" required>
                <input type="email" name="email" placeholder="Email" required>
                <input type="password" name="Password" placeholder="Password" required>
                <button type="submit" name="register">Register</button>
                <p>Already have an account? <a href="#" onclick="showForm('login-form')">Login</a></p>
            </form>
        </div>
    </div>
    <script src="index.js"></script>
</body>
</html>
