<?php
$this->extend('shoplayout');
$this->section('content');
?>

<main class="container section">

    <article class="product-card detail-cart-product"
        data-id="<?= esc($product['product_id']) ?>"
        data-name="<?= esc($product['product_name']) ?>"
        data-price="<?= esc($product['selling_unit_price']) ?>"
        data-stock="<?= esc($product['total_stock']) ?>">

        <div class="product-detail-layout">

            <div class="product-detail-image">
                <img
                    src="<?= !empty($product['product_image'])
                        ? base_url('public/uploads/' . $product['product_image'])
                        : base_url('assets/images/product-placeholder.svg') ?>"
                    alt="<?= esc($product['product_name']) ?>">
            </div>

            <div class="product-detail-info">

                <span class="product-category">
                    <?= esc($product['category_name'] ?? 'Home essentials') ?>
                </span>

                <h1><?= esc($product['product_name']) ?></h1>

                <h2>
                    ৳<?= number_format((float)$product['selling_unit_price'], 2) ?>
                </h2>

                <p class="stock-label">স্টকে আছে</p>

                <p>
                    <?= esc($product['description']
                        ?? $product['product_description']
                        ?? 'আপনার প্রতিদিনের ব্যবহারের জন্য একটি প্রয়োজনীয় পণ্য।') ?>
                </p>

                <button type="button" class="add-to-cart">
                    + Add to Cart
                </button>

                <p>✓ Quality products</p>
                <p>✓ Delivery across Bangladesh</p>
                <p>✓ Friendly customer support</p>

            </div>

        </div>

    </article>

</main>


<!-- Reuse your existing cart drawer markup here -->

<?php
echo $this->endSection();
?>