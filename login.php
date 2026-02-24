<?php
session_start();

include "./sanitize.php";
include "./validate.php";

//test validation methods
//var_dump(is_username('_pcw1'));

// OR 1=1; DROP_TABLE users;#;
//no spaces, _, 
// only numbers, letters

$username = trim($_POST['username']);
$password = $_POST['password'];

//echo $username . ":" . $password . "<br>";

//HOME Brew LOGIN

if(strlen($username) > 0 && strlen($password) > 0){
    $failure = false;

    if(!is_username ($username)){
        $failure = true;
    }else{
        include("db.php");

        $db = new Database();

        $is_valid_user = $db->login($username, $password);


        if($is_valid_user){
            //og to backend

            //header("Location: backend.php");
            //echo "success";

            //too predictable, vuln to forgery
            //setcookie("user", $username. ":logged_in", time() + 84600 * 30, "/");

            $_SESSION['username'] = $username;
            $_SESSION['authenticated'] = true;

            header("Location: backend.php");
        }else{
            $failure = true;
        }
    }
    
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>login</title>

    <style>
        body{background-color:#222;}
        *{color:#eee;}

        input{color:#222;}
    </style>
</head>
<body>
    <?php //echo "testing php" ?>

    <h1>Login</h1>
    <?php if($failure): ?>
        <p style="color:red;">That is not a user... Try again</p>
    <?php endif; ?>
    <form action="Login.php" method="POST">
        <input type="text" name="username">
        <input type="password" name="password">
        <input type="submit" value="submit">
    </form>
</body>
</html>