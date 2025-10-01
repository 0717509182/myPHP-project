<?php

session_start();
include("CONNECT.php");

?>


<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>HOME PAGE</title>
</head>
<body>

<div style="text-align:center;padding:15%;">
    <p style="font-style:50px; font-weght:bold;">hello <?php
    if(isset($_SESSION["email"])){
        $email = $_SESSION["email"];
        $query=mysqli_query($conn,"SELECT users.*FROM 'users' WHERE users.email='$email'");
        while($row=mysqli_fetch_array($query)){
            echo $row["first_name"]."".$row["last_name"];
        }
    }

            ?>
    
    </p>
</div>
    
</body>
</html>