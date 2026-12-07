const ORDER_URL = window.ONLINE_ORDER_URL || "";
const ORDER_SUCCESS_URL = window.ONLINE_ORDER_SUCCESS_URL || "";

$(function () {
  "use strict";

  // =====================================================
  // 1. CONFIGURATION
  // =====================================================

  const CART_KEY = "ghorsaji_cart_v1";
  const FREE_SHIPPING_TARGET = 3000;

  // Set these from your CodeIgniter layout if not defined.
  const ORDER_URL = window.ONLINE_ORDER_URL || "";
  const ORDER_SUCCESS_URL = window.ONLINE_ORDER_SUCCESS_URL || "";

  let cart = {};
  let toastTimer = null;
  let slideTimer = null;
  let categoryTimer = null;

  let currentSlide = 0;
  let paused = false;

  const $drawer = $("#cart-drawer");

  // =====================================================
  // 2. LOAD SAVED CART
  // =====================================================

  try {
      cart = JSON.parse(
          localStorage.getItem(CART_KEY) || "{}"
      ) || {};
  } catch (error) {
      cart = {};
  }

  // Remove invalid cart records.
  Object.keys(cart).forEach(function (id) {
      const product = cart[id];

      if (
          !product ||
          !product.id ||
          Number(product.qty) <= 0 ||
          Number(product.stock) <= 0
      ) {
          delete cart[id];
      } else {
          product.qty = Math.min(
              Number(product.qty),
              Number(product.stock)
          );

          product.price = Number(product.price) || 0;
      }
  });

  // =====================================================
  // 3. COMMON FUNCTIONS
  // =====================================================

  function money(amount) {
      return Number(amount || 0).toLocaleString("en-BD", {
          minimumFractionDigits: 2,
          maximumFractionDigits: 2
      });
  }

  function escapeHtml(value) {
      return String(value ?? "").replace(/[&<>"']/g, function (char) {
          return {
              "&": "&amp;",
              "<": "&lt;",
              ">": "&gt;",
              '"': "&quot;",
              "'": "&#39;"
          }[char];
      });
  }

  function normalizeText(value) {
      return String(value || "")
          .trim()
          .toLowerCase();
  }

  function saveCart() {
      try {
          localStorage.setItem(
              CART_KEY,
              JSON.stringify(cart)
          );
      } catch (error) {
          showToast("কার্ট সংরক্ষণ করা যায়নি।");
      }
  }

  function totalQty() {
      return Object.values(cart).reduce(function (sum, product) {
          return sum + Number(product.qty || 0);
      }, 0);
  }

  function subtotal() {
      return Object.values(cart).reduce(function (sum, product) {
          return sum +
              Number(product.qty || 0) *
              Number(product.price || 0);
      }, 0);
  }

  // =====================================================
  // 4. TOAST MESSAGE
  // =====================================================

  function showToast(message) {

      const $toast = $("#toast");

      if (!$toast.length) {
          console.log(message);
          return;
      }

      $toast.text(message).addClass("show");

      clearTimeout(toastTimer);

      toastTimer = setTimeout(function () {
          $toast.removeClass("show");
      }, 2200);
  }

  // =====================================================
  // 5. CART DRAWER
  // =====================================================

  function openCart() {

      $drawer
          .addClass("open")
          .attr("aria-hidden", "false");

      $("#drawer-backdrop").addClass("show");

      $("body").css("overflow", "hidden");

  }

  function closeCart() {

      $drawer
          .removeClass("open")
          .attr("aria-hidden", "true");

      $("#drawer-backdrop").removeClass("show");

      if (!$("#checkout-backdrop").hasClass("show")) {
          $("body").css("overflow", "");
      }

  }

  // =====================================================
  // 6. RENDER CART
  // =====================================================

  function renderCart() {

      const items = Object.values(cart);

      const quantity = totalQty();
      const total = subtotal();

      $("#cart-count").text(quantity);

      $("#drawer-count").text("(" + quantity + ")");

      $("#cart-subtotal").text(money(total));

      $("#cart-items").empty();


      items.forEach(function (product) {

          $("#cart-items").append(`

              <div class="cart-row"
                   data-id="${escapeHtml(product.id)}">

                   <img
                   src="${escapeHtml(product.image || '')}"
                   alt="${escapeHtml(product.name)}"
                   onerror="this.onerror=null;this.src='<?= base_url('assets/images/product-placeholder.svg') ?>';"
               >

                  <div class="cart-product-info">

                      <h4>
                          ${escapeHtml(product.name)}
                      </h4>

                      <div class="price">
                          ৳${money(product.price)}
                      </div>

                      <div class="qty-control">

                          <button
                              type="button"
                              class="qty-minus"
                              aria-label="Decrease quantity">
                              −
                          </button>

                          <span>
                              ${Number(product.qty)}
                          </span>

                          <button
                              type="button"
                              class="qty-plus"
                              aria-label="Increase quantity">
                              +
                          </button>

                      </div>

                  </div>

                  <button
                      type="button"
                      class="remove-item">
                      Remove
                  </button>

              </div>

          `);

      });


      $("#cart-empty").toggle(items.length === 0);

      $("#drawer-bottom").toggle(items.length > 0);


      // Free Shipping Progress

      const percent = Math.min(
          100,
          (total / FREE_SHIPPING_TARGET) * 100
      );

      $("#shipping-progress").css(
          "width",
          percent + "%"
      );

      $("#shipping-message").text(

          total >= FREE_SHIPPING_TARGET

              ? "ধন্যবাদ! আপনার কার্টে ৳৩,০০০ বা তার বেশি পণ্য আছে।"

              : "৳" +
                money(FREE_SHIPPING_TARGET - total) +
                " আরও যোগ করলে ৳৩,০০০ হবে।"

      );

      saveCart();

  }

  // =====================================================
  // 7. FLYING PRODUCT IMAGE ANIMATION
  // =====================================================

  function animateToCart(imgElement) {

      if (!imgElement) return;

      const cartButton = document.querySelector("#cart-toggle");

      if (!cartButton) return;

      const start = imgElement.getBoundingClientRect();

      const target = cartButton.getBoundingClientRect();

      const img = document.createElement("img");

      img.src = imgElement.currentSrc || imgElement.src;

      img.className = "fly-image";

      Object.assign(img.style, {

          position: "fixed",

          left: start.left + "px",

          top: start.top + "px",

          width: Math.max(40, start.width) + "px",

          height: Math.max(40, start.height) + "px",

          objectFit: "cover",

          borderRadius: "8px",

          zIndex: "99999",

          pointerEvents: "none",

          transition: "all 0.75s cubic-bezier(.45,-0.2,.8,.5)"

      });

      document.body.appendChild(img);

      requestAnimationFrame(function () {

          requestAnimationFrame(function () {

              img.style.left =
                  (target.left + target.width / 2) + "px";

              img.style.top =
                  (target.top + target.height / 2) + "px";

              img.style.width = "20px";

              img.style.height = "20px";

              img.style.opacity = "0.2";

              img.style.transform = "rotate(360deg)";

          });

      });

      setTimeout(function () {
          img.remove();
      }, 850);

  }

  // =====================================================
  // 8. ADD PRODUCT TO CART
  // =====================================================

  function addProduct(card) {

    if (!card) return;

    const $card = $(card);

    const id = String(
        $card.attr("data-id") || ""
    );

    const stock = Number(
        $card.attr("data-stock")
    ) || 0;

    const name = String(
        $card.attr("data-name") || ""
    );

    const price = Number(
        $card.attr("data-price")
    ) || 0;

    // Get image from data-image first.
    // Fallback to homepage product image.
    // Then fallback to product details main image.
    const image =
        $card.attr("data-image") ||
        $card.find(".product-image").attr("src") ||
        $card.find("#mainProductImage").attr("src") ||
        "";

    if (!id || stock < 1) {

        showToast("এই পণ্যটি বর্তমানে স্টকে নেই।");

        return;
    }

    if (!cart[id]) {

        cart[id] = {

            id: id,

            name: name,

            price: price,

            image: image,

            qty: 0,

            stock: stock

        };

    } else {

        cart[id].stock = stock;

        cart[id].price = price;

        cart[id].name = name;

        // Update image if a valid image is available
        if (image) {
            cart[id].image = image;
        }

    }

    if (cart[id].qty >= stock) {

        showToast("স্টকের চেয়ে বেশি পণ্য যোগ করা যাবে না।");

        return;
    }

    cart[id].qty++;

    // Flying image animation
    const animationImage =
        $card.find(".product-image")[0] ||
        $card.find("#mainProductImage")[0];

    if (animationImage) {
        animateToCart(animationImage);
    }

    renderCart();

    showToast("পণ্যটি কার্টে যোগ হয়েছে!");

}



  // Add to Cart Button

  $(document).on("click", ".add-to-cart", function (event) {

      event.preventDefault();

      event.stopPropagation();

      const productCard = $(this)
          .closest(".product-card")[0];

      addProduct(productCard);

  });

  // =====================================================
  // 9. CART QUANTITY CONTROLS
  // =====================================================

  $("#cart-items").on("click", ".qty-plus", function () {

      const id = String(
          $(this).closest(".cart-row").attr("data-id")
      );

      if (!cart[id]) return;

      if (cart[id].qty < cart[id].stock) {

          cart[id].qty++;

      } else {

          showToast("স্টকের চেয়ে বেশি পণ্য যোগ করা যাবে না।");

      }

      renderCart();

  });


  $("#cart-items").on("click", ".qty-minus", function () {

      const id = String(
          $(this).closest(".cart-row").attr("data-id")
      );

      if (!cart[id]) return;

      cart[id].qty--;

      if (cart[id].qty <= 0) {
          delete cart[id];
      }

      renderCart();

  });


  $("#cart-items").on("click", ".remove-item", function () {

      const id = String(
          $(this).closest(".cart-row").attr("data-id")
      );

      delete cart[id];

      renderCart();

  });

  // =====================================================
  // 10. CART OPEN / CLOSE
  // =====================================================

  $("#cart-toggle").on("click", function (event) {

      event.preventDefault();

      openCart();

  });


  $("#close-cart, #drawer-backdrop, #continue-shopping").on(
      "click",
      function () {

          closeCart();

      }
  );


  // =====================================================
  // 11. CHECKOUT
  // =====================================================

  $("#checkout-open").on("click", function () {

      if (!totalQty()) {

          showToast("আপনার কার্ট খালি।");

          return;

      }

      renderCheckout();

      $("#checkout-backdrop").addClass("show");

      $("body").css("overflow", "hidden");

  });


  $("#close-checkout").on("click", function () {

      $("#checkout-backdrop").removeClass("show");

      if (!$drawer.hasClass("open")) {
          $("body").css("overflow", "");
      }

  });


  $("#checkout-backdrop").on("click", function (event) {

      if (event.target === this) {

          $(this).removeClass("show");

          if (!$drawer.hasClass("open")) {
              $("body").css("overflow", "");
          }

      }

  });


  // =====================================================
  // 12. RENDER CHECKOUT SUMMARY
  // =====================================================

  function renderCheckout() {

      $("#checkout-items").empty();

      Object.values(cart).forEach(function (product) {

          $("#checkout-items").append(`

              <div class="summary-product">

                  <span>

                      ${escapeHtml(product.name)}
                      × ${Number(product.qty)}

                  </span>

                  <b>
                      ৳${money(
                          product.price * product.qty
                      )}
                  </b>

              </div>

          `);

      });


      $("#checkout-subtotal, #checkout-total").text(
          money(subtotal())
      );

  }

  // =====================================================
  // 13. SUBMIT ORDER TO CODEIGNITER 4
  // =====================================================

  $("#checkout-form").on("submit", function (event) {

      event.preventDefault();

      if (!totalQty()) {

          showToast("আপনার কার্ট খালি।");

          return;

      }

      if (!ORDER_URL || !ORDER_SUCCESS_URL) {

          showToast("Checkout URL configure করা হয়নি।");

          console.error("Order URLs are missing.");

          return;

      }


      const form = this;

      const $submit = $(form).find('[type="submit"]');


      const order = Object.fromEntries(
          new FormData(form).entries()
      );


      order.items = Object.values(cart).map(function (product) {

          return {

              product_id: product.id,

              quantity: product.qty,

              unit_price: product.price

          };

      });


      $submit
          .prop("disabled", true)
          .text("অর্ডার সংরক্ষণ হচ্ছে...");


      $.ajax({

          url: ORDER_URL,

          type: "POST",

          data: order,

          dataType: "json",

          headers: {
              "X-Requested-With": "XMLHttpRequest"
          },


          success: function (response) {

              if (response.status && response.sales_id) {

                  cart = {};

                  saveCart();

                  renderCart();

                  form.reset();

                  $("#checkout-backdrop").removeClass("show");

                  closeCart();

                  window.location.href =
                      ORDER_SUCCESS_URL +
                      "/" +
                      encodeURIComponent(response.sales_id);

              } else {

                  showToast(
                      response.message ||
                      "অর্ডার করা যায়নি।"
                  );

              }

          },


          error: function (xhr) {

              const message =
                  xhr.responseJSON?.message ||
                  "সার্ভারে সমস্যা হয়েছে। আবার চেষ্টা করুন।";

              showToast(message);

              console.error(
                  "Order submission error:",
                  xhr.responseText
              );

          },


          complete: function () {

              $submit
                  .prop("disabled", false)
                  .text("অর্ডার নিশ্চিত করুন");

          }

      });

  });

  // =====================================================
  // 14. PRODUCT CATEGORY FILTER
  // Category ID Based
  // =====================================================

  function applyFilters() {

      const filter = String(

          $(".filter-pill.active").attr("data-filter") || "all"

      );

      const query = normalizeText(
          $("#search").val()
      );

      let visible = 0;


      $(".product-card").each(function () {

          const $product = $(this);

          const categoryId = String(
              $product.attr("data-category-id") || ""
          );

          const name = normalizeText(
              $product.attr("data-name")
          );

          const category = normalizeText(
              $product.attr("data-category")
          );

          const brand = normalizeText(
              $product.attr("data-brand")
          );


          const categoryMatch =
              filter === "all" ||
              categoryId === filter;


          const searchMatch =
              !query ||
              name.includes(query) ||
              category.includes(query) ||
              brand.includes(query);


          const show =
              categoryMatch && searchMatch;


          $product.toggle(show);

          if (show) {
              visible++;
          }

      });


      $("#no-results").prop(
          "hidden",
          visible > 0
      );

  }


  // Filter Button

  $(document).on("click", ".filter-pill", function () {

      $(".filter-pill").removeClass("active");

      $(this).addClass("active");

      applyFilters();

  });


  // Product Search

  $("#search").on("input", function () {

      applyFilters();

  });


  // =====================================================
  // 15. CATEGORY CARD CLICK
  // =====================================================

  $(document).on(
      "click",
      ".category-card[data-category-id]",
      function (event) {

          event.preventDefault();

          const categoryId = String(
              $(this).attr("data-category-id")
          );

          const $filter = $(".filter-pill").filter(function () {

              return String(
                  $(this).attr("data-filter")
              ) === categoryId;

          });


          $("#search").val("");

          if ($filter.length) {

              $filter.trigger("click");

          } else {

              $('.filter-pill[data-filter="all"]').trigger("click");

          }


          const productSection =
              document.querySelector("#products");

          if (productSection) {

              productSection.scrollIntoView({

                  behavior: "smooth",

                  block: "start"

              });

          }

      }
  );


  // =====================================================
  // 16. HERO CATEGORY LINKS
  // =====================================================

  $(document).on(
      "click",
      ".hero-slide [data-category-link]",
      function (event) {

          event.preventDefault();

          const categoryName = normalizeText(
              $(this).attr("data-category-link")
          );


          const $categoryCard = $(".category-card").filter(
              function () {

                  return normalizeText(
                      $(this).attr("data-category-link")
                  ) === categoryName;

              }
          ).first();


          if ($categoryCard.length) {

              $categoryCard.trigger("click");

          } else {

              $('.filter-pill[data-filter="all"]').trigger("click");

              $("#products")[0]?.scrollIntoView({
                  behavior: "smooth"
              });

          }

      }
  );

  // =====================================================
  // 17. CATEGORY CAROUSEL
  // =====================================================

  const categoryTrack =
      document.getElementById("category-track");

  const categoryPrev =
      document.getElementById("category-prev");

  const categoryNext =
      document.getElementById("category-next");


  function getCategoryDistance() {

      if (!categoryTrack) return 0;

      const card = categoryTrack.querySelector(
          ".category-card"
      );

      if (!card) return 0;

      const style = window.getComputedStyle(categoryTrack);

      const gap =
          parseFloat(style.columnGap || style.gap) || 0;

      return card.getBoundingClientRect().width + gap;

  }


  function moveCategory(direction) {

      if (!categoryTrack) return;

      const distance = getCategoryDistance();

      if (!distance) return;

      categoryTrack.scrollBy({

          left: direction * distance,

          behavior: "smooth"

      });

  }


  if (categoryNext) {

      categoryNext.addEventListener("click", function () {

          moveCategory(1);

      });

  }


  if (categoryPrev) {

      categoryPrev.addEventListener("click", function () {

          moveCategory(-1);

      });

  }


  function stopCategorySlide() {

      clearInterval(categoryTimer);

  }


  function startCategorySlide() {

      stopCategorySlide();

      if (!categoryTrack) return;

      if (
          window.matchMedia(
              "(prefers-reduced-motion: reduce)"
          ).matches
      ) {
          return;
      }


      categoryTimer = setInterval(function () {

          const maxScroll =
              categoryTrack.scrollWidth -
              categoryTrack.clientWidth;


          if (maxScroll <= 5) return;


          if (
              categoryTrack.scrollLeft >= maxScroll - 5
          ) {

              categoryTrack.scrollTo({

                  left: 0,

                  behavior: "smooth"

              });

          } else {

              moveCategory(1);

          }

      }, 3500);

  }


  if (categoryTrack) {

      categoryTrack.addEventListener(
          "mouseenter",
          stopCategorySlide
      );

      categoryTrack.addEventListener(
          "mouseleave",
          startCategorySlide
      );

      categoryTrack.addEventListener(
          "touchstart",
          stopCategorySlide,
          { passive: true }
      );

      categoryTrack.addEventListener(
          "touchend",
          startCategorySlide,
          { passive: true }
      );

      categoryTrack.addEventListener(
          "focusin",
          stopCategorySlide
      );

      categoryTrack.addEventListener(
          "focusout",
          startCategorySlide
      );

      startCategorySlide();

  }

  // =====================================================
  // 18. HERO SLIDESHOW
  // Single Initialization
  // =====================================================

  const slides = $(".hero-slide");

  const dots = $(".hero-dot");


  function showSlide(index) {

      if (!slides.length) return;

      currentSlide = (
          index + slides.length
      ) % slides.length;


      slides
          .removeClass("active")
          .attr("aria-hidden", "true");


      slides
          .eq(currentSlide)
          .addClass("active")
          .attr("aria-hidden", "false");


      dots
          .removeClass("active")
          .attr("aria-current", "false");


      dots
          .eq(currentSlide)
          .addClass("active")
          .attr("aria-current", "true");

  }


  function startSlideshow() {

      clearInterval(slideTimer);

      if (paused || slides.length <= 1) return;

      if (
          window.matchMedia(
              "(prefers-reduced-motion: reduce)"
          ).matches
      ) {
          return;
      }


      slideTimer = setInterval(function () {

          showSlide(currentSlide + 1);

      }, 5000);

  }


  $("#hero-next").on("click", function () {

      showSlide(currentSlide + 1);

      startSlideshow();

  });


  $("#hero-prev").on("click", function () {

      showSlide(currentSlide - 1);

      startSlideshow();

  });


  dots.on("click", function () {

      showSlide(Number($(this).data("slide")));

      startSlideshow();

  });


  $("#hero-pause").on("click", function () {

      paused = !paused;

      $(this).text(paused ? "▶" : "Ⅱ");

      $(this).attr(
          "aria-label",
          paused ? "Play slideshow" : "Pause slideshow"
      );

      startSlideshow();

  });


  showSlide(0);

  startSlideshow();


  // =====================================================
  // 19. MOBILE MENU
  // =====================================================

  $("#menu-toggle").on("click", function () {

      $("#main-nav").toggleClass("open");

  });


  $("#main-nav a").on("click", function () {

      $("#main-nav").removeClass("open");

  });


  // =====================================================
  // 20. CURRENT YEAR
  // =====================================================

  $("#year").text(new Date().getFullYear());


  // =====================================================
  // 21. INITIALIZE CART
  // =====================================================

  renderCart();

  applyFilters();


});
