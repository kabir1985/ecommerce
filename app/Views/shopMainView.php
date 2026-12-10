
<?php
$this->extend('shoplayout');
$this->section('content');

/*
|--------------------------------------------------------------------------
| Prepare View Data
|--------------------------------------------------------------------------
*/

$categories = $product_category_show ?? [];
$products   = $productList ?? [];

$categoryLabels = [
    'Kitchen & Dining'          => 'PREPARE & SERVE',
    'Home Appliances'           => 'SMART LIVING',
    'Baby & Kids'               => 'LITTLE JOYS',
    'Home Decor & Living'       => 'LOVE YOUR HOME',
    'Beauty & Personal Care'    => 'BEAUTY & CARE',
    'Stationery & Lifestyle'    => 'LIFESTYLE & MORE',
];

$categoryClasses = [
    'Kitchen & Dining'          => 'category-kitchen',
    'Home Appliances'           => 'category-appliance',
    'Baby & Kids'               => 'category-baby',
    'Home Decor & Living'       => 'category-home_living',
    'Beauty & Personal Care'    => 'category-beauty',
    'Stationery & Lifestyle'    => 'category-stationery',
];

$categoryIds = [];

foreach ($categories as $category) {
    $categoryIds[$category['category_name']] =
        $category['product_category_id'];
}
?>

<!-- =========================================
     HERO SLIDESHOW
========================================= -->

<section class="hero hero-slideshow" id="home">

    <div class="hero-slides" id="hero-slides">

        <!-- Slide 01: Kitchen & Dining -->

        <article class="hero-slide slide-kitchen active">

            <div class="hero-copy">

                <span class="eyebrow light">
                    A BETTER WAY TO LIVE
                </span>

                <h1>
                    Make room for<br>
                    <em>good living.</em>
                </h1>

                <p>
                    আপনার প্রতিদিনের রান্না ও ঘরের কাজকে আরও সহজ,
                    সুন্দর ও আনন্দময় করতে বেছে নিন প্রয়োজনীয় পণ্য।
                </p>

                <a class="btn btn-light" href="#products">
                    পণ্য দেখুন <span>→</span>
                </a>

                <div class="hero-note">
                    <span class="hero-line"></span>
                    CURATED FOR YOUR EVERYDAY
                </div>

            </div>

            <div class="hero-image-caption">

                <span>THE KITCHEN EDIT</span>

                <b>
                    Simple things.<br>
                    Beautifully made.
                </b>

            </div>

        </article>


        <!-- Slide 02: Home Appliances -->

        <article class="hero-slide slide-appliances"
                 aria-hidden="true">

            <div class="hero-copy">

                <span class="eyebrow light">
                    SMARTER EVERYDAY LIVING
                </span>

                <h1>
                    Make every day<br>
                    <em>a little easier.</em>
                </h1>

                <p>
                    ঘরের কাজের জন্য নির্ভরযোগ্য ও আধুনিক
                    হোম অ্যাপ্লায়েন্স খুঁজে নিন এক জায়গায়।
                </p>

                <a class="btn btn-light"
                   href="#products"
                   data-category-link="Home Appliances">

                    অ্যাপ্লায়েন্স দেখুন <span>→</span>

                </a>

                <div class="hero-note">
                    <span class="hero-line"></span>
                    THOUGHTFUL TOOLS FOR YOUR HOME
                </div>

            </div>

            <div class="hero-image-caption">

                <span>THE APPLIANCE EDIT</span>

                <b>
                    Everyday ease.<br>
                    Thoughtfully chosen.
                </b>

            </div>

        </article>


        <!-- Slide 03: Home & Dining -->

        <article class="hero-slide slide-baby-kids"
                 aria-hidden="true">

            <div class="hero-copy">

                <span class="eyebrow light">
                    MADE FOR SHARED MOMENTS
                </span>

                <h1>
                    Bring everyone<br>
                    <em>to the table.</em>
                </h1>

                <p>
                    পরিবারের সঙ্গে সুন্দর সময় কাটানোর জন্য
                    বেছে নিন Home & Dining কালেকশন।
                </p>

                <a class="btn btn-light" href="#products">
                    কালেকশন দেখুন <span>→</span>
                </a>

                <div class="hero-note">
                    <span class="hero-line"></span>
                    LITTLE DETAILS. LOVELY MOMENTS.
                </div>

            </div>

            <div class="hero-image-caption">

                <span>THE HOME & DINING EDIT</span>

                <b>
                    Gather well.<br>
                    Live beautifully.
                </b>

            </div>

        </article>

    </div>


    <!-- Hero Controls -->

    <div class="hero-controls">

        <button class="hero-arrow"
                id="hero-prev"
                type="button"
                aria-label="Previous slide">
            ‹
        </button>

        <div class="hero-dots" id="hero-dots">

            <button class="hero-dot active"
                    type="button"
                    data-slide="0"
                    aria-label="Slide 1">
            </button>

            <button class="hero-dot"
                    type="button"
                    data-slide="1"
                    aria-label="Slide 2">
            </button>

            <button class="hero-dot"
                    type="button"
                    data-slide="2"
                    aria-label="Slide 3">
            </button>

        </div>

        <button class="hero-arrow"
                id="hero-next"
                type="button"
                aria-label="Next slide">
            ›
        </button>

        <button class="hero-pause"
                id="hero-pause"
                type="button"
                aria-label="Pause slideshow">
            Ⅱ
        </button>

    </div>

