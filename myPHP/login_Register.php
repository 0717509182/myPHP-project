
<?php
/*session_start();
require_once 'config.php';

// REGISTER
  if (isset($_POST['register'])) {
    $name = $_POST['name'];
    $email = $_POST['email'];
    $password = password_hash($_POST['Password'], PASSWORD_DEFAULT);
    $role = "user"; 

    $checkEmail = $conn->query("SELECT email FROM users WHERE email = '$email'");
    if ($checkEmail->num_rows > 0) {
        $_SESSION['register_error'] = 'Email already registered';
        $_SESSION['active_form'] = 'register';
    } else {
        $conn->query("INSERT INTO users(name,email,password,role) VALUES('$name','$email','$password','$role')");
    }
    header("Location:index1.php");
    exit();
}

if (isset($_POST['register'])) {
    $name = $_POST['name'];
    $email = $_POST['email'];
    $password = password_hash($_POST['Password'], PASSWORD_DEFAULT);
    $role = "user"; 


    $stmt = $conn->prepare("SELECT email FROM users WHERE email = ?");
    $stmt->bind_param("s", $email);
    $stmt->execute();
    $stmt->store_result();

    if ($stmt->num_rows > 0) {
        $_SESSION['register_error'] = 'Email already registered';
        $_SESSION['active_form'] = 'register';
    } else {
        
        $stmt = $conn->prepare("INSERT INTO users(name, email, password, role) VALUES (?, ?, ?, ?)");
        $stmt->bind_param("ssss", $name, $email, $password, $role);
        $stmt->execute();
    }

    $stmt->close();
    header("Location:index1.php");
    exit();
}

// LOGIN
if (isset($_POST["Login"])) {
    $email = $_POST['Email'];
    $password = $_POST['Password'];

    $result = $conn->query("SELECT * FROM users WHERE email = '$email'");
    if ($result->num_rows > 0) {
        $user = $result->fetch_assoc();
        if (password_verify($password, $user["password"])) {
            $_SESSION["name"] = $user["name"];
            $_SESSION["email"] = $user["email"];    

            if ($user["role"] === "admin") {
                header("Location:admin_page.php");
            } else {    
                header("Location:user_page.php");
            }
            exit();
        }
    }
    $_SESSION['login_error'] = 'Incorrect email or password';
    $_SESSION['active_form'] = 'login';
    header("Location:index1.php");
    exit();
}*/




session_start();
require_once 'config.php';

// REGISTER
if (isset($_POST['register'])) {
    $name = trim($_POST['name']);
    $email = trim($_POST['email']);
    $password = $_POST['Password'];
    $role = "user";

    // Validate input
    if (empty($name) || empty($email) || empty($password)) {
        $_SESSION['register_error'] = 'All fields are required';
        $_SESSION['active_form'] = 'register';
        header("Location: index1.php");
        exit();
    }

    // Validate email format
    if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        $_SESSION['register_error'] = 'Invalid email format';
        $_SESSION['active_form'] = 'register';
        header("Location: index1.php");
        exit();
    }

    // Check if email already exists using prepared statement
    $stmt = $conn->prepare("SELECT email FROM users WHERE email = ?");
    $stmt->bind_param("s", $email);
    $stmt->execute();
    $stmt->store_result();

    if ($stmt->num_rows > 0) {
        $_SESSION['register_error'] = 'Email already registered';
        $_SESSION['active_form'] = 'register';
        $stmt->close();
        header("Location: index1.php");
        exit();
    }

    $stmt->close();

    // Hash password and insert new user
    $hashedPassword = password_hash($password, PASSWORD_DEFAULT);
    $stmt = $conn->prepare("INSERT INTO users (name, email, password, role) VALUES (?, ?, ?, ?)");
    $stmt->bind_param("ssss", $name, $email, $hashedPassword, $role);

    if ($stmt->execute()) {
        $_SESSION['login_error'] = 'Registration successful! Please login.';
        $_SESSION['active_form'] = 'login';
    } else {
        $_SESSION['register_error'] = 'Registration failed. Please try again.';
        $_SESSION['active_form'] = 'register';
    }

    $stmt->close();
    header("Location: index1.php");
    exit();
}

// LOGIN
if (isset($_POST['Login'])) {
    $email = trim($_POST['Email']);
    $password = $_POST['Password'];

    // Validate input
    if (empty($email) || empty($password)) {
        $_SESSION['login_error'] = 'Email and password are required';
        $_SESSION['active_form'] = 'login';
        header("Location: index1.php");
        exit();
    }

    // Use prepared statement to prevent SQL injection
    $stmt = $conn->prepare("SELECT * FROM users WHERE email = ?");
    $stmt->bind_param("s", $email);
    $stmt->execute();
    $result = $stmt->get_result();

    if ($result->num_rows > 0) {
        $user = $result->fetch_assoc();
        
        if (password_verify($password, $user['password'])) {
            // Login successful
            $_SESSION['user_id'] = $user['id'];
            $_SESSION['name'] = $user['name'];
            $_SESSION['email'] = $user['email'];
            $_SESSION['role'] = $user['role'];

            // Redirect based on role
            if ($user['role'] === 'admin') {
                header("Location: admin_page.php");
            } else {
                header("Location: user_page.php");
            }
            exit();
        }
    }

    // Login failed
    $_SESSION['login_error'] = 'Incorrect email or password';
    $_SESSION['active_form'] = 'login';
    $stmt->close();
    header("Location: index1.php");
    exit();
}

// If accessed directly without POST data, redirect to index
header("Location: index1.php");
exit();
?>


?>


