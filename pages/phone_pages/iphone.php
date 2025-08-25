<?php
if (isset($_POST['search'])) {
    $searching = mysqli_real_escape_string($connet, $_POST['searching']);
    $iphone_result = "SELECT all_mobile.*, images.image_url
                      FROM all_mobile
                      LEFT JOIN images ON all_mobile.id = images.product_id
                      WHERE all_mobile.name = 'Iphone'
                      AND (all_mobile.model LIKE '%$searching%' OR all_mobile.version LIKE '%$searching%' OR all_mobile.price LIKE '%$searching%')";
} else {
    $iphone_result = "SELECT all_mobile.*, images.image_url
                      FROM all_mobile
                      LEFT JOIN images ON all_mobile.id = images.product_id
                      WHERE all_mobile.name = 'Iphone'";
}

$iphone_result = mysqli_query($connet, $iphone_result);
$iphone_arr = mysqli_fetch_all($iphone_result, MYSQLI_ASSOC);

$images_by_model_version = [];
foreach ($iphone_arr as $iphone) {
    $model_version = $iphone['model'] . ' ' . $iphone['version'];
    $model_ram = $iphone["ram"];
    $model_gb = $iphone["gb"];
    $model_price = $iphone["price"];
    $images_by_model_version[$model_version]['images'][] = $iphone['image_url'];
    $images_by_model_version[$model_version]['ram'] = $model_ram;
    $images_by_model_version[$model_version]['gb'] = $model_gb;
    $images_by_model_version[$model_version]['price'] = $model_price;
}
?>

<link rel="stylesheet" href="./phone_pages.css">
<form method="POST" class="search_form">
    <input type="text" name="searching" placeholder="Search" id="search_bar"/>
    <button type="submit" name="search" class="search_button">Search</button>
</form>

<div class="page">
    <?php if (count($images_by_model_version) > 0) { ?>
        <?php foreach ($images_by_model_version as $model_version => $data) { ?>
            <div class="card">
                <h3>Model: <?= $model_version; ?></h3>
                <div class="image-gallery">
                    <?php foreach ($data['images'] as $index => $image_url) { 
                        if (strpos($image_url, '../images/') === 0) {
                            $image_url = './' . substr($image_url, 3);
                        } elseif (strpos($image_url, '/images/') === 0) {
                            $image_url = './' . substr($image_url, 1);
                        }
                    ?>
                        <img id="product-image-<?= $model_version; ?>-<?= $index; ?>" src="<?= htmlspecialchars($image_url); ?>" alt="<?= htmlspecialchars($model_version); ?>" class="product-image" style="display: <?= $index === 0 ? 'block' : 'none'; ?>"/>
                    <?php } ?>
                    <?php if (count($data['images']) > 1) { ?>
                        <div class="image-navigation">
                            <button class="prev-button" onclick="changeImage('<?= $model_version; ?>', -1)">Prev</button>
                            <button class="next-button" onclick="changeImage('<?= $model_version; ?>', 1)">Next</button>
                        </div>
                    <?php } ?>
                </div>
                <h3>RAM: <?= $iphone['ram']?> GB</h3>
                <h3>Storage: <?= $iphone['gb']?> GB</h3>
                <h3>Price: <?= $iphone['price']?> ₾</h3>
            </div>
        <?php } ?>
    <?php } else { ?>
        <p>No iPhones found</p>
    <?php } ?>
</div>

<script>
let currentImages = {};

function changeImage(model_version, direction) {
    if (!currentImages[model_version]) {
        currentImages[model_version] = 0;
    }

    const imageUrls = <?= json_encode($images_by_model_version); ?>[model_version].images;
    const totalImages = imageUrls.length;

    currentImages[model_version] = (currentImages[model_version] + direction + totalImages) % totalImages;

    for (let i = 0; i < totalImages; i++) {
        const imageElement = document.getElementById(`product-image-${model_version}-${i}`);
        imageElement.style.display = (i === currentImages[model_version]) ? 'block' : 'none';
    }
}
</script>
