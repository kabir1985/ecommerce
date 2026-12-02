<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <meta name="description" content="Shop kitchenware and home appliances at ghorsaji.com">
  <title> ঘরসাজি | আপনার ঘর, আপনার পছন্দ</title>
  <link rel="preconnect" href="https://fonts.googleapis.com">
  <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
  <link href="https://fonts.googleapis.com/css2?family=Hind+Siliguri:wght@400;500;600;700&family=Nunito+Sans:wght@400;600;700;800&family=Playfair+Display:wght@600;700&display=swap" rel="stylesheet">

  <link rel="stylesheet" href="<?= base_url('assets/css/style.css') ?>">
</head>
<body>
  <div class="announcement">প্রতিদিনের ঘরের প্রয়োজনীয় পণ্য <span>•</span> সারা বাংলাদেশে ডেলিভারি</div>
  <header class="site-header">
    <a class="brand" href="<?= base_url('/')?>"><span class="brand-mark"><img src="<?= base_url('assets/images/logo.png')?>"></span><span>ঘর<span class="brand-accent">সাজি</span><small>আপনার ঘর, আপনার পছন্দ</small></span></a>
    <button class="menu-toggle" id="menu-toggle" aria-label="Toggle navigation">☰</button>
    <nav id="main-nav"><a href="<?= base_url('/')?>">হোম</a><a href="#categories">ক্যাটাগরি</a><a href="#products">শপ</a><a href="#about">আমাদের সম্পর্কে</a><a href="#footer">যোগাযোগ</a></nav>
    <button class="header-cart" id="cart-toggle" aria-label="Open shopping cart"><span class="cart-icon">🛒</span><span>Cart</span><b id="cart-count">0</b></button>
  </header>

  <main>
    <section class="hero hero-slideshow" id="home">
      <div class="hero-slides" id="hero-slides">
        <article class="hero-slide slide-kitchen active">
          <div class="hero-copy"><span class="eyebrow light">A BETTER WAY TO HOME</span><h1>Make room for<br><em>good living.</em></h1><p>আপনার প্রতিদিনের রান্না ও ঘরের কাজকে আরও সহজ, সুন্দর ও আনন্দময় করতে বেছে নিন প্রয়োজনীয় পণ্য।</p><a class="btn btn-light" href="#products">পণ্য দেখুন <span>→</span></a><div class="hero-note"><span class="hero-line"></span> CURATED FOR YOUR EVERYDAY</div></div>
          <div class="hero-image-caption"><span>THE KITCHEN EDIT</span><b>Simple things.<br>Beautifully made.</b></div>
        </article>
        <article class="hero-slide slide-appliances" aria-hidden="true">
          <div class="hero-copy"><span class="eyebrow light">SMARTER EVERYDAY LIVING</span><h1>Make every day<br><em>a little easier.</em></h1><p>ঘরের কাজের জন্য নির্ভরযোগ্য ও আধুনিক হোম অ্যাপ্লায়েন্স খুঁজে নিন এক জায়গায়।</p><a class="btn btn-light" href="#products" data-category-link="Appliances">অ্যাপ্লায়েন্স দেখুন <span>→</span></a><div class="hero-note"><span class="hero-line"></span> THOUGHTFUL TOOLS FOR YOUR HOME</div></div>
          <div class="hero-image-caption"><span>THE APPLIANCE EDIT</span><b>Everyday ease.<br>Thoughtfully chosen.</b></div>
        </article>
        <article class="hero-slide slide-dining" aria-hidden="true">
          <div class="hero-copy"><span class="eyebrow light">MADE FOR SHARED MOMENTS</span><h1>Bring everyone<br><em>to the table.</em></h1><p>পরিবারের সঙ্গে সুন্দর সময় কাটানোর জন্য বেছে নিন Home & Dining কালেকশন।</p><a class="btn btn-light" href="#products">কালেকশন দেখুন <span>→</span></a><div class="hero-note"><span class="hero-line"></span> LITTLE DETAILS. LOVELY MOMENTS.</div></div>
          <div class="hero-image-caption"><span>THE HOME & DINING EDIT</span><b>Gather well.<br>Live beautifully.</b></div>
        </article>
      </div>
      <div class="hero-controls"><button class="hero-arrow" id="hero-prev" type="button">‹</button><div class="hero-dots" id="hero-dots"><button class="hero-dot active" data-slide="0"></button><button class="hero-dot" data-slide="1"></button><button class="hero-dot" data-slide="2"></button></div><button class="hero-arrow" id="hero-next" type="button">›</button><button class="hero-pause" id="hero-pause" type="button">Ⅱ</button></div>
    </section>

    <section class="trust-strip"><div><strong>01</strong><span>মানসম্মত পণ্য<br>যত্নসহকারে নির্বাচিত</span></div><div><strong>02</strong><span>সারা বাংলাদেশে<br>সুবিধাজনক ডেলিভারি</span></div><div><strong>03</strong><span>প্রয়োজনে পাশে<br>বন্ধুত্বপূর্ণ সাপোর্ট</span></div></section>

    <section class="section container" id="categories">
      <div class="section-top"><div><span class="eyebrow">FIND YOUR FAVOURITES</span><h2>Shop by category</h2></div><p>প্রতিদিনের প্রয়োজনীয় পণ্য, আপনার ঘরের জন্য।</p></div>
      <div class="category-grid">
        <a class="category-card category-kitchen" href="#products" data-category-link="Kitchenware"><span>01 / PREPARE & SERVE</span><b>Kitchenware</b><i>Explore collection ↗</i></a>
        <a class="category-card category-appliance" href="#products" data-category-link="Appliances"><span>02 / MAKE LIFE EASIER</span><b>Home appliances</b><i>Explore collection ↗</i></a>
        <a class="category-card category-dining" href="#products" data-category-link="all"><span>03 / GATHER & ENJOY</span><b>Home & dining</b><i>Explore collection ↗</i></a>
      </div>
    </section>

    <section class="section products-section" id="products"><div class="container">
      <div class="section-top"><div><span class="eyebrow">THE HOMEKITCHEN SELECTION</span><h2>Made for your everyday</h2></div><p>Useful design. Reliable performance.<br>আপনার প্রতিদিনের পছন্দের কালেকশন।</p></div>
      <div class="product-toolbar"><div class="filter-pills" id="filter-pills"><button class="filter-pill active" data-filter="all">সব পণ্য</button><button class="filter-pill" data-filter="Kitchenware">Kitchenware</button><button class="filter-pill" data-filter="Appliances">Appliances</button></div><label class="search-box"><span>⌕</span><input type="search" id="search" placeholder="পণ্য খুঁজুন..." aria-label="Search products"></label></div>
      <div class="products" id="product-list">
        <?php if (!empty($product_show_for_sale)): ?>
          <?php foreach ($product_show_for_sale as $row): ?>
            <?php if ((float) ($row['total_stock'] ?? 0) > 0): ?>

              <article class="product-card"
                data-id="<?=esc($row['product_id'])?>"
                data-name="<?=esc($row['product_name'])?>"
                data-price="<?=esc($row['selling_unit_price'])?>"
                data-stock="<?=esc($row['total_stock'])?>"
                data-category="<?=esc($row['category_name'] ?? 'Kitchenware')?>"
                data-detail-url="<?= site_url('shop/product/' . $row['product_id']) ?>" >

                <div class="product-image-wrap">
                  <img class="product-image" src="<?=!empty($row['product_image']) ? base_url('public/uploads/' . $row['product_image']) : 'assets/images/product-placeholder.svg'?>" alt="<?=esc($row['product_name'])?>" loading="lazy">
                  <span class="stock-label">স্টকে আছে</span>
                </div>
                <div class="product-info">
                  <span class="product-category"><?=esc($row['category_name'] ?? 'Home essentials')?></span>
                  <h3><?=esc($row['product_name'])?></h3>
                  <div class="product-bottom"><strong>৳<?=number_format((float) $row['selling_unit_price'], 2)?></strong><button type="button" class="add-to-cart" aria-label="Add <?=esc($row['product_name'])?> to cart">+ Add to Cart</button></div>
                </div>
              </article>
            <?php endif; ?>
          <?php endforeach; ?>
        <?php else: ?>
          <div class="no-products">এখনো কোনো পণ্য পাওয়া যায়নি।</div>
        <?php endif; ?>
      </div>
      <p class="no-results" id="no-results" hidden>আপনার খোঁজের সঙ্গে মেলে এমন পণ্য পাওয়া যায়নি।</p>
    </div></section>

    <section class="story-section" id="about"><div class="story-inner"><span class="eyebrow light">A LITTLE MORE THOUGHT IN EVERY DETAIL</span><h2>A home is made<br>in the <em>everyday moments.</em></h2><p>ঘরের ছোট ছোট মুহূর্তগুলোকে আরও সুন্দর করে তুলতে আমাদের বাছাই করা পণ্য।</p><a href="#products" class="story-link">পণ্য দেখুন <span>→</span></a></div></section>
  </main>

  <footer id="footer"><div class="footer-main"><a class="brand footer-brand" href="#home"><span class="brand-mark">H</span><span>home<span class="brand-accent">kitchen</span><small>THE ART OF EVERYDAY LIVING</small></span></a><p>Thoughtful essentials for a home<br>you love spending time in.</p><div class="footer-links"><a href="#products">Shop</a><a href="#categories">Categories</a><a href="#about">Our story</a></div></div><div class="footer-bottom"><span>© <span id="year"></span> HomeKitchen. All rights reserved.</span><span>Designed for everyday living.</span></div></footer>

  <div class="drawer-backdrop" id="drawer-backdrop"></div>
  <aside class="cart-drawer" id="cart-drawer" aria-label="Shopping cart" aria-hidden="true">
    <div class="drawer-head"><div><span class="eyebrow">YOUR SELECTION</span><h2>Your cart <span id="drawer-count">(0)</span></h2></div><button class="icon-close" id="close-cart">×</button></div>
    <div class="shipping-progress"><p id="shipping-message">আপনার কার্ট খালি।</p><div class="progress-track"><span id="shipping-progress"></span></div></div>
    <div class="drawer-items" id="cart-items"></div>
    <div class="drawer-empty" id="cart-empty"><div class="empty-bag">♡</div><h3>Your cart is waiting</h3><p>আপনি এখনো কোনো পণ্য যোগ করেননি।</p><button class="btn btn-dark" id="continue-shopping">পণ্য দেখুন</button></div>
    <div class="drawer-bottom" id="drawer-bottom"><div class="subtotal-line"><span>Subtotal</span><strong>৳<span id="cart-subtotal">0</span></strong></div><p>ডেলিভারি চার্জ চেকআউটে নিশ্চিত করা হবে।</p><button class="btn btn-dark checkout-open" id="checkout-open">Checkout করুন <span>→</span></button><small>Secure checkout · Friendly support</small></div>
  </aside>

  <div class="modal-backdrop" id="checkout-backdrop">
    <section class="checkout-modal" role="dialog" aria-modal="true" aria-labelledby="checkout-title">
      <div class="checkout-head"><div><span class="eyebrow">ALMOST YOURS</span><h2 id="checkout-title">Checkout</h2><p>ডেলিভারির তথ্য দিন।</p></div><button class="icon-close" id="close-checkout">×</button></div>
      <form id="checkout-form">
        <div class="checkout-layout"><div class="checkout-fields">
          <h3>Delivery information</h3>
          <label>আপনার নাম <input name="name" type="text" autocomplete="name" required placeholder="পূর্ণ নাম"></label>
          <div class="form-row"><label>মোবাইল নম্বর <input name="phone" type="tel" autocomplete="tel" required pattern="[0-9+ -]{8,16}" placeholder="01XXXXXXXXX"></label><label>Email <input name="email" type="email" autocomplete="email" placeholder="name@example.com"></label></div>
          <label>সম্পূর্ণ ঠিকানা <textarea name="address" rows="3" required placeholder="বাসা, রোড, এলাকা ও পরিচিত স্থান"></textarea></label>
          <div class="form-row"><label>শহর / জেলা <input name="city" required placeholder="যেমন: ঢাকা"></label><label>Postcode <input name="postcode" placeholder="Postcode"></label></div>
          <h3 class="payment-title">Payment method</h3>
          <label class="payment-option"><input type="radio" name="payment" value="Cash on Delivery" checked><span><b>Cash on Delivery</b><small>পণ্য হাতে পেয়ে মূল্য পরিশোধ করুন</small></span></label>
          <label class="payment-option"><input type="radio" name="payment" value="Mobile payment on confirmation"><span><b>bKash / Nagad</b><small>অর্ডার নিশ্চিত হলে পেমেন্টের তথ্য জানানো হবে</small></span></label>
          <label class="order-notes">অর্ডার নোট (ঐচ্ছিক)<textarea name="notes" rows="2" placeholder="ডেলিভারি সংক্রান্ত নির্দেশনা"></textarea></label>
        </div><aside class="order-summary"><h3>Order summary</h3><div id="checkout-items"></div><div class="summary-line"><span>Subtotal</span><b>৳<span id="checkout-subtotal">0</span></b></div><div class="summary-line"><span>Delivery</span><span>পরে নিশ্চিত হবে</span></div><div class="summary-total"><span>Total</span><b>৳<span id="checkout-total">0</span></b></div><button class="btn btn-dark place-order" type="submit">অর্ডার নিশ্চিত করুন <span>→</span></button><small><!--ডেমো: অর্ডারটি সার্ভারে সংরক্ষণ করা হবে না।--></small></aside></div>
      </form>
    </section>
  </div>
  <div class="toast" id="toast" role="status" aria-live="polite"></div>
  
  <script src="<?php echo base_url('assets/js/jquery-3.3.1.min.js') ?>"></script>

  <script>
    const ONLINE_ORDER_URL = "<?= site_url('online-order/place') ?>";
    const ONLINE_ORDER_SUCCESS_URL = "<?= site_url('online-order/success') ?>";
</script>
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
