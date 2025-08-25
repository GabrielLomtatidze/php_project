<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link href='https://unpkg.com/boxicons@2.1.4/css/boxicons.min.css' rel='stylesheet'>
    <link rel="stylesheet" href="./components/components.css">
    <link rel="stylesheet" href="./phone_pages/phone_pages.css">
    <link rel="stylesheet" href="./sign_in_up/sign.css">
    <title>Moblie Online Market</title>
</head>

<body style="background-color: gray;">
    <?php
    include "./components/header.php"
    ?>

    <?php
    if (isset($_GET['page'])) {
        $page = strtolower($_GET['page']);

        if ($page) {
            include "./phone_pages/{$page}.php";
        }
    } else {
        include "./phone_pages/all_phone.php";
    }
    ?>


    <?php
    include "./components/footer.php";
    ?>
</body>

</html>