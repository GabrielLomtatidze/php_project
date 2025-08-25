<?php
include "../connect.php";
$mobile_request = "SELECT * FROM all_mobile";
$mobile_result = mysqli_query($connet, $mobile_request);
$mobile_arr = mysqli_fetch_all($mobile_result, MYSQLI_ASSOC);



// delete 
if (isset($_GET['delete_id'])) {
    $delete_id = $_GET['delete_id'];
    $delete_query = "DELETE FROM all_mobile WHERE id = $delete_id";
    mysqli_query($connet, $delete_query);

}

    // edit
    if (isset($_POST['edit_mobile'])) {
        $id = $_POST['id'];
        $name = $_POST['name'];
        $model = $_POST['model'];
        $version = $_POST['version'];
        $ram = $_POST['ram'];
        $gb = $_POST['gb'];
        $price = $_POST['price'];

        $update_query = "UPDATE all_mobile SET name = '$name', model = '$model', version = '$version', ram = '$ram', gb = '$gb', price = '$price' WHERE id = $id";
        mysqli_query($connet, $update_query);
        
    }

?>

<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet" href="admin.css">
    <title>Admin</title>
</head>

<body>
    <h2>Admin</h2>
    <!-- add -->
    <form action="" method="get">
        <button type="submit" name="add" class="admin_button"   >Add Mobile</button>
    </form>

    <?php 
    if(isset($_GET["add"])){
        include "./add.php";
    }else{
        "";
    }
    ?>

    <table border="1">
        <tr>
            <th>ID</th>
            <th>Name</th>
            <th>Model</th>
            <th>Version</th>
            <th>RAM</th>
            <th>GB</th>
            <th>Price</th>
            <th>Actions</th>
        </tr>
        <?php
        foreach ($mobile_arr as $mobile) {
        ?>
            <tr>
                <td><?php echo $mobile['id']; ?></td>
                <td><?php echo $mobile['name']; ?></td>
                <td><?php echo $mobile['model']; ?></td>
                <td><?php echo $mobile['version']; ?></td>
                <td><?php echo $mobile['ram']; ?></td>
                <td><?php echo $mobile['gb']; ?></td>
                <td><?php echo $mobile['price']; ?></td>
                <td>
                    <a href="admin.php?edit_id=<?php echo $mobile['id']; ?>" style="color: blue;">Edit</a> |
                    <a href="admin.php?delete_id=<?php echo $mobile['id']; ?>" style="color: red">Delete</a>
                </td>
            </tr>
        <?php
        }
        ?>
    </table>

    <?php
    if (isset($_GET['edit_id'])) {
        $edit_id = $_GET['edit_id'];
        $edit_query = "SELECT * FROM all_mobile WHERE id = $edit_id";
        $edit_result = mysqli_query($connet, $edit_query);
        $edit_mobile = mysqli_fetch_assoc($edit_result);
    ?>
        <h3>Edit Mobile</h3>
        <form method="post" class="mobile_edit">
            <input type="hidden" name="id" value="<?php echo $edit_mobile['id']; ?>"  class="add_input"><br>
            <input type="text" name="name" value="<?php echo $edit_mobile['name']; ?>"  class="add_input"><br>
            <input type="text" name="model" value="<?php echo $edit_mobile['model']; ?>"  class="add_input"><br>
            <input type="text" name="version" value="<?php echo $edit_mobile['version']; ?>"  class="add_input"><br>
            <input type="text" name="ram" value="<?php echo $edit_mobile['ram']; ?>"  class="add_input"><br>
            <input type="text" name="gb" value="<?php echo $edit_mobile['gb']; ?>"  class="add_input"><br>
            <input type="number" name="price" value="<?php echo $edit_mobile['price']; ?>"  class="add_input"><br>
            <button type="submit" name="edit_mobile" class="admin_button">Update Mobile</button>
        </form>
    <?php
    }
    ?>


<a href="../index.php" style="font-size: 2em;">Back</a>

</body>

</html>