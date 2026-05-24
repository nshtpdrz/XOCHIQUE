/* =============================================
   XOCHIQUE — coleccion.js
   Colección fusionada con carrito mejorado
============================================= */

// ──────────────────────────────
//  PRODUCTOS
// ──────────────────────────────
const productos = [
  {
    id: 1,
    nombre: "Vuelo de Fiesta",
    categoria: "vestidos",
    categoriaLabel: "Vestidos",
    precio: 2400,
    imagen: "https://images.unsplash.com/photo-1565104552787-dd863a0cf5d6?q=80&w=627&auto=format&fit=crop",
    badge: null,
    descripcion: "Vestido blanco con imponentes olanes tricolores en el escote y faja artesanal, diseñado para celebrar el movimiento y el folclor."
  },
  {
    id: 2,
    nombre: "Carmesí Urbano",
    categoria: "tops",
    categoriaLabel: "Tops",
    precio: 3100,
    imagen: "https://images.unsplash.com/photo-1695051153743-c5e76bc5011f?q=80&w=764&auto=format&fit=crop",
    badge: "Nuevo",
    descripcion: "Crop top estilo huipil con bordado geométrico rojo; tradición con un toque moderno y audaz."
  },
  {
    id: 3,
    nombre: "Mosaico de Colores",
    categoria: "faldas",
    categoriaLabel: "Faldas",
    precio: 4800,
    imagen: "https://images.unsplash.com/photo-1754244575428-8123e0d27ef3?q=80&w=687&auto=format&fit=crop",
    badge: "Ltd.",
    descripcion: "Una majestuosa falda artesanal de gran vuelo tapizada de patrones multicolores."
  },
  {
    id: 4,
    nombre: "Gala de Rosas",
    categoria: "vestidos",
    categoriaLabel: "Vestidos",
    precio: 2100,
    imagen: "https://images.unsplash.com/photo-1743080331401-b5164105b070?q=80&w=765&auto=format&fit=crop",
    badge: "Edición Limitada",
    descripcion: "Vestido negro de alta costura con hombreras de pedrería y una falda imponente inspirada en un chal tradicional bordado de rosas."
  },
  {
    id: 5,
    nombre: "Pasión del Desierto",
    categoria: "edicion",
    categoriaLabel: "Edición Limitada",
    precio: 3200,
    imagen: "https://images.unsplash.com/photo-1762827646148-4f2229937ded?q=80&w=687&auto=format&fit=crop",
    badge: "Colección SS26",
    descripcion: "Un vibrante conjunto de satén rojo encendido con mangas abullonadas, rebozo artesanal a la cintura y un tocado floral soberano."
  },
  {
    id: 6,
    nombre: "Abrazo de Telar",
    categoria: "accesorios",
    categoriaLabel: "Accesorios",
    precio: 980,
    imagen: "https://images.unsplash.com/photo-1542849862-fd7be66aa93a?q=80&w=386&auto=format&fit=crop",
    badge: null,
    descripcion: "Poncho de tejido artesanal en tonos crema, azul y terracota con detalles de flecos; una pieza cálida, bohemia y envuelta en misterio."
  },
  {
    id: 7,
    nombre: "Ecos de Hacienda",
    categoria: "vestidos",
    categoriaLabel: "Vestidos",
    precio: 3800,
    imagen: "https://images.unsplash.com/photo-1605509724544-417add946000?q=80&w=870&auto=format&fit=crop",
    badge: "Nuevo",
    descripcion: "Vestido maxi en verde menta y malva con una sugerente espalda descubierta, mangas abullonadas y olanes con listón"
  },
  {
    id: 8,
    nombre: "Flor del Istmo",
    categoria: "vestidos",
    categoriaLabel: "Vestidos",
    precio: 1650,
    imagen: "https://images.unsplash.com/photo-1754167667123-2311987f9809?q=80&w=387&auto=format&fit=crop",
    badge: null,
    descripcion: "Traje de gala Tehuana en amarillo vibrante con densos bordados florales, coronado por un imponente resplandor de encaje blanco y rica joyería de filigrana dorada."
  },
  {
    id: 9,
    nombre: "Alma de Escaramuza",
    categoria: "vestidos",
    categoriaLabel: "Vestidos",
    precio: 1250,
    imagen: "https://plus.unsplash.com/premium_photo-1758551528979-376fc3eadc78?q=80&w=870&auto=format&fit=crop",
    badge: null,
    descripcion: "Imponente vestido azul de satén con aplicaciones florales rojas y encaje negro, inspirado en la charrería mexicana."
  }
];

