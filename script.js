/* =============================================
   XOCHIQUE — script.js
============================================= */

document.addEventListener("DOMContentLoaded", function () {


  /* ──────────────────────────────
     LOADER
  ────────────────────────────── */
  const loader = document.querySelector(".loader");
  if (loader) {
    window.addEventListener("load", () => {
      setTimeout(() => {
        loader.classList.add("hidden");
      }, 2200);
    });
  }

  /* ──────────────────────────────
     NAVBAR
  ────────────────────────────── */
  const navbar = document.querySelector(".navbar");
  if (navbar) {
    window.addEventListener("scroll", () => {
      navbar.classList.toggle("scrolled", window.scrollY > 60);
    });
  }

  /* ──────────────────────────────
     SCROLL REVEAL
  ────────────────────────────── */
  const revealEls = document.querySelectorAll(".reveal, .reveal-left, .reveal-right");

  const revealObserver = new IntersectionObserver((entries) => {
    entries.forEach(entry => {
      if (entry.isIntersecting) {
        entry.target.classList.add("active");
        revealObserver.unobserve(entry.target);
      }
    });
  }, { threshold: 0.12 });

  revealEls.forEach(el => revealObserver.observe(el));

  /* ──────────────────────────────
     PARALLAX HERO
  ────────────────────────────── */
  const parallaxBg = document.querySelector(".parallax-bg");
  if (parallaxBg) {
    window.addEventListener("scroll", () => {
      const sy = window.scrollY;
      parallaxBg.style.transform = `translateY(${sy * 0.25}px)`;
    });
  }

  /* ──────────────────────────────
     STATS COUNTER
  ────────────────────────────── */
  const statNums = document.querySelectorAll(".stat-number[data-target]");

  const countObserver = new IntersectionObserver((entries) => {
    entries.forEach(entry => {
      if (!entry.isIntersecting) return;
      const el = entry.target;
      const target = parseInt(el.dataset.target);
      const suffix = el.dataset.suffix || "";
      let current = 0;
      const step = Math.ceil(target / 60);
      const timer = setInterval(() => {
        current += step;
        if (current >= target) {
          current = target;
          clearInterval(timer);
        }
        el.textContent = current.toLocaleString() + suffix;
      }, 24);
      countObserver.unobserve(el);
    });
  }, { threshold: 0.5 });

  statNums.forEach(el => countObserver.observe(el));

  /* ──────────────────────────────
     CARRITO
  ────────────────────────────── */
  let cart = [];

  const cartDrawer = document.querySelector(".cart-drawer");
  const cartBackdrop = document.querySelector(".cart-backdrop");
  const cartItemsEl = document.querySelector(".cart-items");
  const cartCountEl = document.querySelector(".cart-count");
  const cartTotalEl = document.querySelector(".cart-total-amount");

  function openCart() {
    cartDrawer?.classList.add("open");
    cartBackdrop?.classList.add("open");
  }

  function closeCart() {
    cartDrawer?.classList.remove("open");
    cartBackdrop?.classList.remove("open");
  }

  document.querySelectorAll(".navbar-cart").forEach(btn => {
    btn.addEventListener("click", openCart);
  });

  cartBackdrop?.addEventListener("click", closeCart);
  document.querySelector(".cart-close")?.addEventListener("click", closeCart);

  function renderCart() {
    if (!cartItemsEl) return;
    if (cart.length === 0) {
      cartItemsEl.innerHTML = `
        <div class="cart-empty">
          <p>Tu carrito está vacío.</p>
          <a href="coleccion.html">Ver colección →</a>
        </div>`;
    } else {
      cartItemsEl.innerHTML = cart.map((item, i) => `
        <div class="cart-item">
          <div class="cart-item-img" style="background:var(--color-surface);display:flex;align-items:center;justify-content:center;">
            <span style="font-size:1.5rem">🌸</span>
          </div>
          <div class="cart-item-info">
            <div class="cart-item-name">${item.name}</div>
            <div class="cart-item-size">Talla ${item.size}</div>
            <div class="cart-item-price">$${item.price.toLocaleString()}</div>
          </div>
          <button class="cart-item-remove" data-index="${i}">✕</button>
        </div>
      `).join("");

      cartItemsEl.querySelectorAll(".cart-item-remove").forEach(btn => {
        btn.addEventListener("click", () => {
          cart.splice(+btn.dataset.index, 1);
          updateCart();
        });
      });
    }

    const total = cart.reduce((s, i) => s + i.price, 0);
    if (cartTotalEl) cartTotalEl.textContent = "$" + total.toLocaleString();
  }

  function updateCart() {
    renderCart();
    if (cartCountEl) {
      cartCountEl.textContent = cart.length;
      cartCountEl.classList.toggle("visible", cart.length > 0);
    }
  }

  window.addToCart = function(name, price, size) {
    cart.push({ name, price, size });
    updateCart();
    showToast(`${name} agregado al carrito`);
    openCart();
  };

  document.querySelector(".cart-checkout-btn")?.addEventListener("click", () => {
    if (cart.length === 0) return;
    showToast("¡Gracias por tu compra! (simulado)");
    cart = [];
    updateCart();
    closeCart();
  });

  /* ──────────────────────────────
     MODAL DE PRODUCTO
  ────────────────────────────── */
  const modalOverlay = document.querySelector(".modal-overlay");

  window.openProductModal = function(data) {
    if (!modalOverlay) return;
    document.querySelector(".modal-tag").textContent = data.category;
    document.querySelector(".modal-title").textContent = data.name;
    document.querySelector(".modal-price").textContent = "$" + data.price.toLocaleString();
    document.querySelector(".modal-desc").textContent = data.desc;

    const btn = document.querySelector(".modal-add-btn");
    btn.onclick = () => {
      const selected = document.querySelector(".size-btn.selected");
      const size = selected ? selected.textContent : "Única";
      addToCart(data.name, data.price, size);
      closeModal();
    };

    modalOverlay.classList.add("open");
    document.body.style.overflow = "hidden";
  };

  function closeModal() {
    modalOverlay?.classList.remove("open");
    document.body.style.overflow = "";
  }

  document.querySelector(".modal-close")?.addEventListener("click", closeModal);
  modalOverlay?.addEventListener("click", e => {
    if (e.target === modalOverlay) closeModal();
  });

  document.querySelectorAll(".size-btn").forEach(btn => {
    btn.addEventListener("click", () => {
      document.querySelectorAll(".size-btn").forEach(b => b.classList.remove("selected"));
      btn.classList.add("selected");
    });
  });

  /* ──────────────────────────────
     FILTROS DE COLECCIÓN
  ────────────────────────────── */
  const filterBtns = document.querySelectorAll(".filter-btn");
  const productCards = document.querySelectorAll(".product-card");

  filterBtns.forEach(btn => {
    btn.addEventListener("click", () => {
      filterBtns.forEach(b => b.classList.remove("active"));
      btn.classList.add("active");

      const filter = btn.dataset.filter;

      productCards.forEach(card => {
        if (filter === "all" || card.dataset.category === filter) {
          card.style.display = "";
          setTimeout(() => card.classList.add("active"), 10);
        } else {
          card.classList.remove("active");
          setTimeout(() => card.style.display = "none", 300);
        }
      });
    });
  });

  /* ──────────────────────────────
     FORMULARIO DE CONTACTO
  ────────────────────────────── */
  const contactForm = document.querySelector(".contact-form form");
  const formSuccess = document.querySelector(".form-success");

  contactForm?.addEventListener("submit", e => {
    e.preventDefault();
    const btn = contactForm.querySelector(".form-submit");
    btn.textContent = "Enviando...";
    btn.disabled = true;

    setTimeout(() => {
      contactForm.style.opacity = "0";
      setTimeout(() => {
        contactForm.style.display = "none";
        formSuccess?.classList.add("visible");
      }, 500);
    }, 1400);
  });

  /* ──────────────────────────────
     TOAST
  ────────────────────────────── */
  let toastEl = document.querySelector(".toast");
  if (!toastEl) {
    toastEl = document.createElement("div");
    toastEl.className = "toast";
    document.body.appendChild(toastEl);
  }

  let toastTimer;
  function showToast(msg) {
    toastEl.textContent = msg;
    toastEl.classList.add("show");
    clearTimeout(toastTimer);
    toastTimer = setTimeout(() => toastEl.classList.remove("show"), 3000);
  }

  window.showToast = showToast;

  /* ──────────────────────────────
     STRIP PAUSE ON HOVER
  ────────────────────────────── */
  document.querySelector(".image-strip")?.addEventListener("mouseenter", () => {
    document.querySelector(".image-strip").style.animationPlayState = "paused";
  });
  document.querySelector(".image-strip")?.addEventListener("mouseleave", () => {
    document.querySelector(".image-strip").style.animationPlayState = "running";
  });



  
});