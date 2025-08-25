<?php
include "../connect.php";
$users_request = "SELECT * FROM users";
$users_result = mysqli_query($connet, $users_request);
$users_arr = mysqli_fetch_all($users_result, MYSQLI_ASSOC);

$error_message = "";

if (isset($_POST['sign_up'])) {
    $user_name = $_POST['name'];
    $user_last_name = $_POST['last_name'];
    $user_email = $_POST['email'];
    $user_password = $_POST['password'];
    $repeat_password = $_POST['repeat_password'];




    if ($user_password !== $repeat_password) {
        $error_message = "Passwords do not match";
    } elseif (strlen($user_password) < 8) {
        $error_message = "Password must be at least 8 characters";
    } else {
        $insert_query = "INSERT INTO users (user_name, user_lastname, user_email, user_password) 
                         VALUES ('$user_name', '$user_last_name', '$user_email', '$user_password')";
        mysqli_query($connet, $insert_query);
    }
} else {
    "";
}


?>
<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet" href="sign.css">
    <title>Sign-Up</title>
</head>
<body class="sing_body">
    <div class="sign_head">
        <a href="../index.php">
            <h3>back</h3>
        </a>
        <h1 style="color: white;">Sign Up</h1>
    </div>
    <form action="" method="post" class="sign_form">
        <h3>Name</h3>
        <input type="text" name="name" placeholder="Enter your name" class="sign_input">
        <h3>Last Name</h3>
        <input type="text" name="last_name" placeholder="Enter your last name" class="sign_input">
        <h3>Email</h3>
        <input type="email" name="email" placeholder="Enter your email" class="sign_input">
        <h3>Password</h3>
        <input type="password" name="password" placeholder="Enter your password" class="sign_input">
        <h3>Repeat Password</h3>
        <input type="password" name="repeat_password" placeholder="Repeat your password" class="sign_input">
        <button name="sign_up" class="sign_button">Submit</button>
        <?php if (!empty($error_message)){ ?>
            <p style="color: red;"><?= $error_message ?></p>
        <?php } ?>
    </form>
</body>

</html>