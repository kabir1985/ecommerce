$(function () {
  const CART_KEY = "homekitchen_cart_v1";
  let cart = {};
  try {
    cart = JSON.parse(localStorage.getItem(CART_KEY) || "{}") || {};
  } catch (e) {
    cart = {};
  }
  let toastTimer,
    slideTimer,
    currentSlide = 0,
    paused = false;
  const $drawer = $("#cart-drawer");

  function money(n) {
    return Number(n || 0).toLocaleString("en-BD", {
      minimumFractionDigits: 2,
      maximumFractionDigits: 2,
    });
  }
  function saveCart() {
    localStorage.setItem(CART_KEY, JSON.stringify(cart));
  }
  function totalQty() {
    return Object.values(cart).reduce((sum, p) => sum + p.qty, 0);
  }
  function subtotal() {
    return Object.values(cart).reduce((sum, p) => sum + p.qty * p.price, 0);
  }
  function showToast(message) {
    $("#toast").text(message).addClass("show");
    clearTimeout(toastTimer);
    toastTimer = setTimeout(() => $("#toast").removeClass("show"), 2200);
  }
  function openCart() {
    $drawer.addClass("open").attr("aria-hidden", "false");
    $("#drawer-backdrop").addClass("show");
    $("body").css("overflow", "hidden");
  }
  function closeCart() {
    $drawer.removeClass("open").attr("aria-hidden", "true");
    $("#drawer-backdrop").removeClass("show");
    if (!$("#checkout-backdrop").hasClass("show"))
      $("body").css("overflow", "");
  }
  function renderCart() {
    const items = Object.values(cart);
    $("#cart-count").text(totalQty());
    
    $("#drawer-count").text("(" + totalQty() + ")");
    $("#cart-subtotal").text(money(subtotal()));
    $("#cart-items").empty();
    items.forEach((p) => {
      $("#cart-items").append(`
        <div class="cart-row" data-id="${p.id}">
          <img src="${p.image}" alt="">
          <div><h4>${escapeHtml(p.name)}</h4><div class="price">৳${money(
        p.price
      )}</div>
            <div class="qty-control"><button type="button" class="qty-minus" aria-label="Decrease quantity">−</button><span>${
              p.qty
            }</span><button type="button" class="qty-plus" aria-label="Increase quantity">+</button></div>
          </div>
          <button type="button" class="remove-item">Remove</button>
        </div>`);
    });
    $("#cart-empty").toggle(items.length === 0);
    $("#drawer-bottom").toggle(items.length > 0);
    const target = 3000,
      percent = Math.min(100, (subtotal() / target) * 100);
    $("#shipping-progress").css("width", percent + "%");
    $("#shipping-message").text(
      subtotal() >= target
        ? "ধন্যবাদ! আপনার কার্টে ৳৩,০০০ বা তার বেশি পণ্য আছে।"
        : "৳" +
            money(Math.max(0, target - subtotal())) +
            " আরও যোগ করলে ৳৩,০০০ হবে।"
    );
    saveCart();
  }
  function escapeHtml(value) {
    return String(value).replace(
      /[&<>"']/g,
      (c) =>
        ({
          "&": "&amp;",
          "<": "&lt;",
          ">": "&gt;",
          '"': "&quot;",
          "'": "&#39;",
        }[c])
    );
  }



  // function animateToCart(imgElement) {
  //   const img = imgElement.cloneNode(true);
  //   const start = imgElement.getBoundingClientRect();
  //   const target = document
  //     .querySelector("#cart-toggle")
  //     .getBoundingClientRect();
  //   img.className = "fly-image";
  //   img.style.left = start.left + "px";
  //   img.style.top = start.top + "px";
  //   img.style.width = Math.max(45, start.width) + "px";
  //   img.style.height = Math.max(45, start.height) + "px";
  //   document.body.appendChild(img);
  //   requestAnimationFrame(() => {
  //     img.style.left = target.left + target.width / 2 + "px";
  //     img.style.top = target.top + target.height / 2 + "px";
  //     img.style.width = "18px";
  //     img.style.height = "18px";
  //     img.style.opacity = ".25";
  //     img.style.transform = "rotate(18deg)";
  //   });
  //   setTimeout(() => img.remove(), 800);
  // }


  function animateToCart(imgElement) {

    if (!imgElement) return;

    const cartButton = document.querySelector("#cart-toggle");

    if (!cartButton) return;

    const img = document.createElement("img");

    img.src = imgElement.currentSrc || imgElement.src;
    img.className = "fly-image";

    const start = imgElement.getBoundingClientRect();
    const target = cartButton.getBoundingClientRect();

    img.style.position = "fixed";
    img.style.left = start.left + "px";
    img.style.top = start.top + "px";
    img.style.width = start.width + "px";
    img.style.height = start.height + "px";
    img.style.objectFit = "cover";
    img.style.borderRadius = "8px";
    img.style.zIndex = "99999";
    img.style.pointerEvents = "none";
    img.style.transition = "all 0.75s cubic-bezier(.45,-0.2,.8,.5)";

    document.body.appendChild(img);

    requestAnimationFrame(() => {
        requestAnimationFrame(() => {
            img.style.left = (target.left + target.width / 2) + "px";
            img.style.top = (target.top + target.height / 2) + "px";
            img.style.width = "20px";
            img.style.height = "20px";
            img.style.opacity = "0.2";
            img.style.transform = "rotate(360deg)";
        });
    });

    setTimeout(() => img.remove(), 800);
}



  function addProduct(card) {

    
    const $card = $(card),
      id = String($card.data("id"));
    const stock = Number($card.data("stock")) || 0;
    if (!id || stock < 1) return showToast("এই পণ্যটি বর্তমানে স্টকে নেই।");
    if (!cart[id])
      cart[id] = {
        id,
        name: String($card.data("name")),
        price: Number($card.data("price")),
        image: $card.find("img").attr("src"),
        qty: 0,
        stock,
      };
    if (cart[id].qty >= stock)
      return showToast("স্টকের চেয়ে বেশি পণ্য যোগ করা যাবে না।");
    cart[id].qty++;
    animateToCart($card.find("img")[0]);
    renderCart();
    showToast("পণ্যটি কার্টে যোগ হয়েছে!");
  }

  // $(document).on("click", ".add-to-cart", function () {
  //   addProduct($(this).closest(".product-card"));
  // });

  $(document).on("click", ".add-to-cart", function (e) {
    e.preventDefault();

    const productCard = $(this).closest(".product-card")[0];

    if (!productCard) return;

    addProduct(productCard);
});


  $("#cart-items").on("click", ".qty-plus", function () {
    const id = String($(this).closest(".cart-row").data("id"));
    if (cart[id] && cart[id].qty < cart[id].stock) cart[id].qty++;
    else showToast("স্টকের চেয়ে বেশি পণ্য যোগ করা যাবে না।");
    renderCart();
  });
  $("#cart-items").on("click", ".qty-minus", function () {
    const id = String($(this).closest(".cart-row").data("id"));
    if (cart[id]) {
      cart[id].qty--;
      if (cart[id].qty <= 0) delete cart[id];
    }
    renderCart();
  });
  $("#cart-items").on("click", ".remove-item", function () {
    delete cart[String($(this).closest(".cart-row").data("id"))];
    renderCart();
  });
  $("#cart-toggle").on("click", openCart);
  $("#close-cart, #drawer-backdrop, #continue-shopping").on("click", closeCart);
  $("#checkout-open").on("click", function () {
    if (!totalQty()) return;
    renderCheckout();
    $("#checkout-backdrop").addClass("show");
    $("body").css("overflow", "hidden");
  });
  $("#close-checkout").on("click", function () {
    $("#checkout-backdrop").removeClass("show");
    if (!$drawer.hasClass("open")) $("body").css("overflow", "");
  });
  $("#checkout-backdrop").on("click", function (e) {
    if (e.target === this) {
      $(this).removeClass("show");
      if (!$drawer.hasClass("open")) $("body").css("overflow", "");
    }
  });
  function renderCheckout() {
    $("#checkout-items").empty();
    Object.values(cart).forEach((p) =>
      $("#checkout-items").append(
        `<div class="summary-product"><span>${escapeHtml(p.name)} × ${
          p.qty
        }</span><b>৳${money(p.price * p.qty)}</b></div>`
      )
    );
    $("#checkout-subtotal, #checkout-total").text(money(subtotal()));
  }
  // $("#checkout-form").on("submit", function(e) {
  //   e.preventDefault();
  //   if (!totalQty()) return showToast("আপনার কার্ট খালি।");
  //   const order = Object.fromEntries(new FormData(this).entries());
  //   order.items = Object.values(cart).map(p => ({product_id:p.id, name:p.name, quantity:p.qty, unit_price:p.price}));
  //   order.subtotal = subtotal();
  //   console.log("Demo order (not sent to server):", order);
  //   alert("ধন্যবাদ, " + order.name + "! আপনার অর্ডারটি ডেমো হিসেবে তৈরি হয়েছে। বাস্তবে অর্ডার সংরক্ষণ করতে CI4 API যুক্ত করতে হবে।");
  //   cart = {}; saveCart(); renderCart(); this.reset();
  //   $("#checkout-backdrop").removeClass("show"); closeCart(); $("body").css("overflow", "");
  // });

  $("#checkout-form").on("submit", function (e) {
    e.preventDefault();

    if (!totalQty()) {
      return showToast("আপনার কার্ট খালি।");
    }

    const form = this;
    const $submit = $(form).find('[type="submit"]');

    const order = Object.fromEntries(new FormData(form).entries());

    order.items = Object.values(cart).map((p) => ({
      product_id: p.id,
      quantity: p.qty,
      unit_price: p.price,
    }));

    $submit.prop("disabled", true).text("অর্ডার সংরক্ষণ হচ্ছে...");

    $.ajax({
      // url: "<?= site_url('online-order/place') ?>",
      url: ONLINE_ORDER_URL,
      type: "POST",
      data: order,
      dataType: "json",

      success: function (response) {
        if (response.status) {
          cart = {};
          saveCart();
          renderCart();
          form.reset();

          $("#checkout-backdrop").removeClass("show");
          closeCart();

          // window.location.href =
          //     "<?= site_url('online-order/success') ?>/" + response.sales_id;

          window.location.href =
            ONLINE_ORDER_SUCCESS_URL + "/" + response.sales_id;
        } else {
          showToast(response.message || "অর্ডার করা যায়নি।");
        }
      },

      error: function (xhr) {
        const message =
          xhr.responseJSON?.message ||
          "সার্ভারে সমস্যা হয়েছে। আবার চেষ্টা করুন।";

        showToast(message);
      },

      complete: function () {
        $submit.prop("disabled", false).text("অর্ডার নিশ্চিত করুন");
      },
    });
  });

  function applyFilters() {
    const filter = $(".filter-pill.active").data("filter");
    const query = $("#search").val().toLowerCase().trim();
    let visible = 0;
    $(".product-card").each(function () {
      const $p = $(this),
        category = String($p.data("category")).toLowerCase();
      const name = String($p.data("name")).toLowerCase();
      const categoryMatch =
        filter === "all" || category.includes(String(filter).toLowerCase());
      const queryMatch =
        !query || name.includes(query) || category.includes(query);
      $p.toggle(categoryMatch && queryMatch);
      if (categoryMatch && queryMatch) visible++;
    });
    $("#no-results").prop("hidden", visible !== 0);
  }
  $(".filter-pill").on("click", function () {
    $(".filter-pill").removeClass("active");
    $(this).addClass("active");
    applyFilters();
  });
  $("#search").on("input", applyFilters);
  $("[data-category-link]").on("click", function () {
    const category = $(this).data("category-link");
    $(".filter-pill").removeClass("active");
    $('.filter-pill[data-filter="' + category + '"]').addClass("active");
    if (!$('.filter-pill[data-filter="' + category + '"]').length)
      $('.filter-pill[data-filter="all"]').addClass("active");
    applyFilters();
  });

  $("#menu-toggle").on("click", function () {
    $("#main-nav").toggleClass("open");
  });
  $("#main-nav a").on("click", function () {
    $("#main-nav").removeClass("open");
  });
  $("#year").text(new Date().getFullYear());

  const slides = $(".hero-slide"),
    dots = $(".hero-dot");
  function showSlide(index) {
    currentSlide = (index + slides.length) % slides.length;
    slides
      .removeClass("active")
      .attr("aria-hidden", "true")
      .eq(currentSlide)
      .addClass("active")
      .attr("aria-hidden", "false");
    dots
      .removeClass("active")
      .attr("aria-current", "false")
      .eq(currentSlide)
      .addClass("active")
      .attr("aria-current", "true");
  }
  function startSlideshow() {
    clearInterval(slideTimer);
    if (!paused)
      slideTimer = setInterval(() => showSlide(currentSlide + 1), 5000);
  }
  $("#hero-next").on("click", () => {
    showSlide(currentSlide + 1);
    startSlideshow();
  });
  $("#hero-prev").on("click", () => {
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
    startSlideshow();
  });
  startSlideshow();
  renderCart();
});
