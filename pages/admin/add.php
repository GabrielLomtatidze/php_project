<h3>Add New Mobile</h3>
<form method="post" class="mobile_add" enctype="multipart/form-data">
    <input type="text" name="name" placeholder="Name" class="add_input" required><br>
    <input type="text" name="model" placeholder="Model" class="add_input" required><br>
    <input type="text" name="version" placeholder="Version" class="add_input" required><br>
    <input type="text" name="ram" placeholder="RAM" class="add_input" required><br>
    <input type="text" name="gb" placeholder="GB" class="add_input" required><br>
    <input type="number" name="price" placeholder="Price" class="add_input" required><br>
    <input type="file" name="image[]" class="add_input" multiple required><br>
    <button type="submit" name="add_mobile" class="admin_button">Add Mobile</button>
</form>

<?php
if (isset($_POST['add_mobile'])) {
    $name = $_POST['name'];
    $model = $_POST['model'];
    $version = $_POST['version'];
    $ram = $_POST['ram'];
    $gb = $_POST['gb'];
    $price = $_POST['price'];

    $insert_query = "INSERT INTO all_mobile (name, model, version, ram, gb, price) VALUES ('$name', '$model', '$version', '$ram', '$gb', '$price')";
    
    if (mysqli_query($connet, $insert_query)) {
        $product_id = mysqli_insert_id($connet); 

        if (isset($_FILES['image']['tmp_name'])) {
            foreach ($_FILES['image']['tmp_name'] as $key => $tmp_name) {
                if (is_uploaded_file($tmp_name)) {
                    $imageName = $_FILES['image']['name'][$key];
                    $imagePath = "../images/" . basename($imageName);


                    if (move_uploaded_file($tmp_name, $imagePath)) {
                        $image_query = "INSERT INTO images (product_id, image_url, image_alt) VALUES ('$product_id', '$imagePath', '$imageName')";
                        mysqli_query($connet, $image_query);
                    }
                }
            }
        }
        echo "Mobile added!";
    }
}
?>