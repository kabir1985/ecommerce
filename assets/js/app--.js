/* HomeKitchen storefront interactions - jQuery 3.7.1 */
$(function () {
  "use strict";

  const products = [
    {id:1,name:"Everyday Non-Stick Fry Pan",price:1850,category:"Kitchenware",tag:"BESTSELLER",image:"https://images.unsplash.com/photo-1556911220-bff31c812dba?w=700"},
    {id:2,name:"Compact Electric Blender",price:3850,category:"Appliances",tag:"KITCHEN ESSENTIAL",image:"https://images.unsplash.com/photo-1570222094114-d054a817e56b?w=700"},
    {id:3,name:"Classic Cookware Set",price:6250,category:"Kitchenware",tag:"EDITOR'S PICK",image:"https://images.unsplash.com/photo-1584990347449-a8c3e4b2e2a1?w=700"},
    {id:4,name:"Modern Electric Kettle",price:2450,category:"Appliances",tag:"EVERYDAY FAVOURITE",image:"https://images.unsplash.com/photo-1594213114663-d94db9b17195?w=700"},
    {id:5,name:"Wooden Utensil Collection",price:1250,category:"Kitchenware",tag:"THOUGHTFUL DESIGN",image:"https://images.unsplash.com/photo-1556911220-e15b29be8c8f?w=700"},
    {id:6,name:"Pour-Over Coffee Maker",price:2950,category:"Appliances",tag:"SLOW MORNING",image:"https://images.unsplash.com/photo-1495474472287-4d71bcdd2085?w=700"},
    {id:7,name:"Ceramic Dinnerware Set",price:3250,category:"Kitchenware",tag:"GATHER TOGETHER",image:"https://images.unsplash.com/photo-1603199506016-b9a594b593c0?w=700"},
    {id:8,name:"Compact 2-Slice Toaster",price:2750,category:"Appliances",tag:"SMART & SIMPLE",image:"https://images.unsplash.com/photo-1585238342024-78d387f4a707?w=700"}
  ];

  let cart = [];
  let activeFilter = "all";
  const money = value => Number(value).toLocaleString("en-US");

  function renderProducts() {
    const term = $("#search").val().trim().toLowerCase();
    const filtered = products.filter(product =>
      (activeFilter === "all" || product.category === activeFilter) &&
      product.name.toLowerCase().includes(term)
    );
    const $list = $("#product-list").empty();

    if (!filtered.length) {
      $list.html('<p class="empty-state">No products found. Try another search.</p>');
      return;
    }

    $.each(filtered, function (_, product) {
      const $card = $(`
        <article class="product-card">
          <div class="product-image-wrap">
            <img src="${product.image}" alt="${product.name}" loading="lazy">
            <span class="product-tag">${product.tag}</span>
          </div>
          <div class="product-info">
            <span class="product-category">${product.category}</span>
            <h3>${product.name}</h3>
            <div class="product-bottom">
              <span class="price">৳${money(product.price)}</span>
              <button class="add-btn" type="button" data-add="${product.id}">Add to cart +</button>
            </div>
          </div>
        </article>
      `);
      $card.find("img").on("error", function () {
        $(this).attr("src", "https://placehold.co/700x500/e9e9e2/536d58?text=HomeKitchen");
      });
      $list.append($card);
    });
  }

  function setFilter(filter) {
    activeFilter = filter;
    $(".filter-pill").removeClass("active").filter(function () {
      return $(this).data("filter") === filter;
    }).addClass("active");
    $("#search").val("");
    renderProducts();
  }

  function openCart() {
    $("#cart-drawer, #drawer-backdrop").addClass("open");
    $("#cart-drawer").attr("aria-hidden", "false");
    $("body").addClass("locked");
  }

  function closeCart() {
    $("#cart-drawer, #drawer-backdrop").removeClass("open");
    $("#cart-drawer").attr("aria-hidden", "true");
    if (!$("#checkout-backdrop").hasClass("open")) $("body").removeClass("locked");
  }

  function addToCart(id) {
    const product = products.find(item => item.id === id);
    if (!product) return;
    const existing = cart.find(item => item.id === id);
    if (existing) existing.qty += 1;
    else cart.push({...product, qty:1});
    updateCart();
    openCart();
    showToast(product.name + " added to your cart");
  }

  function changeQty(id, delta) {
    const item = cart.find(product => product.id === id);
    if (!item) return;
    item.qty += delta;
    if (item.qty < 1) cart = cart.filter(product => product.id !== id);
    updateCart();
  }

  function updateCart() {
    const count = cart.reduce((sum, product) => sum + product.qty, 0);
    const subtotal = cart.reduce((sum, product) => sum + product.price * product.qty, 0);

    $("#cart-count").text(count);
    $("#drawer-count").text("(" + count + ")");
    $("#cart-subtotal").text(money(subtotal));
    $("#cart-empty").toggleClass("visible", count === 0);
    $("#drawer-bottom").toggleClass("hidden", count === 0);
    $("#cart-items").toggle(count > 0).empty();

    $.each(cart, function (_, product) {
      $("#cart-items").append(`
        <div class="cart-row">
          <img src="${product.image}" alt="${product.name}">
          <div>
            <span class="row-category">${product.category}</span>
            <h3>${product.name}</h3>
            <div class="row-price">৳${money(product.price)}</div>
            <div class="row-actions">
              <button class="qty-btn" data-minus="${product.id}" aria-label="Decrease quantity">−</button>
              <span class="qty-value">${product.qty}</span>
              <button class="qty-btn" data-plus="${product.id}" aria-label="Increase quantity">+</button>
              <button class="remove-item" data-remove="${product.id}">Remove</button>
            </div>
          </div>
          <span class="row-total">৳${money(product.price * product.qty)}</span>
        </div>
      `);
    });

    const progress = Math.min(100, subtotal / 5000 * 100);
    $("#shipping-progress").css("width", progress + "%");
    $("#shipping-message").text(
      subtotal >= 5000
        ? "Your selection is looking lovely!"
        : "Add ৳" + money(5000 - subtotal) + " more to reach ৳5,000 in products."
    );
  }

  function renderCheckout() {
    const subtotal = cart.reduce((sum, product) => sum + product.price * product.qty, 0);
    const $items = $("#checkout-items").empty();
    $.each(cart, function (_, product) {
      $items.append(`<div class="checkout-product"><span>${product.name} × ${product.qty}</span><span>৳${money(product.price * product.qty)}</span></div>`);
    });
    $("#checkout-subtotal, #checkout-total").text(money(subtotal));
  }

  function openCheckout() {
    if (!cart.length) return;
    closeCart();
    renderCheckout();
    $("#checkout-backdrop").addClass("open");
    $("body").addClass("locked");
  }

  function closeCheckout() {
    $("#checkout-backdrop").removeClass("open");
    $("body").removeClass("locked");
  }

  function showToast(message) {
    $("#toast").text(message).addClass("show");
    clearTimeout(showToast.timer);
    showToast.timer = setTimeout(() => $("#toast").removeClass("show"), 2200);
  }

  // Product search, filters and add-to-cart.
  $("#search").on("input", renderProducts);
  $("#filter-pills").on("click", "[data-filter]", function () {
    setFilter($(this).data("filter"));
  });
  $("#product-list").on("click", "[data-add]", function () {
    addToCart(Number($(this).data("add")));
  });
  $("[data-category-link]").on("click", function () {
    setFilter($(this).data("category-link"));
  });

  // Cart drawer controls.
  $("#cart-toggle").on("click", openCart);
  $("#close-cart, #drawer-backdrop, #continue-shopping").on("click", closeCart);
  $("#checkout-open").on("click", openCheckout);
  $("#cart-items").on("click", "[data-plus]", function () {
    changeQty(Number($(this).data("plus")), 1);
  }).on("click", "[data-minus]", function () {
    changeQty(Number($(this).data("minus")), -1);
  }).on("click", "[data-remove]", function () {
    changeQty(Number($(this).data("remove")), -999);
  });

  // Checkout form.
  $("#close-checkout").on("click", closeCheckout);
  $("#checkout-backdrop").on("click", function (event) {
    if (event.target === this) closeCheckout();
  });
  $("#checkout-form").on("submit", function (event) {
    event.preventDefault();
    if (!cart.length) {
      closeCheckout();
      return;
    }
    const formData = new FormData(this);
    const customerName = String(formData.get("name") || "").trim();
    if (!customerName) return;

    const orderId = "HK" + Date.now().toString().slice(-7);
    const total = cart.reduce((sum, product) => sum + product.price * product.qty, 0);
    window.alert(
      "Thank you, " + customerName + "!\\n\\nYour demo order " + orderId +
      " has been prepared.\\nOrder total: ৳" + money(total) +
      "\\nPayment: " + formData.get("payment") +
      "\\n\\nThis is a frontend demonstration. No order has been sent to a store."
    );
    cart = [];
    updateCart();
    closeCheckout();
    this.reset();
    showToast("Demo order completed");
  });

  // Mobile navigation and Escape-key accessibility.
  $("#menu-toggle").on("click", function () {
    const isOpen = $("#main-nav").toggleClass("open").hasClass("open");
    $(this).attr("aria-expanded", String(isOpen));
  });
  $("#main-nav a").on("click", function () {
    $("#main-nav").removeClass("open");
    $("#menu-toggle").attr("aria-expanded", "false");
  });
  $(document).on("keydown", function (event) {
    if (event.key === "Escape") {
      closeCart();
      closeCheckout();
    }
  });

  // Smart hero slideshow: autoplay, manual controls, pause and swipe.
  (function initHeroSlideshow() {
    const $hero = $(".hero-slideshow");
    const $slides = $hero.find(".hero-slide");
    const $dots = $hero.find(".hero-dot");
    if (!$hero.length || !$slides.length || !$dots.length) return;

    let current = 0;
    let timer = null;
    let touchStartX = null;
    let paused = window.matchMedia("(prefers-reduced-motion: reduce)").matches;
    const interval = 5500;

    function showSlide(index) {
      current = (index + $slides.length) % $slides.length;
      $slides.removeClass("active").attr("aria-hidden", "true").eq(current)
        .addClass("active").attr("aria-hidden", "false");
      $dots.removeClass("active").removeAttr("aria-current").eq(current)
        .addClass("active").attr("aria-current", "true");
    }
    function stop() {
      if (timer) {
        window.clearInterval(timer);
        timer = null;
      }
    }
    function start() {
      stop();
      if (!paused && !document.hidden) {
        timer = window.setInterval(() => showSlide(current + 1), interval);
      }
      $("#hero-pause").text(paused ? "▶" : "Ⅱ")
        .attr("aria-label", paused ? "Play slideshow" : "Pause slideshow");
    }
    function moveTo(index) {
      showSlide(index);
      start();
    }

    $("#hero-prev").on("click", () => moveTo(current - 1));
    $("#hero-next").on("click", () => moveTo(current + 1));
    $dots.on("click", function () {
      moveTo(Number($(this).data("slide")));
    });
    $("#hero-pause").on("click", function () {
      paused = !paused;
      start();
    });
    $hero.on("mouseenter focusin", stop);
    $hero.on("mouseleave focusout", start);
    $(document).on("visibilitychange", start);
    $hero.on("touchstart", function (event) {
      touchStartX = event.originalEvent.changedTouches[0].clientX;
    });
    $hero.on("touchend", function (event) {
      if (touchStartX === null) return;
      const delta = event.originalEvent.changedTouches[0].clientX - touchStartX;
      if (Math.abs(delta) > 45) moveTo(current + (delta < 0 ? 1 : -1));
      touchStartX = null;
    });
    showSlide(0);
    start();
  })();

  $("#year").text(new Date().getFullYear());
  renderProducts();
  updateCart();
});