</section>


<!-- =========================================
     TRUST STRIP
========================================= -->

<section class="trust-strip">

    <div>
        <strong>01</strong>

        <span>
            মানসম্মত পণ্য<br>
            যত্নসহকারে নির্বাচিত
        </span>
    </div>

    <div>
        <strong>02</strong>

        <span>
            সারা বাংলাদেশে<br>
            সুবিধাজনক ডেলিভারি
        </span>
    </div>

    <div>
        <strong>03</strong>

        <span>
            প্রয়োজনে পাশে<br>
            বন্ধুত্বপূর্ণ সাপোর্ট
        </span>
    </div>

</section>


<!-- =========================================
     CATEGORY CAROUSEL
========================================= -->

<section class="section container" id="categories">

    <div class="section-top">

        <div>
            <h2>পছন্দের ক্যাটাগরি</h2>
        </div>

        <p>
            প্রতিদিনের প্রয়োজনীয় পণ্য, আপনার ঘরের জন্য।
        </p>

    </div>


    <div class="category-carousel">

        <button class="category-arrow prev"
                id="category-prev"
                type="button"
                aria-label="Previous categories">
            &#10094;
        </button>


        <div class="category-track" id="category-track">

            <?php if (!empty($categories)): ?>

                <?php foreach ($categories as $index => $category): ?>

                    <?php
                    $categoryName = trim($category['category_name']);

                    $categoryId = $category['product_category_id'];

                    $label = $categoryLabels[$categoryName]
                        ?? 'EXPLORE COLLECTION';

                    $class = $categoryClasses[$categoryName]
                        ?? 'category-default';
                    ?>

                    <a class="category-card <?= esc($class, 'attr') ?>"
                       href="#products"
                       data-category-link="<?= esc($categoryName, 'attr') ?>"
                       data-category-id="<?= esc($categoryId, 'attr') ?>">

                        <span>
                            <?= sprintf('%02d', $index + 1) ?>
                            / <?= esc($label) ?>
                        </span>

                        <b>
                            <?= esc($categoryName) ?>
                        </b>

                        <i>
                            Explore collection ↗
                        </i>

                    </a>

                <?php endforeach; ?>

            <?php else: ?>

                <p class="no-products">
                    কোনো ক্যাটাগরি পাওয়া যায়নি।
                </p>

            <?php endif; ?>

        </div>


        <button class="category-arrow next"
                id="category-next"
                type="button"
                aria-label="Next categories">
            &#10095;
        </button>

    </div>

</section>


<!-- =========================================
     PRODUCTS SECTION
========================================= -->

