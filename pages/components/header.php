<?php
include "./connect.php"
?>

<?php
$nav_requset = "SELECT nav_id, nav_title FROM mobile_nav";
$nav_result = mysqli_query($connet, $nav_requset);
$nav_arr = mysqli_fetch_all($nav_result, MYSQLI_ASSOC);


?>
<script>
    function toggleMenu() {
        const responsiveDiv = document.getElementById('responsive');

        if (responsiveDiv.style.display === "none" || responsiveDiv.style.display === "") {
            responsiveDiv.style.display = "block";
        } else {
            responsiveDiv.style.display = "none";
        }
    }
</script>



<link href='https://unpkg.com/boxicons@2.1.4/css/boxicons.min.css' rel='stylesheet'>
<header>
    <nav>
        <div class="left_nav">
            <a href="/php_project/pages/index.php">
                <h1>MobileShop</h1>
            </a>
        </div>
        <div class="right_nav">
            <ul>
                <a href="./sign_in_up/sign_in.php">
                    <li>Login</li>
                </a>
                <a href="./sign_in_up/sign_up.php">
                    <li>Register</li>
                </a>
            </ul>
            <i class='bx bx-menu' id="nav_icon" onclick="toggleMenu()"></i>
        </div>
    </nav>
</header>
<div class="responsive" id="responsive">
    <div class="res_reg1">
        <ul>
            <?php foreach ($nav_arr as $nav_item) { ?>
                <a href="?page=<?= strtolower($nav_item['nav_title']) ?>">
                    <li><?= htmlspecialchars($nav_item['nav_title']) ?></li>
                </a>
            <?php } ?>
        </ul>
    </div>
    <div class="res_reg2">
        <ul>
            <a href="./sign_in_up/sign_in.php">
                <li>Login</li>
            </a>
            <a href="./sign_in_up/sign_up.php">
                <li>Register</li>
            </a>
        </ul>
    </div>
</div>
<div class="navigation">
    <ul>
        <?php foreach ($nav_arr as $nav_item) { ?>
            <li><a href="?page=<?= strtolower($nav_item['nav_title']) ?>"><?= htmlspecialchars($nav_item['nav_title']) ?></a></li>
        <?php } ?>
    </ul>
</div>