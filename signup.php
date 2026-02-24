<?php

include "./validate.php";

//sign up form
$username_error = false;
$password_error = false;
$name_error = false;
$street_error = false;
$ssn_error = false;
$success = false;

if(isset($_POST['username']) && isset($_POST['password'])){

    $un = trim($_POST['username']);
    $pw = password_hash($_POST['password'], PASSWORD_ARGON2ID); //hash the password as soon as possible.
    $rn = trim($_POST['real_name']);
    $st = trim($_POST['street_address']);
    $ssn = trim($_POST['ssn']);

    var_dump($pw);


    if(!is_username($un)){
        $username_error = true;
    }

    if(!is_realname($rn)){
        $name_error = true;
    }

    if(!is_streetname($st)){
        $street_error = true;
    }

    if(!is_ssn($ssn)){
        $ssn_error = true;
    }

    if(!$username_error && !$name_error && !$street_error && !$ssn_error){
        include './db.php';
        $db = new Database();

        //already a user?
        if($db->user_exists($un)){
            //
            echo "user exists";
        }elseif($db->create_user($un, $pw, $rn, $st, $ssn)){
            $success = true;
        }else{
            //??
            echo "something went wrong";
        }

    }


}

?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Signuo</title>
</head>
<body>
    <h1>Sign up/Create Account</h1>

    <form action="signup.php" methid="POST">
        username<br>
        <input type="text" name="username" id="username" value="<?php echo $POST['username']; ?>">
        <?php if($username_error): ?>
            <p style="color:red;">ERROR</p>
        <?php endif; ?>
        <br>

        password<br>
        <input type="password" name="password">
        <?php if($password_error): ?>
            <p style="color:red;">ERROR</p>
        <?php endif; ?>
        <br>

        real name<br>
        <input type="text" name="real_name">
        <?php if($name_error): ?>
            <p style="color:red;">ERROR</p>
        <?php endif; ?>
        <br>

        street address<br>
        <input type="text" name="street_address">
        <?php if($street_error): ?>
            <p style="color:red;">ERROR</p>
        <?php endif; ?>
        <br>

        ssn<br>
        <input type="text" name="ssn" placeholder="123-45-6789">
        <?php if($ssn_error): ?>
            <p style="color:red;">ERROR</p>
        <?php endif; ?>

        <input type="submit" value="submit">

    </form>
</body>
</html>