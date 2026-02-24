<?php
session_start();
//CHECK IF COOKIE EXISTS
//include("cookies.php");
//$cookies = new AppCookies();

/*if(!$cookies->is_logged_in()){
    header("Location: login.php");
}
*/

if(!isset($_SESSION) || !$_SESSION['authenticated']){
    header($_SERVER["SERVER_PROTOCOL"] . "418 I'm a teapot");
    die();
}

//echo "you're logged in good.";
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
</head>
<body>
    <h1>Secrets</h1>
    <p>cool</p>
</body>
</html>