<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <meta name="description" content="ঘরসাজি - আপনার ঘরের প্রতিদিনের প্রয়োজনীয় Kitchenware, Home Appliances, Baby & Kids, Electronics এবং Lifestyle Products কিনুন সাশ্রয়ী মূল্যে।">
  <title> ঘরসাজি | আপনার ঘর, আপনার পছন্দ</title>
  <link rel="preconnect" href="https://fonts.googleapis.com">
  <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
  <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.2/css/all.min.css">
  <link href="https://fonts.googleapis.com/css2?family=Hind+Siliguri:wght@400;500;600;700&family=Nunito+Sans:wght@400;600;700;800&family=Playfair+Display:wght@600;700&display=swap" rel="stylesheet">

  <link rel="stylesheet" href="<?= base_url('assets/css/style.css') ?>">
</head>
<body>
  <div class="announcement">প্রতিদিনের ঘরের প্রয়োজনীয় পণ্য <span>•</span> সারা বাংলাদেশে ডেলিভারি</div>
  <header class="site-header">
    <a class="brand" href="<?= base_url('/')?>"><span class="brand-mark"><img src="<?= base_url('assets/images/logo.png')?>"></span><span>ঘর<span class="brand-accent">সাজি</span><small>আপনার ঘর, আপনার পছন্দ</small></span></a>
    <button class="menu-toggle" id="menu-toggle" aria-label="Toggle navigation">☰</button>
    <nav id="main-nav"><a href="<?= base_url('/')?>">হোম</a><a href="#categories">ক্যাটাগরি</a><a href="#products">শপ</a><a href="#about">আমাদের সম্পর্কে</a><a href="#footer">যোগাযোগ</a>
 
 
    <!------------------------------------------------------------------------------------->
 <?php if (session()->get('shop_customer_logged_in')): ?>

<div class="customer-account">

    <a href="<?= site_url('shop/account') ?>" class="account-link">
        <i class="fas fa-user-circle"></i>
        <span>My Account</span>
    </a>

    <form action="<?= site_url('shop/logout') ?>" method="post"
          onsubmit="return confirm('আপনি কি Logout করতে চান?');">
        <?= csrf_field() ?>

        <button type="submit" class="logout-link">
            <i class="fas fa-sign-out-alt"></i>
            <span>Logout</span>
        </button>
    </form>

</div>

<?php else: ?>

<a href="<?= site_url('shop/login') ?>" class="login-link">
    <i class="fas fa-user"></i>
    <span>Login / Sign Up</span>
</a>

<?php endif; ?>
 <!------------------------------------------------------------------------------------------------>
    
  </nav>
    <button class="header-cart" id="cart-toggle" aria-label="Open shopping cart"><span class="cart-icon">🛒</span><span>Cart</span><b id="cart-count">0</b></button>
  </header>



  <main>
    <?= $this->renderSection('content') ?>
  </main>

  

<!-- <footer id="footer"><div class="footer-main"><a class="brand footer-brand" href="#home"><span class="brand-mark">H</span><span>home<span class="brand-accent">kitchen</span><small>THE ART OF EVERYDAY LIVING</small></span></a><p>Thoughtful essentials for a home<br>you love spending time in.</p><div class="footer-links"><a href="#products">Shop</a><a href="#categories">Categories</a><a href="#about">Our story</a></div></div><div class="footer-bottom"><span>© <span id="year"></span> HomeKitchen. All rights reserved.</span><span>Designed for everyday living.</span></div></footer> -->


<footer id="footer">
  <div class="footer-main">

    <a class="brand footer-brand" href="<?= base_url('/') ?>">
      <span class="brand-mark">
        <img src="<?= base_url('assets/images/logo.png') ?>" alt="GHOR SAJI">
      </span>

      <span>
        ঘর<span class="brand-accent">সাজি</span>
        <small>আপনার ঘর, আপনার পছন্দ</small>
      </span>
    </a>

    <p>
      আপনার প্রতিদিনের ঘরের প্রয়োজনীয় পণ্য।
      <br>
      মানসম্মত পণ্য, সাশ্রয়ী মূল্য ও বিশ্বস্ত সেবা।
    </p>

    <div class="footer-links">
      <a href="#products">শপ</a>
      <a href="#categories">ক্যাটাগরি</a>
      <a href="#about">আমাদের সম্পর্কে</a>
      <a href="#footer">যোগাযোগ</a>
    </div>

  </div>

  <div class="footer-bottom">
    <span>
      © <span id="year"></span> GHOR SAJI.
      All rights reserved.
    </span>
    <span>আপনার ঘর, আপনার পছন্দ।</span>
  </div>