<section class="section products-section" id="products">

    <div class="container">

        <div class="section-top">

            <div>

                <span class="eyebrow">
                    THE GHOR SAJI COLLECTION
                </span>

                <h2>
                   আপনার জীবনের প্রতিদিনের সঙ্গী
                </h2>

            </div>

            <p>
                <!-- Useful design. Reliable performance.<br>
                আপনার প্রতিদিনের পছন্দের কালেকশন। -->
                </p>
                
            <label class="search-box">

<span>⌕</span>

<input type="search"
       id="search"
       placeholder="পণ্য খুঁজুন..."
       aria-label="Search products">

</label>
            

        </div>


        <!-- Product Toolbar -->

        <div class="product-toolbar">

            <!-- Category Filters -->

            <div class="filter-pills" id="filter-pills">

                <button class="filter-pill active"
                        type="button"
                        data-filter="all">
                    সব পণ্য
                </button>


                <?php foreach ($categories as $category): ?>

                    <button class="filter-pill"
                            type="button"
                            data-filter="<?= esc($category['product_category_id'], 'attr') ?>">

                        <?= esc($category['category_name']) ?>

                    </button>

                <?php endforeach; ?>

            </div>


            <!-- Product Search -->
<!-- 
            <label class="search-box">

                <span>⌕</span>

                <input type="search"
                       id="search"
                       placeholder="পণ্য খুঁজুন..."
                       aria-label="Search products">

            </label> -->

        </div>


        <!-- =====================================
             PRODUCT LIST
        ====================================== -->

        <div class="products" id="product-list">

            <?php
            $hasProducts = false;
            ?>

            <?php if (!empty($products)): ?>

                <?php foreach ($products as $row): ?>

                    <?php

                    // Product stock

                    $stock = (float) ($row['total_stock'] ?? 0);

                    // Hide out-of-stock products

                    if ($stock <= 0) {
                        continue;
                    }

                    $hasProducts = true;


                    // Product information

                    $productId = $row['product_id'];

                    $productName = $row['product_name'];

                    $productSlug = trim($row['product_slug'] ?? '');

                    $categoryId = $row['product_category'];

                    $categoryName = trim(
                        $row['category_name'] ?? 'Home Essentials'
                    );

                    $brandName = $row['product_brand_name'] ?? '';

                    $sellingPrice = (float) $row['selling_unit_price'];


                    // Product image

                    $productImage = !empty($row['product_image'])
                        ? base_url('public/uploads/' . $row['product_image'])
                        : base_url('assets/images/product-placeholder.svg');


                    // Product details URL using slug

                    $productDetailUrl = !empty($productSlug)
                        ? site_url('shop/product/' . rawurlencode($productSlug))
                        : '';

                    ?>

                    <article class="product-card"

                             data-id="<?= esc($productId, 'attr') ?>"

                             data-name="<?= esc($productName, 'attr') ?>"

                             data-price="<?= esc($sellingPrice, 'attr') ?>"

                             data-stock="<?= esc($stock, 'attr') ?>"

                             data-category="<?= esc($categoryName, 'attr') ?>"

                             data-category-id="<?= esc($categoryId, 'attr') ?>"

                             data-brand="<?= esc($brandName, 'attr') ?>"

                             data-detail-url="<?= esc($productDetailUrl, 'attr') ?>">


                        <!-- Product Image -->

                        <div class="product-image-wrap">

                            <?php if (!empty($productDetailUrl)): ?>

                                <a href="<?= esc($productDetailUrl, 'attr') ?>">

                            <?php endif; ?>

                                <img class="product-image"
                                     src="<?= esc($productImage, 'attr') ?>"
                                     alt="<?= esc($productName, 'attr') ?>"
                                     loading="lazy"
                                     onerror="this.onerror=null;this.src='<?= esc(base_url('assets/images/product-placeholder.svg'), 'attr') ?>';">

                            <?php if (!empty($productDetailUrl)): ?>

                                </a>

                            <?php endif; ?>

                            <span class="stock-label">
                                স্টকে আছে
                            </span>

                        </div>


                        <!-- Product Information -->

                        <div class="product-info">

                            <span class="product-category">
                                <?= esc($categoryName) ?>
                            </span>


                            <h3>

                                <?php if (!empty($productDetailUrl)): ?>

                                    <a href="<?= esc($productDetailUrl, 'attr') ?>">
                                        <?= esc($productName) ?>
                                    </a>

                                <?php else: ?>

                                    <?= esc($productName) ?>

                                <?php endif; ?>

                            </h3>


                            <?php if (!empty($brandName)): ?>

                                <span class="product-brand">
                                    <?= esc($brandName) ?>
                                </span>

                            <?php endif; ?>


                            <!-- Price and Cart -->

                            <div class="product-bottom">

                                <strong>
                                    ৳<?= number_format($sellingPrice, 2) ?>
                                </strong>

                                <button type="button"
                                        class="add-to-cart"
                                        data-product-id="<?= esc($productId, 'attr') ?>"
                                        aria-label="Add <?= esc($productName, 'attr') ?> to cart">

                                    + Add to Cart

                                </button>

                            </div>

                        </div>

                    </article>

                <?php endforeach; ?>

            <?php endif; ?>


            <!-- No Products -->

            <?php if (!$hasProducts): ?>

                <div class="no-products">
                    এখনো কোনো পণ্য পাওয়া যায়নি।
                </div>

            <?php endif; ?>

        </div>


        <!-- No Search Results -->

        <p class="no-results"
           id="no-results"
           hidden>

            আপনার খোঁজের সঙ্গে মেলে এমন পণ্য পাওয়া যায়নি।

        </p>

    </div>

