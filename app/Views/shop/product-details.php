
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title><?= esc($product['product_name']) ?> | HomeKitchen</title>

    <link rel="stylesheet" href="<?= base_url('assets/css/style.css') ?>">
</head>
<body>

<header class="site-header">
    <a class="brand" href="<?= site_url('/') ?>">
        <span class="brand-mark">H</span>
        <span>home<span class="brand-accent">kitchen</span>
        <small>THE ART OF EVERYDAY LIVING</small></span>
    </a>

    <a href="<?= site_url('/') ?>">← Continue Shopping</a>

    <button class="header-cart" id="cart-toggle">
        🛒 Cart <b id="cart-count">0</b>
    </button>
</header>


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


<!-- Cart Drawer -->
<div class="drawer-backdrop" id="drawer-backdrop"></div>

<aside class="cart-drawer" id="cart-drawer" aria-label="Shopping cart" aria-hidden="true">
    <div class="drawer-head">
        <div>
            <span class="eyebrow">YOUR SELECTION</span>
            <h2>Your cart <span id="drawer-count">(0)</span></h2>
        </div>
        <button class="icon-close" id="close-cart">×</button>
    </div>

    <div class="shipping-progress">
        <p id="shipping-message">আপনার কার্ট খালি।</p>
        <div class="progress-track">
            <span id="shipping-progress"></span>
        </div>
    </div>

    <div class="drawer-items" id="cart-items"></div>

    <div class="drawer-empty" id="cart-empty">
        <div class="empty-bag">♡</div>
        <h3>Your cart is waiting</h3>
        <p>আপনি এখনো কোনো পণ্য যোগ করেননি।</p>
        <button class="btn btn-dark" id="continue-shopping">
            পণ্য দেখুন
        </button>
    </div>

    <div class="drawer-bottom" id="drawer-bottom">
        <div class="subtotal-line">
            <span>Subtotal</span>
            <strong>৳<span id="cart-subtotal">0</span></strong>
        </div>
        <p>ডেলিভারি চার্জ চেকআউটে নিশ্চিত করা হবে।</p>
        <button class="btn btn-dark checkout-open" id="checkout-open">
            Checkout করুন <span>→</span>
        </button>
        <small>Secure checkout · Friendly support</small>
    </div>
</aside>

<!-- Checkout Modal -->
<div class="modal-backdrop" id="checkout-backdrop">
    <section class="checkout-modal" role="dialog" aria-modal="true"
             aria-labelledby="checkout-title">

        <div class="checkout-head">
            <div>
                <span class="eyebrow">ALMOST YOURS</span>
                <h2 id="checkout-title">Checkout</h2>
                <p>ডেলিভারির তথ্য দিন।</p>
            </div>
            <button class="icon-close" id="close-checkout">×</button>
        </div>

        <form id="checkout-form">
            <div class="checkout-layout">
                <div class="checkout-fields">
                    <h3>Delivery information</h3>

                    <label>আপনার নাম
                        <input name="name" type="text" required placeholder="পূর্ণ নাম">
                    </label>

                    <div class="form-row">
                        <label>মোবাইল নম্বর
                            <input name="phone" type="tel" required
                                   pattern="[0-9+ -]{8,16}" placeholder="01XXXXXXXXX">
                        </label>
                        <label>Email
                            <input name="email" type="email" placeholder="name@example.com">
                        </label>
                    </div>

                    <label>সম্পূর্ণ ঠিকানা
                        <textarea name="address" rows="3" required
                                  placeholder="বাসা, রোড, এলাকা ও পরিচিত স্থান"></textarea>
                    </label>

                    <div class="form-row">
                        <label>শহর / জেলা
                            <input name="city" required placeholder="যেমন: ঢাকা">
                        </label>
                        <label>Postcode
                            <input name="postcode" placeholder="Postcode">
                        </label>
                    </div>

                    <h3 class="payment-title">Payment method</h3>

                    <label class="payment-option">
                        <input type="radio" name="payment"
                               value="Cash on Delivery" checked>
                        <span>
                            <b>Cash on Delivery</b>
                            <small>পণ্য হাতে পেয়ে মূল্য পরিশোধ করুন</small>
                        </span>
                    </label>

                    <label class="payment-option">
                        <input type="radio" name="payment"
                               value="Mobile payment on confirmation">
                        <span>
                            <b>bKash / Nagad</b>
                            <small>অর্ডার নিশ্চিত হলে পেমেন্টের তথ্য জানানো হবে</small>
                        </span>
                    </label>

                    <label class="order-notes">
                        অর্ডার নোট (ঐচ্ছিক)
                        <textarea name="notes" rows="2"
                                  placeholder="ডেলিভারি সংক্রান্ত নির্দেশনা"></textarea>
                    </label>
                </div>

                <aside class="order-summary">
                    <h3>Order summary</h3>
                    <div id="checkout-items"></div>

                    <div class="summary-line">
                        <span>Subtotal</span>
                        <b>৳<span id="checkout-subtotal">0</span></b>
                    </div>

                    <div class="summary-line">
                        <span>Delivery</span>
                        <span>পরে নিশ্চিত হবে</span>
                    </div>

                    <div class="summary-total">
                        <span>Total</span>
                        <b>৳<span id="checkout-total">0</span></b>
                    </div>

                    <button class="btn btn-dark place-order" type="submit">
                        অর্ডার নিশ্চিত করুন <span>→</span>
                    </button>
                </aside>
            </div>
        </form>
    </section>
</div>

<div class="toast" id="toast" role="status" aria-live="polite"></div>






<script>
const ONLINE_ORDER_URL = "<?= site_url('online-order/place') ?>";
const ONLINE_ORDER_SUCCESS_URL = "<?= site_url('online-order/success') ?>";
</script>

<script src="<?= base_url('assets/js/jquery-3.3.1.min.js') ?>"></script>
<script src="<?= base_url('assets/js/app.js') ?>"></script>



<script>
document.addEventListener('click', function(e) {

    // Keep Add to Cart functionality unchanged
    if (e.target.closest('.add-to-cart')) {
        return;
    }

    // Navigate when clicking product card
    const card = e.target.closest('.product-card');

    if (card) {
        const url = card.dataset.detailUrl;

        if (url) {
            window.location.href = url;
        }
    }

});
</script>

</body>
</html>
