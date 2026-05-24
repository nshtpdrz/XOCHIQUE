/* =============================================
   XOCHIQUE — auth.js
   Shared JS for login.php and registro.php
============================================= */

document.addEventListener("DOMContentLoaded", () => {

  // ──────────────────────────────
  //  PAGE TRANSITIONS
  // ──────────────────────────────
  const overlay = document.getElementById("pageTransition");
  if (overlay) {
    overlay.classList.add("leaving");
    setTimeout(() => overlay.classList.remove("leaving"), 600);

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
  //  MAGNETIC BUTTONS
  // ──────────────────────────────
  document.querySelectorAll(".magnetic-btn").forEach(btn => {
    btn.addEventListener("mousemove", e => {
      const r = btn.getBoundingClientRect();
      const x = e.clientX - r.left - r.width / 2;
      const y = e.clientY - r.top - r.height / 2;
      btn.style.transform = `translate(${x * 0.18}px, ${y * 0.18}px)`;
    });
    btn.addEventListener("mouseleave", () => { btn.style.transform = ""; });
  });

  // ──────────────────────────────
  //  NAVBAR SCROLL
  // ──────────────────────────────
  const navbar = document.querySelector(".navbar");
  if (navbar) {
    window.addEventListener("scroll", () => {
      navbar.classList.toggle("scrolled", window.scrollY > 60);
    });
  }

  // ──────────────────────────────
  //  PASSWORD STRENGTH (registro)
  // ──────────────────────────────
  const passInput = document.getElementById("password");
  const strengthEl = document.getElementById("passStrength");

  if (passInput && strengthEl) {
    passInput.addEventListener("input", () => {
      const val = passInput.value;
      let score = 0;

      if (val.length >= 8)                       score++;
      if (/[A-Z]/.test(val))                     score++;
      if (/[0-9]/.test(val))                     score++;
      if (/[^a-zA-Z0-9]/.test(val))             score++;

      if (val.length === 0) {
        strengthEl.textContent = "";
        strengthEl.className = "password-strength";
      } else if (score <= 1) {
        strengthEl.textContent = "Contraseña débil";
        strengthEl.className = "password-strength weak";
      } else if (score === 2 || score === 3) {
        strengthEl.textContent = "Contraseña aceptable";
        strengthEl.className = "password-strength medium";
      } else {
        strengthEl.textContent = "Contraseña segura ✓";
        strengthEl.className = "password-strength strong";
      }
    });
  }

  // ──────────────────────────────
  //  VALIDACIÓN JS CLIENTE
  // ──────────────────────────────
  const form = document.querySelector("form");
  if (form) {
    form.addEventListener("submit", e => {
      let ok = true;

      form.querySelectorAll("[required]").forEach(field => {
        const group = field.closest(".form-group");
        if (!field.value.trim()) {
          group?.classList.add("has-error");
          ok = false;
        } else {
          group?.classList.remove("has-error");
        }
      });

      // Confirmar contraseña
      const pass = document.getElementById("password");
      const conf = document.getElementById("confirmar");
      if (pass && conf && pass.value !== conf.value) {
        conf.closest(".form-group")?.classList.add("has-error");
        ok = false;
      }

      if (!ok) e.preventDefault();
    });
  }

});