</footer>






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
    <div class="checkout-head"><div><!--<h2 id="checkout-title">Checkout</h2>--><p>ডেলিভারির তথ্য দিন।</p></div><button class="icon-close" id="close-checkout">×</button></div>
    <form id="checkout-form"><?= csrf_field() ?>
      <div class="checkout-layout"><div class="checkout-fields">
        <!-- <h3>Delivery information</h3> -->
        <label>আপনার নাম <input  type="text" name="name" id="checkoutName" autocomplete="name" required placeholder="পূর্ণ নাম"></label>
        <div class="form-row"><label>মোবাইল নম্বর <input type="text" name="phone" id="checkoutPhone" autocomplete="phone" required pattern="[0-9+ -]{8,16}" placeholder="01XXXXXXXXX"></label>
        <label>Email <input name="email" type="email" id="checkoutEmail" autocomplete="email" placeholder="name@example.com"></label></div>
        <label>সম্পূর্ণ ঠিকানা <textarea name="address" id="checkoutAddress" rows="3" required placeholder="বাসা, রোড, এলাকা ও পরিচিত স্থান"></textarea></label>
        <div class="form-row"><label>শহর / জেলা <input name="city" type="text" id="checkoutCity" required placeholder="যেমন: ঢাকা"></label>
        <label>Postcode <input name="postcode" type="text" id="checkoutPostcode" placeholder="Postcode"></label></div>
        <!-- <h3 class="payment-title">Payment method</h3> -->
        <!-- <label class="payment-option"><input type="radio" name="payment" value="Cash on Delivery" checked><span><b>Cash on Delivery</b><small>পণ্য হাতে পেয়ে মূল্য পরিশোধ করুন</small></span></label> -->
        <!-- <label class="payment-option"><input type="radio" name="payment" value="Mobile payment on confirmation"><span><b>bKash / Nagad</b><small>অর্ডার নিশ্চিত হলে পেমেন্টের তথ্য জানানো হবে</small></span></label> -->
      
      
        <h3 class="payment-title">Payment method</h3>

<div id="normal-payment">

    <label class="payment-option">
        <input type="radio"
               name="payment"
               value="Cash on Delivery"
               checked>
        <span>
            <b>Cash on Delivery</b>
            <small>পণ্য হাতে পেয়ে মূল্য পরিশোধ করুন</small>
        </span>
    </label>

</div>

<div id="gift-payment" hidden>

    <label class="payment-option">
        <input type="radio"
               name="payment"
               value="bKash"
               id="gift-bkash">

        <span>
            <b>💳 bKash Payment</b>
            <small>উপহার পাঠানোর জন্য অগ্রিম bKash পেমেন্ট করতে হবে।</small>
        </span>
    </label>

    <p class="gift-payment-note">
        🎁 Gift orders require advance bKash payment.
    </p>

</div>
      
      
      
      
      
        <label class="order-notes">অর্ডার নোট (ঐচ্ছিক)<textarea name="notes" rows="2" placeholder="ডেলিভারি সংক্রান্ত নির্দেশনা"></textarea></label>
      </div>
      
     <!--============= GIFT DELIVERY OPTION  Start --> 

              <div class="gift-option-box">

                  <label class="gift-checkbox">
                      <input type="checkbox" id="send-as-gift" name="is_gift" value="1">

                      <span class="gift-icon">🎁</span>

                      <span>
                          <strong>Send as a Gift</strong>
                          <small>অন্য কাউকে উপহার হিসেবে পণ্য পাঠান</small>
                      </span>
                  </label>

                  <div id="gift-details" class="gift-details" hidden>

                      <h3>🎁 Gift Recipient Information</h3>

                      <label>
                          Recipient Name
                          <input type="text" name="gift_name"
                                placeholder="যার কাছে উপহার পাঠাবেন">
                      </label>

                      <label>
                          Recipient Mobile Number
                          <input type="tel" name="gift_phone"
                                placeholder="01XXXXXXXXX">
                      </label>

                      <label>
                          Gift Delivery Address
                          <textarea name="gift_address" rows="3"
                                    placeholder="সম্পূর্ণ ডেলিভারি ঠিকানা"></textarea>
                      </label>

                      <label>
                          Gift Message (Optional)
                          <textarea name="gift_message" rows="2"
                                    placeholder="আপনার শুভেচ্ছা বার্তা লিখুন..."></textarea>
                      </label>

                      <label class="gift-checkbox">
                          <input type="checkbox" name="gift_wrapping" value="1">
                          <span>🎀 Gift Wrapping (ঐচ্ছিক)</span>
                      </label>

                  </div>

              </div>

     <!--============= GIFT DELIVERY OPTION  END  --> 
    
      
      <aside class="order-summary"><h3>Order summary</h3><div id="checkout-items"></div><div class="summary-line"><span>Subtotal</span><b>৳<span id="checkout-subtotal">0</span></b></div><div class="summary-line"><span>Delivery</span><span>পরে নিশ্চিত হবে</span></div><div class="summary-total"><span>Total</span><b>৳<span id="checkout-total">0</span></b></div><button class="btn btn-dark place-order" type="submit">অর্ডার নিশ্চিত করুন <span>→</span></button><small><!--ডেমো: অর্ডারটি সার্ভারে সংরক্ষণ করা হবে না।--></small></aside></div>
    
    </form>
  </section>