</section>


<!-- =========================================
     BRAND STORY
========================================= -->

<section class="story-section" id="about">

    <div class="story-inner">

        <span class="eyebrow light">
            A LITTLE MORE THOUGHT IN EVERY DETAIL
        </span>

        <h2>
            A home is made<br>
            in the <em>everyday moments.</em>
        </h2>

        <p>
            ঘরের ছোট ছোট মুহূর্তগুলোকে আরও সুন্দর করে তুলতে
            আমাদের বাছাই করা পণ্য।
        </p>

        <a href="#products" class="story-link">
            পণ্য দেখুন <span>→</span>
        </a>

    </div>

</section>


<!-- =========================================
     HOMEPAGE JAVASCRIPT
========================================= -->

<script>
document.addEventListener('DOMContentLoaded', function () {

    /* =====================================
       HERO SLIDESHOW
    ====================================== */

    const slides = document.querySelectorAll('.hero-slide');
    const dots = document.querySelectorAll('.hero-dot');

    const prevButton = document.getElementById('hero-prev');
    const nextButton = document.getElementById('hero-next');
    const pauseButton = document.getElementById('hero-pause');

    let currentSlide = 0;
    let slideInterval = null;
    let isPaused = false;


    function showSlide(index) {

        if (!slides.length) return;

        currentSlide = (index + slides.length) % slides.length;

        slides.forEach(function (slide, i) {

            slide.classList.toggle('active', i === currentSlide);

            slide.setAttribute(
                'aria-hidden',
                i === currentSlide ? 'false' : 'true'
            );

        });

        dots.forEach(function (dot, i) {

            dot.classList.toggle('active', i === currentSlide);

        });

    }


    function startSlider() {

        clearInterval(slideInterval);

        if (!isPaused && slides.length > 1) {

            slideInterval = setInterval(function () {

                showSlide(currentSlide + 1);

            }, 5000);

        }

    }


    if (prevButton) {

        prevButton.addEventListener('click', function () {

            showSlide(currentSlide - 1);
            startSlider();

        });

    }


    if (nextButton) {

        nextButton.addEventListener('click', function () {

            showSlide(currentSlide + 1);
            startSlider();

        });

    }


    dots.forEach(function (dot) {

        dot.addEventListener('click', function () {

            showSlide(Number(dot.dataset.slide));
            startSlider();

        });

    });


    if (pauseButton) {

        pauseButton.addEventListener('click', function () {

            isPaused = !isPaused;

            pauseButton.textContent = isPaused ? '▶' : 'Ⅱ';

            pauseButton.setAttribute(
                'aria-label',
                isPaused ? 'Play slideshow' : 'Pause slideshow'
            );

            startSlider();

        });

    }


    showSlide(0);
    startSlider();


    /* =====================================
       CATEGORY FILTER + PRODUCT SEARCH
    ====================================== */

    const filterButtons = document.querySelectorAll('.filter-pill');

    const productCards = document.querySelectorAll('.product-card');

    const searchInput = document.getElementById('search');

    const noResults = document.getElementById('no-results');

    let activeCategory = 'all';


    function filterProducts() {

        const searchText = searchInput
            ? searchInput.value.trim().toLowerCase()
            : '';

        let visibleCount = 0;


        productCards.forEach(function (card) {

            const cardCategory = card.dataset.categoryId || '';

            const productName = (card.dataset.name || '').toLowerCase();

            const categoryName = (card.dataset.category || '').toLowerCase();

            const brandName = (card.dataset.brand || '').toLowerCase();


            const categoryMatch =
                activeCategory === 'all' ||
                cardCategory === activeCategory;


            const searchMatch =
                productName.includes(searchText) ||
                categoryName.includes(searchText) ||
                brandName.includes(searchText);


            const visible = categoryMatch && searchMatch;

            card.style.display = visible ? '' : 'none';

            if (visible) {
                visibleCount++;
            }

        });


        if (noResults) {
            noResults.hidden = visibleCount !== 0;
        }

    }


    function setActiveCategory(categoryId) {

        activeCategory = String(categoryId || 'all');

        filterButtons.forEach(function (button) {

            button.classList.toggle(
                'active',
                button.dataset.filter === activeCategory
            );

        });

        filterProducts();

    }


    filterButtons.forEach(function (button) {

        button.addEventListener('click', function () {

            setActiveCategory(button.dataset.filter);

        });

    });


    if (searchInput) {

        searchInput.addEventListener('input', filterProducts);

    }


    /* =====================================
       CATEGORY CARDS
    ====================================== */

    const categoryCards = document.querySelectorAll(
        '.category-card[data-category-id]'
    );


    categoryCards.forEach(function (card) {

        card.addEventListener('click', function () {

            const categoryId = card.dataset.categoryId;

            setActiveCategory(categoryId);

        });

    });


    /* =====================================
       HERO CATEGORY LINKS
    ====================================== */

    const heroCategoryLinks = document.querySelectorAll(
        '[data-category-link]:not(.category-card)'
    );


    heroCategoryLinks.forEach(function (link) {

        link.addEventListener('click', function () {

            const categoryName = (
                link.dataset.categoryLink || ''
            ).trim().toLowerCase();


            const matchedCategory = Array.from(categoryCards).find(
                function (card) {

                    return (
                        (card.dataset.categoryLink || '')
                            .trim()
                            .toLowerCase() === categoryName
                    );

                }
            );


            if (matchedCategory) {

                setActiveCategory(matchedCategory.dataset.categoryId);

            }

        });

    });


    /* =====================================
       CATEGORY CAROUSEL
    ====================================== */

    const categoryTrack = document.getElementById('category-track');

    const categoryPrev = document.getElementById('category-prev');

    const categoryNext = document.getElementById('category-next');


    function scrollCategories(direction) {

        if (!categoryTrack) return;

        const firstCard = categoryTrack.querySelector('.category-card');

        const scrollAmount = firstCard
            ? firstCard.offsetWidth + 20
            : 250;


        categoryTrack.scrollBy({

            left: direction * scrollAmount,

            behavior: 'smooth'

        });

    }


    if (categoryPrev) {

        categoryPrev.addEventListener('click', function () {

            scrollCategories(-1);

        });

    }


    if (categoryNext) {

        categoryNext.addEventListener('click', function () {

            scrollCategories(1);

        });

    }

});
</script>


<?= $this->endSection(); ?>
