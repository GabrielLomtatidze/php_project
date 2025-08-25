<?php

if(isset($_POST["sign_in"])){
    
    $name = $_POST["name"];
    $last_name = $_POST["last_name"];
    $email = $_POST["email"];
    $password = $_POST["password"];
    echo "Name: $name <br>";
    echo "Last Name: $last_name <br>";
    echo "Email: $email <br>";
    echo "Password: $password <br>";
}else{
    "";
};


?>
<!DOCTYPE html>
<html lang="en">
<head>
    <img src="" alt="">
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet" href="sign.css">
    <title>Sign-In</title>
</head>
<body class="sing_body">
    <div class="sign_head">
        <a href="../index.php"><h3>back</h3></a>
        <h1 style="color: white;">Sign In</h1>
    </div>
    <form action="" method="post" class="sign_form">
        <h3>Email</h3>
        <input type="email" name="email" placeholder="Enter your email" class="sign_input">
        <h3>Password</h3>
        <input type="password" name="password" placeholder="Enter your password" class="sign_input">
        <button name="sign_in" class="sign_button">Submit</button>
    </form>
</body>

</html>