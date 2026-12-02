<?php
$this->extend('shoplayout');
$this->section('content');
?>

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
 



<?= $this->endSection(); ?>


<!-- =========================================================
     CSS
========================================================= -->

<?= $this->section("css"); ?>


<?= $this->endSection(); ?>


<!-- =========================================================
     SCRIPTS
========================================================= -->

<?= $this->section("scripts"); ?>


<?= $this->endSection(); ?>