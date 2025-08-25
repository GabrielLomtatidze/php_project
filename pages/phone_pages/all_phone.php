<?php
$mobile_request = "SELECT all_mobile.*, images.image_url
                   FROM all_mobile
                   LEFT JOIN images ON all_mobile.id = images.product_id";
$mobile_result = mysqli_query($connet, $mobile_request);
$mobile_arr = mysqli_fetch_all($mobile_result, MYSQLI_ASSOC);

$images_by_model_version = [];
foreach ($mobile_arr as $mobile) {
    $model_version = $mobile['model'] . ' ' . $mobile['version'];
    if (!isset($images_by_model_version[$model_version])) {
        $images_by_model_version[$model_version] = [
            'ram' => $mobile["ram"],
            'gb' => $mobile["gb"],
            'price' => $mobile["price"],
            'images' => []
        ];
    }
    if (!empty($mobile['image_url'])) {
        $images_by_model_version[$model_version]['images'][] = $mobile['image_url'];
    }
}

ksort($images_by_model_version);
?>

<link rel="stylesheet" href="./phone_pages.css">

<div class="page">
    <?php foreach ($images_by_model_version as $model_version => $data) { ?>
        <div class="card">
            <h3>Model: <?= htmlspecialchars($model_version); ?></h3>
            <div class="image-gallery">
                <?php foreach ($data['images'] as $index => $image_url) {
                    if (strpos($image_url, '../images/') === 0) {
                        $image_url = './' . substr($image_url, 3);
                    } elseif (strpos($image_url, '/images/') === 0) {
                        $image_url = './' . substr($image_url, 1);
                    }
                ?>
                    <img
                        id="product-image-<?= htmlspecialchars($model_version); ?>-<?= $index; ?>"
                        src="<?= htmlspecialchars($image_url); ?>"
                        alt="<?= htmlspecialchars($model_version); ?>"
                        class="product-image"
                        style="display: <?= $index === 0 ? 'block' : 'none'; ?>;" />
                <?php } ?>
                <?php if (count($data['images']) > 1) { ?>
                    <div class="image-navigation">
                        <i class='bx bx-left-arrow-alt' onclick="changeImage('<?= ($model_version); ?>', -1)"></i>
                        <i class='bx bx-right-arrow-alt' onclick="changeImage('<?= ($model_version); ?>', 1)"></i>
                    </div>
                <?php } ?>
            </div>
            <p><span>Price:</span> <?= htmlspecialchars($data['price']); ?> ₾</p>
            <p><span>RAM:</span> <?= htmlspecialchars($data['ram']); ?> GB</p>
            <p><span>Storage:</span> <?= htmlspecialchars($data['gb']); ?> GB</p>
        </div>
    <?php } ?>
</div>

<script>
    function changeImage(modelVersion, direction) {
        const images = document.querySelectorAll(`[id^="product-image-${modelVersion}-"]`);
        let currentIndex = -1;

        images.forEach((img, index) => {
            if (img.style.display === 'block') {
                currentIndex = index;
            }
        });

        const nextIndex = (currentIndex + direction + images.length) % images.length;

        images.forEach((img, index) => {
            img.style.display = index === nextIndex ? 'block' : 'none';
        });
    }
</script>