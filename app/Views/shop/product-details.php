
<?php
$this->extend('shoplayout');
$this->section('content');

/*
|--------------------------------------------------------------------------
| PRODUCT IMAGE PROCESSING
|--------------------------------------------------------------------------
*/

// Get product images from Controller
$rawImages = $product['product_images'] ?? [];

if (!is_array($rawImages)) {
    $rawImages = [];
}

$images = [];

// Extract image information
foreach ($rawImages as $image) {

    if (is_array($image)) {

        if (!empty($image['image_name'])) {

            $images[] = [
                'image_name' => $image['image_name'],
                'is_primary' => (int) ($image['is_primary'] ?? 0),
                'sort_order' => (int) ($image['sort_order'] ?? 0)
            ];
        }

    } elseif (is_string($image) && $image !== '') {

        $images[] = [
            'image_name' => $image,
            'is_primary' => 0,
            'sort_order' => 0
        ];
    }
}


// Fallback to products.product_image
if (
    empty($images) &&
    !empty($product['product_image']) &&
    $product['product_image'] !== 'default-medicine.png'
) {

    $images[] = [
        'image_name' => $product['product_image'],
        'is_primary' => 1,
        'sort_order' => 1
    ];
}


// Sort primary image first
usort($images, function ($a, $b) {

    if ($a['is_primary'] !== $b['is_primary']) {
        return $b['is_primary'] <=> $a['is_primary'];
    }

    return $a['sort_order'] <=> $b['sort_order'];
});


// Remove duplicate images
$uniqueImages = [];
$seenImages = [];

foreach ($images as $image) {

    if (!in_array($image['image_name'], $seenImages, true)) {

        $seenImages[] = $image['image_name'];
        $uniqueImages[] = $image;
    }
}

$images = $uniqueImages;


// Image paths
$imageBasePath = base_url('public/uploads/');
$placeholder = base_url('assets/images/product-placeholder.svg');


// Main image
$mainImage = !empty($images)
    ? $imageBasePath . $images[0]['image_name']
    : $placeholder;

?>

<main class="container section">

<article class="product-card detail-cart-product"

    data-id="<?= esc($product['product_id']) ?>"

    data-name="<?= esc($product['product_name']) ?>"

    data-price="<?= esc($product['selling_unit_price'] ?? 0) ?>"

    data-stock="<?= esc($product['total_stock'] ?? 0) ?>"

    data-image="<?= esc($mainImage) ?>">


        <div class="product-detail-layout">


            <!-- =====================================
                 PRODUCT IMAGE GALLERY
            ====================================== -->

            <div class="product-detail-image-gallery">


                <!-- MAIN PRODUCT IMAGE -->

                <div class="product-main-image">

                    <img

                        id="mainProductImage"

                        src="<?= esc($mainImage) ?>"

                        alt="<?= esc($product['product_name']) ?>"

                        onerror="this.onerror=null;this.src='<?= esc($placeholder) ?>';"

                    >

                </div>


                <!-- PRODUCT IMAGE THUMBNAILS -->

                <?php if (count($images) > 1): ?>

                    <div class="product-image-thumbnails">

                        <?php foreach ($images as $index => $image): ?>

                            <button

                                type="button"

                                class="product-thumbnail <?= $index === 0 ? 'active' : '' ?>"

                                onclick="changeProductImage(this)"

                                aria-label="View product image <?= $index + 1 ?>"

                            >

                                <img

                                    src="<?= esc($imageBasePath . $image['image_name']) ?>"

                                    alt="<?= esc($product['product_name']) ?> image <?= $index + 1 ?>"

                                    onerror="this.onerror=null;this.src='<?= esc($placeholder) ?>';"

                                >

                            </button>

                        <?php endforeach; ?>

                    </div>

                <?php endif; ?>


            </div>


            <!-- =====================================
                 PRODUCT INFORMATION
            ====================================== -->

            <div class="product-detail-info">


                <!-- CATEGORY -->

                <span class="product-category">

                    <?= esc($product['category_name'] ?? 'Home essentials') ?>

                </span>


                <!-- PRODUCT NAME -->

                <h1>

                    <?= esc($product['product_name']) ?>

                </h1>


                <!-- PRODUCT PRICE -->

                <h2>

                    ৳<?= number_format((float) $product['selling_unit_price'], 2) ?>

                </h2>


                <!-- STOCK STATUS -->

                <p class="stock-label">

                    <?= (float) $product['total_stock'] > 0

                        ? 'স্টকে আছে'

                        : 'স্টক শেষ'

                    ?>

                </p>


                <!-- PRODUCT DESCRIPTION -->

                <p>

                    <?= esc(

                        $product['description']

                        ?? $product['product_description']

                        ?? 'আপনার প্রতিদিনের ব্যবহারের জন্য একটি প্রয়োজনীয় পণ্য।'

                    ) ?>

                </p>


                <!-- ADD TO CART -->

                <button

                    type="button"

                    class="add-to-cart"

                    <?= (float) $product['total_stock'] <= 0 ? 'disabled' : '' ?>

                >

                    + Add to Cart

                </button>


                <!-- PRODUCT BENEFITS -->

                <div class="product-benefits">

                    <p>✓ Quality products</p>

                    <p>✓ Delivery across Bangladesh</p>

                    <p>✓ Friendly customer support</p>

                </div>


            </div>


        </div>

        </article>


<!-- =========================================
     PRODUCT SPECIFICATIONS
========================================== -->

<?php if (!empty($productSpecifications)): ?>

    <section class="product-specifications">

        <div class="specification-heading">

            <h2>
                <i class="fa fa-list-alt"></i>
                Product Specifications
            </h2>

            <p>
                Product details and technical information
            </p>

        </div>


        <div class="specification-table-wrapper">

            <table class="specification-table">

                <thead>

                    <tr>
                        <th>Specification</th>
                        <th>Details</th>
                    </tr>

                </thead>


                <tbody>

                    <?php foreach ($productSpecifications as $specification): ?>

                        <tr>

                            <td class="specification-name">
                                <?= esc($specification['specification_name']) ?>
                            </td>

                            <td class="specification-value">
                                <?= nl2br(esc($specification['specification_value'])) ?>
                            </td>

                        </tr>

                    <?php endforeach; ?>

                </tbody>

            </table>

        </div>

    </section>

<?php endif; ?>

</main>


<!-- =========================================
     PRODUCT IMAGE GALLERY JAVASCRIPT
========================================= -->

<script>

function changeProductImage(button) {

    const mainImage = document.getElementById('mainProductImage');

    const thumbnailImage = button.querySelector('img');

    if (!mainImage || !thumbnailImage) {
        return;
    }

    // Change main image
    mainImage.src = thumbnailImage.src;

    mainImage.alt = thumbnailImage.alt;

    // Remove previous active class
    document.querySelectorAll(
        '.product-image-thumbnails .product-thumbnail'
    ).forEach(function(item) {

        item.classList.remove('active');

    });

    // Set clicked thumbnail active
    button.classList.add('active');

}





$(document).on("mouseenter", ".product-thumb", function () {

const thumbImage = $(this).find("img").attr("src");

if (!thumbImage) return;

// Change main image
$("#mainProductImage").attr("src", thumbImage);

// Update active thumbnail
$(".product-thumb").removeClass("active");
$(this).addClass("active");

});



</script>


<?php
echo $this->endSection();
?>