// ──────────────────────────────
//  CARRITO
// ──────────────────────────────
let cart = [];

// ──────────────────────────────
//  RENDER PRODUCTOS
// ──────────────────────────────
function renderProductos(filter = "all") {
  const grid = document.getElementById("productosGrid");
  grid.innerHTML = "";

  const filtered = filter === "all"
    ? productos
    : productos.filter(p => p.categoria === filter);

  filtered.forEach((p, i) => {
    const card = document.createElement("div");
    card.className = "product-card reveal";
    card.dataset.category = p.categoria;
    card.style.transitionDelay = `${i * 0.07}s`;

    card.innerHTML = `
      <div class="product-img-wrap">
        <img src="${p.imagen}" alt="${p.nombre} — ${p.descripcion}" loading="lazy"
          onerror="this.src='https://via.placeholder.com/600x800/5A3E2B/F4EFEA?text=XOCHIQUE'">
        ${p.badge ? `<div class="product-badge">${p.badge}</div>` : ""}
        <div class="product-overlay">
          <button class="product-quick-add">Ver producto</button>
        </div>
      </div>
      <div class="product-info">
        <h3 class="product-name">${p.nombre}</h3>
        <p class="product-descripcion">${p.descripcion.substring(0, 60)}...</p>
        <div class="product-meta">
          <span class="product-price">$${p.precio.toLocaleString("es-MX")}</span>
          <span class="product-category">${p.categoriaLabel}</span>
        </div>
      </div>
    `;

    card.addEventListener("click", () => abrirModal(p));
    grid.appendChild(card);

    // Trigger reveal
    requestAnimationFrame(() => {
      requestAnimationFrame(() => {
        card.classList.add("active");
      });
    });
  });
}

// ──────────────────────────────
//  FILTROS
// ──────────────────────────────
document.querySelectorAll(".filter-btn").forEach(btn => {
  btn.addEventListener("click", () => {
    document.querySelectorAll(".filter-btn").forEach(b => b.classList.remove("active"));
    btn.classList.add("active");
    renderProductos(btn.dataset.filter);
  });
});

// ──────────────────────────────
//  MODAL
// ──────────────────────────────
let productoActual = null;

function abrirModal(p) {
  productoActual = p;
  document.getElementById("modalImg").src = p.imagen;
  document.getElementById("modalImg").alt = p.nombre;
  document.getElementById("modalTag").textContent = p.categoriaLabel;
  document.getElementById("modalTitle").textContent = p.nombre;
  document.getElementById("modalPrice").textContent = `$${p.precio.toLocaleString("es-MX")} MXN`;
  document.getElementById("modalDesc").textContent = p.descripcion;
  document.getElementById("modalCantidad").value = 1;

  // Reset talla
  document.querySelectorAll(".size-btn").forEach(b => b.classList.remove("selected"));
  document.querySelectorAll(".size-btn")[2]?.classList.add("selected"); // M por defecto

  document.getElementById("modalOverlay").classList.add("open");
  document.body.style.overflow = "hidden";
}

function cerrarModal() {
  document.getElementById("modalOverlay").classList.remove("open");
  document.body.style.overflow = "";
}

document.getElementById("modalClose").addEventListener("click", cerrarModal);
document.getElementById("modalOverlay").addEventListener("click", e => {
  if (e.target === document.getElementById("modalOverlay")) cerrarModal();
});

