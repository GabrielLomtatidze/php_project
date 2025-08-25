<?php
if (isset($_POST['search'])) {
    $searching = mysqli_real_escape_string($connet, $_POST['searching']);
    $realme_result = "SELECT all_mobile.*, images.image_url
                      FROM all_mobile
                      LEFT JOIN images ON all_mobile.id = images.product_id
                      WHERE all_mobile.name = 'Realme'
                      AND (all_mobile.model LIKE '%$searching%' OR all_mobile.version LIKE '%$searching%' OR all_mobile.price LIKE '%$searching%')";
} else {
    $realme_result = "SELECT all_mobile.*, images.image_url
                      FROM all_mobile
                      LEFT JOIN images ON all_mobile.id = images.product_id
                      WHERE all_mobile.name = 'Realme'";
}

$realme_result = mysqli_query($connet, $realme_result);
$realme_arr = mysqli_fetch_all($realme_result, MYSQLI_ASSOC);

$images_by_model_version = [];
foreach ($realme_arr as $realme) {
    $model_version = $realme['model'] . ' ' . $realme['version'];
    $images_by_model_version[$model_version][] = $realme['image_url'];
}
?>

<link rel="stylesheet" href="./phone_pages.css">
<form method="POST" class="search_form">
    <input type="text" name="searching" placeholder="Search" id="search_bar"/>
    <button type="submit" name="search" class="search_button">Search</button>
</form>

<div class="page">
    <?php if (count($images_by_model_version) > 0) { ?>
        <?php foreach ($images_by_model_version as $model_version => $images) { ?>
            <div class="card">
                <h3><?= $model_version; ?></h3>
                <div class="image-gallery">
                    <?php foreach ($images as $index => $image_url) { 
                        if (strpos($image_url, '../images/') === 0) {
                            $image_url = './' . substr($image_url, 3);
                        } elseif (strpos($image_url, '/images/') === 0) {
                            $image_url = './' . substr($image_url, 1);
                        }
                    ?>
                        <img id="product-image-<?= $model_version; ?>-<?= $index; ?>" src="<?= htmlspecialchars($image_url); ?>" alt="<?= htmlspecialchars($model_version); ?>" class="product-image" style="display: <?= $index === 0 ? 'block' : 'none'; ?>"/>
                    <?php } ?>
                    <?php if (count($images) > 1) { ?>
                        <div class="image-navigation">
                        <i class='bx bx-left-arrow-alt' onclick="changeImage('<?= ($model_version); ?>', -1)"></i>
                        <i class='bx bx-right-arrow-alt' onclick="changeImage('<?= ($model_version); ?>', 1)"></i>
                        </div>
                    <?php } ?>
                </div>
                <h3>RAM: <?= $realme['ram']?> GB</h3>
                <h3>Storage: <?= $realme['gb']?> GB</h3>
                <h3>Price: <?= $realme['price']?> ₾</h3>
            </div>
        <?php } ?>
    <?php } else { ?>
        <p>No Realme phones found</p>
    <?php } ?>
</div>

<script>
let currentImages = {};

function changeImage(model_version, direction) {
    if (!currentImages[model_version]) {
        currentImages[model_version] = 0;
    }

    const imageUrls = <?= json_encode($images_by_model_version); ?>[model_version];
    const totalImages = imageUrls.length;

    currentImages[model_version] = (currentImages[model_version] + direction + totalImages) % totalImages;

    for (let i = 0; i < totalImages; i++) {
        const imageElement = document.getElementById(`product-image-${model_version}-${i}`);
        imageElement.style.display = (i === currentImages[model_version]) ? 'block' : 'none';
    }
}
</script>