</div>
<div class="toast" id="toast" role="status" aria-live="polite"></div>





<script src="<?php echo base_url('assets/js/jquery-3.3.1.min.js') ?>"></script>


<script>
    window.ONLINE_ORDER_URL = "<?= site_url('online-order/place') ?>";
    window.ONLINE_ORDER_SUCCESS_URL = "<?= site_url('online-order/success') ?>";

        // Customer Profile URL (Checkout Auto-fill)
    window.ONLINE_ORDER_PROFILE_URL = "<?= site_url('online-order/profile') ?>";

    window.SHOP_CUSTOMER_LOGGED_IN = <?= session()->get('shop_customer_logged_in') ? 'true' : 'false' ?>;

    window.SHOP_LOGIN_URL = "<?= site_url('shop/login') ?>";
</script>




<script src="<?= base_url('assets/js/app.js') ?>"></script>

<script>


// ============================================
// GHOR SAJI - CHECKOUT CUSTOMER PROFILE AUTO FILL
// ============================================

function loadCustomerDeliveryProfile() {

    if (!window.SHOP_CUSTOMER_LOGGED_IN) {
        return;
    }

    $.ajax({
        url: window.ONLINE_ORDER_PROFILE_URL,
        type: "GET",
        dataType: "json",

        success: function (response) {

            if (!response.status || !response.profile) {
                console.error("Customer profile not found.");
                return;
            }

            const profile = response.profile;

            // Auto-fill customer delivery information
            $("#checkoutName").val(profile.name || "");
            $("#checkoutPhone").val(profile.phone || "");
            $("#checkoutEmail").val(profile.email || "");
            $("#checkoutAddress").val(profile.address || "");
            $("#checkoutCity").val(profile.city || "");
            $("#checkoutPostcode").val(profile.postcode || "");

        },

        error: function (xhr) {

            console.error(
                "Customer profile loading failed:",
                xhr.responseText
            );

        }
    });
}






// ============================================
// CHECKOUT LOGIN CHECK + PROFILE AUTO FILL
// ============================================

document.addEventListener('click', function (e) {

    const checkoutButton = e.target.closest('#checkout-open');

    if (!checkoutButton) {
        return;
    }

    // Customer is not logged in
    if (!window.SHOP_CUSTOMER_LOGGED_IN) {

        e.preventDefault();
        e.stopPropagation();
        e.stopImmediatePropagation();

        window.location.href = window.SHOP_LOGIN_URL;

        return;
    }

    // Customer is logged in
    // Load saved delivery information from database
    loadCustomerDeliveryProfile();

}, true);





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

/////Gift Js
document.addEventListener('DOMContentLoaded', function () {

const giftCheckbox = document.getElementById('send-as-gift');
const giftDetails = document.getElementById('gift-details');

const normalPayment = document.getElementById('normal-payment');
const giftPayment = document.getElementById('gift-payment');

const giftBkash = document.getElementById('gift-bkash');

const paymentRadios = document.querySelectorAll(
    'input[name="payment"]'
);

if (!giftCheckbox) return;

const giftInputs = giftDetails.querySelectorAll(
    'input:not([type="checkbox"]), textarea'
);

function toggleGiftDetails() {

    const isGift = giftCheckbox.checked;

    // Show / Hide Gift Information
    giftDetails.hidden = !isGift;

    giftInputs.forEach(function (input) {

        input.disabled = !isGift;

        input.required = isGift &&
            input.name !== 'gift_message';

    });

    // Switch Payment Method
    normalPayment.hidden = isGift;
    giftPayment.hidden = !isGift;

    paymentRadios.forEach(function (radio) {

        radio.disabled = isGift
            ? radio !== giftBkash
            : radio === giftBkash;

    });

    if (isGift) {

        giftBkash.checked = true;

    } else {

        document.querySelector(
            'input[name="payment"][value="Cash on Delivery"]'
        ).checked = true;

    }

}

giftCheckbox.addEventListener('change', toggleGiftDetails);

toggleGiftDetails();

});

</script>


</body>
</html>