// Tallas
document.querySelectorAll(".size-btn").forEach(btn => {
  btn.addEventListener("click", () => {
    document.querySelectorAll(".size-btn").forEach(b => b.classList.remove("selected"));
    btn.classList.add("selected");
  });
});

// Cantidad +/-
document.getElementById("cantMinus").addEventListener("click", () => {
  const inp = document.getElementById("modalCantidad");
  if (+inp.value > 1) inp.value = +inp.value - 1;
});
document.getElementById("cantPlus").addEventListener("click", () => {
  const inp = document.getElementById("modalCantidad");
  if (+inp.value < 99) inp.value = +inp.value + 1;
});

// Agregar al carrito desde modal
document.getElementById("modalAddBtn").addEventListener("click", () => {
  if (!productoActual) return;
  const size = document.querySelector(".size-btn.selected")?.textContent || "M";
  const cantidad = parseInt(document.getElementById("modalCantidad").value) || 1;
  agregarAlCarrito(productoActual, size, cantidad);
  cerrarModal();
  abrirCarrito();
});

// ──────────────────────────────
//  CARRITO FUNCIONES
// ──────────────────────────────
function agregarAlCarrito(p, size, cantidad) {
  const key = `${p.id}-${size}`;
  const existe = cart.find(i => i.key === key);
  if (existe) {
    existe.cantidad += cantidad;
  } else {
    cart.push({ key, id: p.id, nombre: p.nombre, precio: p.precio, imagen: p.imagen, size, cantidad });
  }
  renderCarrito();
  updateCartCount();
  showToast(`${p.nombre} agregado`);
}

function eliminarItem(key) {
  cart = cart.filter(i => i.key !== key);
  renderCarrito();
  updateCartCount();
}

function renderCarrito() {
  const el = document.getElementById("cartItems");
  const totalEl = document.getElementById("cartTotal");

  if (cart.length === 0) {
    el.innerHTML = `
      <div class="cart-empty">
        <p>Tu carrito está vacío.</p>
        <a href="coleccion.html">Ver colección →</a>
      </div>`;
    totalEl.textContent = "$0";
    return;
  }

  let total = 0;
  el.innerHTML = cart.map(item => {
    const sub = item.precio * item.cantidad;
    total += sub;
    return `
      <div class="cart-item">
        <div class="cart-item-img">
          <img src="${item.imagen}" alt="${item.nombre}">
        </div>
        <div class="cart-item-info">
          <div class="cart-item-name">${item.nombre}</div>
          <div class="cart-item-size">Talla ${item.size} · ×${item.cantidad}</div>
          <div class="cart-item-price">$${sub.toLocaleString("es-MX")} MXN</div>
        </div>
        <button class="cart-item-remove" data-key="${item.key}">✕</button>
      </div>
    `;
  }).join("");

  totalEl.textContent = `$${total.toLocaleString("es-MX")} MXN`;

  // Bind remove buttons
  el.querySelectorAll(".cart-item-remove").forEach(btn => {
    btn.addEventListener("click", () => eliminarItem(btn.dataset.key));
  });
}

function updateCartCount() {
  const count = cart.reduce((s, i) => s + i.cantidad, 0);
  const el = document.getElementById("cartCount");
  el.textContent = count;
  el.classList.toggle("visible", count > 0);
}

function abrirCarrito() {
  document.getElementById("cartDrawer").classList.add("open");
  document.getElementById("cartBackdrop").classList.add("open");
}

function cerrarCarrito() {
  document.getElementById("cartDrawer").classList.remove("open");
  document.getElementById("cartBackdrop").classList.remove("open");
}

document.getElementById("cartToggle").addEventListener("click", (e) => {
  e.preventDefault();
  abrirCarrito();
});
document.getElementById("cartClose").addEventListener("click", cerrarCarrito);
document.getElementById("cartBackdrop").addEventListener("click", cerrarCarrito);

