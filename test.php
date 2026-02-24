<?php

$server = "127.0.0.1";
$user = "root"; //TODO: LEAST PRIV. make new user.
$password = "root"; //TODO: weal pw, hardcoded password.
$schema = "web_app";

//conn db
$conn = mysqli_connect($server, $user, $password, $schema);

if(!$conn){
    die("Error connecting");
}

echo "connected";