document.getElementById("cartCheckout").addEventListener("click", () => {
  if (cart.length === 0) { showToast("Tu carrito está vacío"); return; }
  const total = cart.reduce((s, i) => s + i.precio * i.cantidad, 0);
  showToast(`¡Gracias por tu compra! Total: $${total.toLocaleString("es-MX")} MXN`);
  cart = [];
  renderCarrito();
  updateCartCount();
  cerrarCarrito();
});

// ──────────────────────────────
//  TOAST
// ──────────────────────────────
let toastTimer;
function showToast(msg) {
  const t = document.getElementById("toast");
  t.textContent = msg;
  t.classList.add("show");
  clearTimeout(toastTimer);
  toastTimer = setTimeout(() => t.classList.remove("show"), 3000);
}

// ──────────────────────────────
//  NAVBAR SCROLL
// ──────────────────────────────
const navbar = document.querySelector(".navbar");
window.addEventListener("scroll", () => {
  navbar.classList.toggle("scrolled", window.scrollY > 60);
});

// ──────────────────────────────
//  REVEAL OBSERVER
// ──────────────────────────────
const revealObserver = new IntersectionObserver(entries => {
  entries.forEach(entry => {
    if (entry.isIntersecting) {
      entry.target.classList.add("active");
      revealObserver.unobserve(entry.target);
    }
  });
}, { threshold: 0.1 });

document.querySelectorAll(".reveal").forEach(el => revealObserver.observe(el));

// ──────────────────────────────
//  TYPEWRITER
// ──────────────────────────────
const frases = ["Memoria · Raíz · Florecimiento", "Piezas que nacen de la tierra.", "Hecho en México, con orgullo."];
let fraseIdx = 0;
let charIdx = 0;
let borrando = false;
const target = document.getElementById("typewriterTarget");

function typewriter() {
  if (!target) return;
  const frase = frases[fraseIdx];

  if (!borrando) {
    target.textContent = frase.substring(0, charIdx + 1);
    charIdx++;
    if (charIdx === frase.length) {
      borrando = true;
      setTimeout(typewriter, 2200);
      return;
    }
  } else {
    target.textContent = frase.substring(0, charIdx - 1);
    charIdx--;
    if (charIdx === 0) {
      borrando = false;
      fraseIdx = (fraseIdx + 1) % frases.length;
    }
  }

  setTimeout(typewriter, borrando ? 40 : 70);
}

// ──────────────────────────────
//  MAGNETIC BUTTONS
// ──────────────────────────────
function initMagnetic() {
  document.querySelectorAll(".magnetic-btn").forEach(btn => {
    btn.addEventListener("mousemove", e => {
      const rect = btn.getBoundingClientRect();
      const x = e.clientX - rect.left - rect.width / 2;
      const y = e.clientY - rect.top - rect.height / 2;
      btn.style.transform = `translate(${x * 0.18}px, ${y * 0.18}px)`;
    });
    btn.addEventListener("mouseleave", () => {
      btn.style.transform = "";
    });
  });
}

// ──────────────────────────────
//  PAGE TRANSITIONS
// ──────────────────────────────
function initPageTransitions() {
  const overlay = document.getElementById("pageTransition");

  // Entrada: fade out overlay al cargar
  overlay.classList.add("leaving");
  setTimeout(() => overlay.classList.remove("leaving"), 600);

  // Salida: interceptar links internos
  document.querySelectorAll("a[href]").forEach(link => {
    const href = link.getAttribute("href");
    if (!href || href.startsWith("#") || href.startsWith("http") || href.startsWith("mailto")) return;

    link.addEventListener("click", e => {
      e.preventDefault();
      overlay.classList.add("entering");
      setTimeout(() => { window.location.href = href; }, 500);
    });
  });
}

// ──────────────────────────────
//  INIT
// ──────────────────────────────
document.addEventListener("DOMContentLoaded", () => {
  renderProductos();
  renderCarrito();
  updateCartCount();
  typewriter();
  initMagnetic();
  initPageTransitions();
});
